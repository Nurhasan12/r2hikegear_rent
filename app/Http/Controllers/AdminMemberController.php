<?php

namespace App\Http\Controllers;

use App\Models\PointRedemption;
use App\Models\PointRule;
use App\Models\User;
use App\Models\Voucher;
use App\Services\BusinessTransaction;
use App\Services\LoyaltyService;
use App\Services\RentalReportService;
use App\Support\PhoneNumber;
use App\Support\PointAmount;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AdminMemberController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'phone' => 'nullable|string|max:30', 'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:all,active,inactive',
        ]);
        $searchQuery = trim($request->query('search') ?? '');
        $statusFilter = $request->query('status') ?: 'all';
        $query = User::where('role', 'member');
        if ($request->filled('phone')) {
            $query->where('phone', PhoneNumber::normalize($request->input('phone')));
        }
        if ($searchQuery !== '') {
            $digits = preg_replace('/\D/', '', $searchQuery);
            $phone = str_starts_with($digits, '0') ? '62'.substr($digits, 1) : (str_starts_with($digits, '8') ? '62'.$digits : $digits);
            $query->where(function ($match) use ($searchQuery, $digits, $phone) {
                $match->where('name', 'like', '%'.$searchQuery.'%');
                if ($digits !== '') {
                    $match->orWhere('phone', 'like', '%'.$phone.'%');
                }
            });
        }
        $query->when($statusFilter !== 'all', fn ($query) => $query->where('member_status', $statusFilter));
        $members = $query->withCount('rentals')->latest()->paginate(20)->withQueryString();
        $memberStats = User::where('role', 'member')->selectRaw("COUNT(*) as total, SUM(CASE WHEN member_status = 'active' THEN 1 ELSE 0 END) as active, SUM(CASE WHEN member_status = 'inactive' THEN 1 ELSE 0 END) as inactive, SUM(point_units) as points")->first();
        $pendingCount = PointRedemption::where('status', 'pending')->count();

        return view('pages.admin.members.index', compact('members', 'searchQuery', 'statusFilter', 'memberStats', 'pendingCount'));
    }

    public function show(User $member): View
    {
        abort_unless($member->role === 'member', 404);
        $member->loadCount(['rentals', 'rentals as active_rentals_count' => fn ($query) => $query->where('status', 'active')]);
        $rentals = $member->rentals()->with('redemption')->latest()->paginate(15, ['*'], 'rentals_page');
        $ledgers = $member->pointLedgers()->with(['admin', 'sewa'])->latest('id')->paginate(20, ['*'], 'points_page');
        $redemptions = PointRedemption::with('sewa')->where('member_id', $member->id)->where('status', 'pending')->get();
        $vouchers = Voucher::where(fn ($q) => $q->whereNull('member_id')->orWhere('member_id', $member->id))->latest()->get();

        return view('pages.admin.members.show', compact('member', 'rentals', 'ledgers', 'redemptions', 'vouchers'));
    }

    public function status(Request $request, User $member): RedirectResponse
    {
        abort_unless($member->role === 'member', 404);
        $data = $request->validate(['member_status' => 'required|in:active,inactive']);
        BusinessTransaction::run(fn () => $member->forceFill($data)->save());

        return back()->with('success', 'Status member diperbarui.');
    }

    public function adjust(Request $request, User $member, LoyaltyService $loyalty): RedirectResponse
    {
        abort_unless($member->role === 'member', 404);
        $request->validate(['points' => 'required|string', 'reason' => 'required|string|max:1000', 'request_key' => 'required|uuid']);
        $units = PointAmount::units($request->input('points'));
        if (! $units || trim($request->input('reason')) === '') {
            throw ValidationException::withMessages(['points' => 'Isi perubahan bukan nol dan alasan koreksi.']);
        }
        BusinessTransaction::run(fn () => $loyalty->entry($member, $units, 'manual', $request->input('reason'), null, $request->user(), 'manual:'.$member->id.':'.$request->input('request_key')));

        return back()->with('success', 'Koreksi poin tercatat.');
    }

    public function review(Request $request, PointRedemption $redemption, LoyaltyService $loyalty): RedirectResponse
    {
        $request->validate(['decision' => 'required|in:approve,reject']);
        $loyalty->review($redemption, $request->user(), $request->input('decision') === 'approve');

        return back()->with('success', 'Permintaan penukaran diproses.');
    }

    public function rules(): View
    {
        $rules = PointRule::latest('effective_at')->get();

        return view('pages.admin.members.rules', compact('rules'));
    }

    public function storeRule(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'earn_rupiah' => 'required|integer|min:1|max:100000000',
            'earn_points' => 'required|string', 'redeem_min' => 'required|string', 'redeem_step' => 'required|string',
            'redeem_value' => 'required|integer|min:1|max:100000000', 'effective_at' => 'required|date|after_or_equal:now',
        ]);
        $earn = PointAmount::units($data['earn_points']);
        $min = PointAmount::units($data['redeem_min']);
        $step = PointAmount::units($data['redeem_step']);
        if ($earn > 1000000 || min($earn, $min, $step) <= 0 || max($earn, $min, $step) > 10000000000 || $min % $step !== 0) {
            throw ValidationException::withMessages(['redeem_min' => 'Nilai harus positif, minimum kelipatan penukaran, maksimal 1.000.000 poin.']);
        }
        BusinessTransaction::run(fn () => PointRule::create([
            'earn_rupiah' => $data['earn_rupiah'], 'earn_units' => $earn, 'redeem_min_units' => $min,
            'redeem_step_units' => $step, 'redeem_value' => $data['redeem_value'],
            'effective_at' => $data['effective_at'], 'admin_id' => $request->user()->id,
        ]));

        return back()->with('success', 'Versi aturan baru disimpan; transaksi lama tetap memakai aturan tersimpan.');
    }

    public function leaderboard(Request $request, RentalReportService $reports): View
    {
        [$from, $to] = $reports->period($request);
        $request->validate(['sort' => 'nullable|in:count,value']);
        $rows = $reports->rentals($from, $to)->whereNotNull('member_id')->with('member')->get()->groupBy('member_id')->map(function ($rentals) {
            return ['member' => $rentals->first()->member, 'count' => $rentals->count(), 'value' => $rentals->sum('net_rental')];
        });
        $rows = $rows->sortByDesc($request->input('sort') === 'value' ? 'value' : 'count')->values();

        return view('pages.admin.members.leaderboard', compact('rows', 'from', 'to'));
    }
}
