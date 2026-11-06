<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Voucher;
use App\Services\BusinessTransaction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:all,active,scheduled,expired,exhausted,inactive',
            'type' => 'nullable|in:all,fixed,percent', 'audience' => 'nullable|in:all,general,members,personal',
        ]);
        $searchQuery = trim($request->query('search') ?? '');
        $statusFilter = $request->query('status') ?: 'all';
        $typeFilter = $request->query('type') ?: 'all';
        $audienceFilter = $request->query('audience') ?: 'all';
        $base = Voucher::withCount(['uses' => fn ($q) => $q->whereNull('released_at')]);
        $all = (clone $base)->get(['id', 'active', 'starts_on', 'ends_on', 'quota']);
        $statusCounts = $all->countBy('availability_status');
        $loyaltyDiscounts = app(\App\Services\LoyaltyStatistics::class)->discounts();
        $voucherStats = ['total' => $all->count(), 'active' => $statusCounts->get('active', 0), 'scheduled' => $statusCounts->get('scheduled', 0), 'used' => $all->sum('uses_count')];
        $query = (clone $base)->with('member:id,name,phone');
        $usedSql = '(SELECT COUNT(*) FROM voucher_uses WHERE voucher_uses.voucher_id = vouchers.id AND voucher_uses.released_at IS NULL)';
        if ($statusFilter === 'inactive') {
            $query->where('active', false);
        } elseif ($statusFilter !== 'all') {
            $query->where('active', true);
            if ($statusFilter === 'expired') {
                $query->whereDate('ends_on', '<', today());
            } else {
                $query->whereDate('ends_on', '>=', today());
                if ($statusFilter === 'exhausted') {
                    $query->whereRaw($usedSql.' >= vouchers.quota');
                } else {
                    $query->whereRaw($usedSql.' < vouchers.quota')
                        ->whereDate('starts_on', $statusFilter === 'scheduled' ? '>' : '<=', today());
                }
            }
        }
        $query->when($typeFilter !== 'all', fn ($q) => $q->where('type', $typeFilter));
        if ($audienceFilter !== 'all') {
            $query->where('audience', $audienceFilter);
        }
        $query->when($searchQuery !== '', fn ($q) => $q->where(fn ($match) => $match->where('code', 'like', '%'.$searchQuery.'%')
            ->orWhereHas('member', fn ($member) => $member->where('name', 'like', '%'.$searchQuery.'%')->orWhere('phone', 'like', '%'.$searchQuery.'%'))));
        $vouchers = $query->latest()->paginate(10)->withQueryString();
        $members = User::where('role', 'member')->orderBy('name')->get();

        return view('pages.admin.vouchers.index', compact('vouchers', 'members', 'voucherStats', 'statusCounts', 'searchQuery', 'statusFilter', 'typeFilter', 'audienceFilter', 'loyaltyDiscounts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper(trim($request->input('code', '')))]);
        $data = $request->validate([
            'code' => 'required|alpha_dash|max:50|unique:vouchers,code',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|integer|min:1|max:'.($request->input('type') === 'percent' ? '100' : '100000000'),
            'min_rental' => 'required|integer|min:0|max:100000000',
            'max_discount' => 'nullable|integer|min:1|max:100000000',
            'starts_on' => 'required|date', 'ends_on' => 'required|date|after_or_equal:starts_on',
            'quota' => 'required|integer|min:1|max:1000000', 'per_member_limit' => 'required|integer|min:1|max:1000000',
            'audience' => 'required|in:general,members,personal',
            'member_id' => ['exclude_unless:audience,personal', 'required', Rule::exists('users', 'id')->where('role', 'member')],
        ]);
        BusinessTransaction::run(fn () => Voucher::create([...$data, 'member_id' => $data['audience'] === 'personal' ? $data['member_id'] : null, 'active' => true]));

        return back()->with('success', 'Voucher dibuat.');
    }

    public function toggle(Request $request, Voucher $voucher): RedirectResponse
    {
        $request->validate(['active' => 'required|boolean']);
        BusinessTransaction::run(fn () => $voucher->update(['active' => $request->boolean('active')]));

        return back()->with('success', 'Status voucher diperbarui.');
    }
}
