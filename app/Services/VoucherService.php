<?php

namespace App\Services;

use App\Models\Sewa;
use App\Models\User;
use App\Models\Voucher;
use App\Support\PhoneNumber;
use Illuminate\Validation\ValidationException;

class VoucherService
{
    public function quote(string $code, int $subtotal, ?User $member, string $phone, ?int $exceptRental = null): array
    {
        $phone = PhoneNumber::normalize($phone);
        $voucher = Voucher::where('code', strtoupper(trim($code)))->first();
        if (! $voucher || ! $voucher->active || $voucher->starts_on->gt(today()) || $voucher->ends_on->lt(today())
            || ($member && $member->member_status !== 'active')
            || ($voucher->member_id && (! $member || $voucher->member_id !== $member->id))) {
            throw ValidationException::withMessages(['voucher_code' => 'Kode voucher tidak ditemukan atau tidak berlaku untuk Anda.']);
        }
        if (! in_array($voucher->audience, ['general', 'members', 'personal'])) {
            throw ValidationException::withMessages(['voucher_code' => 'Voucher tidak tersedia.']);
        }
        if ($voucher->audience === 'members' && ! $member) {
            throw ValidationException::withMessages(['voucher_code' => 'Voucher ini khusus member. Masuk ke akun member untuk menggunakannya.']);
        }
        if ($voucher->audience === 'personal' && (! $member || $voucher->member_id !== $member->id)) {
            throw ValidationException::withMessages(['voucher_code' => 'Voucher ini khusus member yang dituju.']);
        }
        if ($subtotal < $voucher->min_rental) {
            throw ValidationException::withMessages(['voucher_code' => 'Minimum sewa untuk voucher ini Rp '.number_format($voucher->min_rental, 0, ',', '.').'.']);
        }
        $uses = $voucher->uses()->whereNull('released_at')->when($exceptRental, fn ($q) => $q->where('sewa_id', '!=', $exceptRental));
        if ((clone $uses)->count() >= $voucher->quota) {
            throw ValidationException::withMessages(['voucher_code' => 'Kuota voucher sudah habis.']);
        }
        $customerUses = (clone $uses)->where(function ($q) use ($phone, $member) {
            $q->whereIn('sewa_id', Sewa::select('id')->where('no_wa', substr($phone, 2)));
            if ($member) $q->orWhere('member_id', $member->id);
        })->count();
        if ($customerUses >= $voucher->per_member_limit) {
            throw ValidationException::withMessages(['voucher_code' => 'Batas penggunaan voucher untuk nomor WhatsApp Anda sudah tercapai.']);
        }
        $discount = $voucher->type === 'fixed' ? (int) $voucher->value : intdiv($subtotal * (int) $voucher->value + 50, 100);
        if ($voucher->type === 'percent' && $voucher->max_discount !== null) $discount = min($discount, (int) $voucher->max_discount);

        return ['voucher' => $voucher, 'discount' => min($subtotal, $discount)];
    }
}
