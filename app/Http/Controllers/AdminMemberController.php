<?php

namespace App\Http\Controllers;

use App\Models\PointRedemption;
use App\Models\PointRule;
use App\Models\Sewa;
use App\Models\User;
use App\Models\Voucher;
use App\Services\BusinessTransaction;
use App\Services\LoyaltyService;
use App\Services\RentalReportService;
use App\Support\PhoneNumber;
use App\Support\PointAmount;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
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
        $members = $query->withCount('rentals')->latest()->paginate(10)->withQueryString();
        $memberStats = User::where('role', 'member')->selectRaw("COUNT(*) as total, SUM(CASE WHEN member_status = 'active' THEN 1 ELSE 0 END) as active, SUM(CASE WHEN member_status = 'inactive' THEN 1 ELSE 0 END) as inactive, SUM(point_units) as points")->first();
        $pendingCount = PointRedemption::where('status', 'pending')->count();

        return view('pages.admin.members.index', compact('members', 'searchQuery', 'statusFilter', 'memberStats', 'pendingCount'));
    }

    public function show(User $member): View
    {
        abort_unless($member->role === 'member', 404);
        $member->loadCount(['rentals', 'rentals as active_rentals_count' => fn ($query) => $query->where('status', 'active')]);
        $rentals = $member->rentals()->with('redemption')->latest()->paginate(10, ['*'], 'rentals_page');
        $ledgers = $member->pointLedgers()->with(['admin', 'sewa'])->latest('id')->paginate(10, ['*'], 'points_page');
        $redemptions = PointRedemption::with('sewa')->where('member_id', $member->id)->where('status', 'pending')->get();
        $vouchers = Voucher::withCount([
            'uses' => fn ($q) => $q->whereNull('released_at'),
            'uses as member_uses_count' => fn ($q) => $q->whereNull('released_at')->where('member_id', $member->id),
        ])->where(fn ($q) => $q->whereNull('member_id')->orWhere('member_id', $member->id))->latest()->get();

        return view('pages.admin.members.show', compact('member', 'rentals', 'ledgers', 'redemptions', 'vouchers'));
    }

    public function status(Request $request, User $member): RedirectResponse
    {
        abort_unless($member->role === 'member', 404);
        $data = $request->validate(['member_status' => 'required|in:active,inactive']);
        BusinessTransaction::run(fn () => $member->forceFill($data)->save());

        return back()->with('success', 'Status member diperbarui.');
    }

    public function password(Request $request, User $member, \App\Services\MemberPasswordService $passwords): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);
        abort_unless($member->role === 'member', 404);
        $data = $request->validate([
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => ['required', 'string', \Illuminate\Validation\Rules\Password::default(), 'confirmed'],
        ]);
        $passwords->update($member, $data['password']);
        \Illuminate\Support\Facades\Log::info('member.password_reset_by_admin', [
            'admin_id' => $request->user()->id, 'member_id' => $member->id,
        ]);

        return back()->with('success', 'Kata sandi member diperbarui. Member perlu masuk kembali dengan sandi baru.');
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
        $rules = PointRule::with('admin:id,name')->latest('effective_at')->orderByDesc('id')->get();
        $currentRule = $rules->first(fn ($rule) => $rule->effective_at->lte(now()));
        $scheduledRules = $rules->filter(fn ($rule) => $rule->effective_at->gt(now()))->sortBy('effective_at')->values();
        $statistics = app(\App\Services\LoyaltyStatistics::class);
        $pointStats = $statistics->points($currentRule);
        $loyaltyDiscounts = $statistics->discounts();

        return view('pages.admin.members.rules', compact('rules', 'currentRule', 'scheduledRules', 'pointStats', 'loyaltyDiscounts'));
    }

    public function storeRule(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'earn_rupiah' => 'required|integer|min:1|max:100000000',
            'registration_points' => 'required|string',
            'earn_points' => 'required|string', 'redeem_min' => 'required|string', 'redeem_step' => 'required|string',
            'redeem_value' => 'required|integer|min:1|max:100000000', 'effective_at' => 'required|date|after_or_equal:now',
        ]);
        $registration = PointAmount::units($data['registration_points']);
        if ($registration < 0 || $registration > 1000000) {
            throw ValidationException::withMessages(['registration_points' => 'Bonus pendaftaran harus 0 hingga 100 poin.']);
        }
        $earn = PointAmount::units($data['earn_points']);
        $min = PointAmount::units($data['redeem_min']);
        $step = PointAmount::units($data['redeem_step']);
        if ($earn > 1000000 || min($earn, $min, $step) <= 0 || max($earn, $min, $step) > 10000000000 || $min % $step !== 0) {
            throw ValidationException::withMessages(['redeem_min' => 'Nilai harus positif, minimum kelipatan penukaran, maksimal 1.000.000 poin.']);
        }
        BusinessTransaction::run(fn () => PointRule::create([
            'registration_units' => $registration,
            'earn_rupiah' => $data['earn_rupiah'], 'earn_units' => $earn, 'redeem_min_units' => $min,
            'redeem_step_units' => $step, 'redeem_value' => $data['redeem_value'],
            'effective_at' => $data['effective_at'], 'admin_id' => $request->user()->id,
        ]));

        return back()->with('success', 'Versi aturan baru disimpan; transaksi lama tetap memakai aturan tersimpan.');
    }

    public function leaderboard(Request $request, RentalReportService $reports): View
    {
        $request->validate([
            'period' => 'nullable|in:month,all,7,30,custom', 'month' => 'nullable|date_format:Y-m',
            'sort' => 'nullable|in:points,value,count', 'search' => 'nullable|string|max:100',
            'page' => 'nullable|integer|min:1|max:1000000',
        ]);
        $periodMode = $request->query('period') ?: 'month';
        $selectedMonth = $request->query('month') ?: now('Asia/Jakarta')->format('Y-m');
        if ($periodMode === 'month') {
            $from = CarbonImmutable::parse($selectedMonth.'-01', 'Asia/Jakarta')->startOfDay();
            $to = $from->endOfMonth();
        } elseif ($periodMode === 'all') {
            $first = Sewa::where('status', 'completed')->whereNotNull('paid_at')->whereNotNull('recognized_at')
                ->whereHas('member', fn ($query) => $query->where('role', 'member'))->min('recognized_at');
            $from = $first ? CarbonImmutable::parse($first, config('app.timezone'))->setTimezone('Asia/Jakarta')->startOfDay() : CarbonImmutable::today('Asia/Jakarta');
            $to = CarbonImmutable::now('Asia/Jakarta')->endOfDay();
            if ($from->gt($to)) {
                $from = $to->startOfDay();
            }
        } else {
            [$from, $to] = $reports->period($request);
        }
        // Old links using count now open the default points ranking.
        $sortBy = $request->query('sort') === 'value' ? 'value' : 'points';
        $rows = $reports->leaderboard($from, $to, $sortBy);
        $searchQuery = trim($request->query('search') ?? '');
        $filtered = $rows->filter(function ($row) use ($searchQuery) {
            if ($searchQuery === '') {
                return true;
            }
            $nameMatch = mb_stripos($row['member']->name, $searchQuery) !== false;
            $digits = preg_replace('/\D/', '', $searchQuery);
            $phone = str_starts_with($digits, '0') ? '62'.substr($digits, 1) : (str_starts_with($digits, '8') ? '62'.$digits : $digits);

            return $nameMatch || ($digits !== '' && str_contains($row['member']->phone ?? '', $phone));
        })->values();
        $page = (int) $request->query('page', 1);
        $ranking = new LengthAwarePaginator($filtered->forPage($page, 10)->values(), $filtered->count(), 10, $page, [
            'path' => $request->url(), 'query' => $request->except('page'),
        ]);

        return view('pages.admin.members.leaderboard', compact('rows', 'ranking', 'from', 'to', 'periodMode', 'selectedMonth', 'sortBy', 'searchQuery'));
    }
}
