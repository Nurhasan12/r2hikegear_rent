<?php

namespace App\Services;

use App\Models\PointLedger;
use App\Models\PointRedemption;
use App\Models\PointRule;
use App\Models\Sewa;
use App\Models\User;
use App\Models\VoucherUse;
use Illuminate\Validation\ValidationException;

class LoyaltyService
{
    /** Call inside BusinessTransaction, after obtaining the shared write lock. */
    public function entry(User $member, int $delta, string $kind, string $reason, ?Sewa $sewa = null, ?User $admin = null, ?string $key = null): void
    {
        if ($key && PointLedger::where('idempotency_key', $key)->exists()) {
            return;
        }
        $member->refresh();
        $before = (int) $member->point_units;
        if ($before + $delta < 0) {
            throw ValidationException::withMessages(['points' => 'Saldo poin tidak cukup. Refund ditahan bila poin penghasilan sudah dipakai; lakukan koreksi beralasan terlebih dahulu.']);
        }
        PointLedger::create([
            'member_id' => $member->id, 'sewa_id' => $sewa?->id, 'admin_id' => $admin?->id,
            'kind' => $kind, 'delta_units' => $delta, 'before_units' => $before,
            'after_units' => $before + $delta, 'reason' => $reason, 'idempotency_key' => $key,
        ]);
        $member->forceFill(['point_units' => $before + $delta])->save();
    }

    /** Award once during the transaction that creates the member account. */
    public function welcome(User $member): void
    {
        if ($member->role !== 'member') {
            return;
        }

        $rule = PointRule::current();
        $units = (int) $rule->registration_units;
        $this->entry($member, $units, 'registration', "Bonus pendaftaran member · aturan #{$rule->id}", key: "registration:{$member->id}");
    }

    public function recognize(Sewa $sewa, ?User $admin = null): void
    {
        if ($sewa->status !== 'completed' || ! $sewa->paid_at || ! $sewa->completed_at) {
            return;
        }
        if (! $sewa->recognized_at) {
            $sewa->recognized_at = $sewa->completed_at->gt($sewa->paid_at) ? $sewa->completed_at : $sewa->paid_at;
            $sewa->save();
        }
        if ($sewa->points_processed_at) {
            return;
        }
        $sewa->update(['points_processed_at' => now()]);
        $member = $sewa->member;
        if (! $sewa->loyalty_eligible || ! $member || $member->member_status !== 'active') {
            return;
        }
        $rule = $sewa->point_rule_snapshot;
        if (! $rule) {
            return;
        }
        $units = intdiv($sewa->net_rental * (int) $rule['earn_units'], (int) $rule['earn_rupiah']);
        $this->entry($member, $units, 'earn', 'Poin transaksi selesai dan lunas', $sewa, $admin, "earn:{$sewa->id}");
    }

    public function requestRedemption(Sewa $sewa, User $member, int $units): PointRedemption
    {
        return BusinessTransaction::run(function () use ($sewa, $member, $units) {
            $sewa->refresh();
            $member->refresh();
            abort_unless($sewa->member_id === $member->id && $member->role === 'member', 403);
            if ($member->member_status !== 'active' || ! in_array($sewa->status, ['pending', 'booking']) || $sewa->paid_at || $sewa->paid_amount > 0) {
                throw ValidationException::withMessages(['points' => 'Poin hanya dapat diajukan sebelum pembayaran DP/pelunasan oleh member aktif.']);
            }
            $rule = $sewa->point_rule_snapshot ?? PointRule::current()->snapshot();
            if ((int) $member->point_units < (int) $rule['redeem_min_units']) {
                throw ValidationException::withMessages(['points' => 'Poin Anda kurang. Minimum penukaran '.\App\Support\PointAmount::label((int) $rule['redeem_min_units']).' poin.']);
            }
            if ($units < (int) $rule['redeem_min_units'] || $units % (int) $rule['redeem_step_units'] !== 0 || $units > (int) $member->point_units) {
                throw ValidationException::withMessages(['points' => 'Saldo, minimum, atau kelipatan penukaran tidak memenuhi ketentuan.']);
            }
            $discount = intdiv($units, (int) $rule['redeem_step_units']) * (int) $rule['redeem_value'];
            $voucherDiscount = (int) $sewa->voucher_discount;
            if ($sewa->requested_voucher && ! $voucherDiscount && ! VoucherUse::where('sewa_id', $sewa->id)->whereNull('released_at')->exists()) {
                $voucherDiscount = $this->voucherQuote($sewa)['discount'];
            }
            if ($discount + $voucherDiscount > (int) $sewa->rental_subtotal) {
                throw ValidationException::withMessages(['points' => 'Total potongan poin dan voucher tidak boleh melebihi nilai sewa.']);
            }
            $existing = PointRedemption::where('sewa_id', $sewa->id)->first();
            if ($existing) {
                if ($existing->status === 'pending' && (int) $existing->units === $units) {
                    return $existing;
                }
                throw ValidationException::withMessages(['points' => 'Transaksi sudah memiliki permintaan penukaran.']);
            }

            return PointRedemption::create(['sewa_id' => $sewa->id, 'member_id' => $member->id, 'units' => $units, 'discount' => $discount, 'rule_snapshot' => $rule]);
        });
    }

    public function review(PointRedemption $redemption, User $admin, bool $approve): void
    {
        abort_unless($admin->isAdmin(), 403);
        BusinessTransaction::run(function () use ($redemption, $admin, $approve) {
            $redemption->refresh();
            if ($redemption->status !== 'pending') {
                return;
            }
            $sewa = $redemption->sewa;
            $member = $redemption->member;
            if ($approve) {
                if ($member->member_status !== 'active' || ! in_array($sewa->status, ['pending', 'booking']) || $sewa->paid_at || $sewa->paid_amount > 0 || $redemption->discount > $sewa->total_harga) {
                    throw ValidationException::withMessages(['points' => 'Transaksi atau member tidak lagi memenuhi syarat.']);
                }
                $voucherDiscount = (int) $sewa->voucher_discount;
                if ($sewa->requested_voucher && ! $voucherDiscount && ! VoucherUse::where('sewa_id', $sewa->id)->whereNull('released_at')->exists()) {
                    $voucherDiscount = $this->voucherQuote($sewa)['discount'];
                }
                if ($redemption->discount + $voucherDiscount > (int) $sewa->rental_subtotal) {
                    throw ValidationException::withMessages(['points' => 'Total potongan poin dan voucher melebihi nilai sewa.']);
                }
                $this->entry($member, -(int) $redemption->units, 'redeem', 'Penukaran disetujui admin', $sewa, $admin, "redeem:{$sewa->id}");
                $sewa->update(['point_discount' => $redemption->discount, 'total_harga' => $sewa->total_harga - $redemption->discount]);
            }
            $redemption->update(['status' => $approve ? 'approved' : 'rejected', 'admin_id' => $admin->id, 'reviewed_at' => now()]);
        });
    }

    public function cancel(Sewa $sewa, User $admin, string $reason = 'Pembatalan sewa mengembalikan poin'): void
    {
        $redemption = $sewa->redemption;
        if ($redemption?->status === 'approved') {
            $this->entry($redemption->member, (int) $redemption->units, 'redeem_reversal', $reason, $sewa, $admin, "redeem-reversal:{$sewa->id}");
            $redemption->update(['status' => 'refunded']);
        } elseif ($redemption?->status === 'pending') {
            $redemption->update(['status' => 'rejected', 'admin_id' => $admin->id, 'reviewed_at' => now()]);
        }
        VoucherUse::where('sewa_id', $sewa->id)->whereNull('released_at')->update(['released_at' => now()]);
    }

    public function applyVoucher(Sewa $sewa): void
    {
        if (! $sewa->requested_voucher) {
            return;
        }
        ['voucher' => $voucher, 'discount' => $discount] = $this->voucherQuote($sewa);
        $pending = $sewa->redemption;
        $pointDiscount = $pending?->status === 'pending' ? (int) $pending->discount : (int) $sewa->point_discount;
        if ($discount + $pointDiscount > (int) $sewa->rental_subtotal) {
            throw ValidationException::withMessages(['voucher' => 'Total potongan voucher dan poin melebihi nilai sewa. Tinjau permintaan poin sebelum konfirmasi.']);
        }
        VoucherUse::updateOrCreate(['sewa_id' => $sewa->id], ['voucher_id' => $voucher->id, 'member_id' => $sewa->member_id, 'discount' => $discount]);
        $sewa->update(['voucher_discount' => $discount, 'total_harga' => $sewa->rental_subtotal - $discount - (int) $sewa->point_discount]);
    }

    /** Quote against the rental subtotal so the result is independent of approval order. */
    private function voucherQuote(Sewa $sewa): array
    {
        return app(VoucherService::class)->quote(
            $sewa->requested_voucher, (int) $sewa->rental_subtotal,
            $sewa->member, '62'.$sewa->no_wa, $sewa->id
        );
    }
}
