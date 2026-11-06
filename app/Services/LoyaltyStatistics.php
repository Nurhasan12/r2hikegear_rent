<?php

namespace App\Services;

use App\Models\PointLedger;
use App\Models\PointRedemption;
use App\Models\PointRule;
use App\Models\Sewa;
use App\Models\User;
use App\Models\VoucherUse;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class LoyaltyStatistics
{
    /** Applied discounts only; pending requests and cancelled rentals are excluded. */
    public function discounts(?CarbonInterface $from = null, ?CarbonInterface $to = null, bool $byConfirmation = false): array
    {
        // Dashboard discounts follow confirmation, including future scheduled rentals.
        // Old rentals without a confirmation timestamp fall back to their creation date.
        $dateColumn = $byConfirmation ? DB::raw('COALESCE(confirmed_at, created_at)') : 'tgl_sewa';
        $rentals = Sewa::whereIn('status', ['booking', 'active', 'completed'])
            ->when($from, fn ($query) => $query->whereDate($dateColumn, '>=', $from->toDateString()))
            ->when($to, fn ($query) => $query->whereDate($dateColumn, '<=', $to->toDateString()));
        $totals = (clone $rentals)->selectRaw('COALESCE(SUM(voucher_discount), 0) as vouchers, COALESCE(SUM(point_discount), 0) as points')->first();
        $voucherUses = VoucherUse::whereNull('released_at')->whereIn('sewa_id', (clone $rentals)->select('id'));
        $redemptions = PointRedemption::where('status', 'approved')->whereIn('sewa_id', (clone $rentals)->select('id'));

        return [
            'voucher_amount' => (int) $totals->vouchers,
            'point_amount' => (int) $totals->points,
            'total_amount' => (int) $totals->vouchers + (int) $totals->points,
            'voucher_uses' => $voucherUses->count(),
            'voucher_codes_used' => (clone $voucherUses)->distinct()->count('voucher_id'),
            'point_units_used' => (int) $redemptions->sum('units'),
        ];
    }

    public function points(?PointRule $rule): array
    {
        $members = User::where('role', 'member')->get(['point_units', 'member_status']);
        $balances = $members->pluck('point_units');
        $step = (int) ($rule?->redeem_step_units ?? 0);
        $value = (int) ($rule?->redeem_value ?? 0);
        $minimum = (int) ($rule?->redeem_min_units ?? 0);

        return [
            'earned_units' => (int) PointLedger::whereIn('kind', ['registration', 'earn', 'earn_reversal'])->sum('delta_units'),
            'balance_units' => (int) $balances->sum(),
            'estimated_value' => $step > 0 ? (int) $balances->sum(fn ($balance) => intdiv(max(0, (int) $balance) * $value, $step)) : 0,
            'redeemable_value' => $step > 0 ? (int) $members->where('member_status', 'active')->sum(fn ($member) => $member->point_units >= $minimum ? intdiv((int) $member->point_units, $step) * $value : 0) : 0,
        ];
    }
}
