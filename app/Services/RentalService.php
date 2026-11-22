<?php

namespace App\Services;

use App\Models\PointRule;
use App\Models\Product;
use App\Models\Sewa;
use App\Models\StockMovement;
use App\Models\User;
use App\Support\PhoneNumber;
use App\Support\PointAmount;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RentalService
{
    public function __construct(private InventoryService $inventory, private LoyaltyService $loyalty) {}

    /**
     * @param  array<string, mixed>  $data
     * @param  array<array-key, mixed>  $items
     * @return array{0: Sewa, 1: list<array{product: Product, qty: int, harga_unit: int}>}
     */
    public function create(array $data, array $items, ?User $member): array
    {
        return BusinessTransaction::run(function () use ($data, $items, $member) {
            $requestedPoints = isset($data['redeem_points']) && $data['redeem_points'] !== ''
                ? PointAmount::units((string) $data['redeem_points']) : null;
            if ($requestedPoints !== null && $requestedPoints <= 0) {
                throw ValidationException::withMessages(['redeem_points' => 'Jumlah poin yang diajukan harus lebih dari 0.']);
            }
            if ($requestedPoints !== null && (! $member || $member->member_status !== 'active')) {
                throw ValidationException::withMessages(['loyalty_option' => 'Masuk sebagai member aktif untuk menggunakan poin.']);
            }
            $grouped = [];
            if (! array_is_list($items) || count($items) < 1 || count($items) > 100) {
                throw ValidationException::withMessages(['items' => 'Pilih 1–100 jenis produk.']);
            }
            foreach ($items as $item) {
                if (! is_array($item)) {
                    throw ValidationException::withMessages(['items' => 'Daftar produk tidak valid.']);
                }
                $id = $item['product_id'] ?? null;
                $qty = $item['qty'] ?? null;
                if (! is_scalar($id) || ! filter_var($id, FILTER_VALIDATE_INT) || ! is_scalar($qty) || ! filter_var($qty, FILTER_VALIDATE_INT) || (int) $qty < 1 || (int) $qty > 10000) {
                    throw ValidationException::withMessages(['items' => 'Produk dan jumlah barang tidak valid.']);
                }
                $grouped[(int) $id] = ($grouped[(int) $id] ?? 0) + (int) $qty;
            }
            ksort($grouped);
            $validated = [];
            $daily = 0;
            foreach ($grouped as $id => $qty) {
                $product = Product::findOrFail($id);
                $this->inventory->assertAvailable($product, $data['tgl_sewa'], $data['tgl_kembali'], $qty);
                $validated[] = ['product' => $product, 'qty' => $qty, 'harga_unit' => $product->rental_price];
                $daily += $product->rental_price * $qty;
            }
            $duration = max(1, (int) Carbon::parse($data['tgl_sewa'])->diffInDays(Carbon::parse($data['tgl_kembali'])));
            $total = $daily * $duration;
            if ($total > 2000000000) {
                throw ValidationException::withMessages(['items' => 'Nilai sewa melewati batas transaksi.']);
            }
            $phone = $member ? $member->phone : PhoneNumber::normalize($data['no_wa']);
            if (! $phone) {
                throw ValidationException::withMessages(['phone' => 'Akun member harus memiliki nomor HP.']);
            }
            $sewa = Sewa::create([
                ...collect($data)->only(['nama_penyewa', 'alamat', 'instagram', 'jaminan', 'tgl_sewa', 'jam_sewa', 'tgl_kembali', 'jam_kembali', 'cabang'])->all(),
                'kode_sewa' => 'REN-'.strtoupper(Str::random(10)),
                'no_wa' => substr($phone, 2), 'member_id' => $member?->id,
                'payment_method' => $data['payment_method'] ?? 'cash',
                'durasi_sewa' => $duration, 'total_harga' => $total, 'rental_subtotal' => $total,
                'status' => 'pending', 'loyalty_eligible' => true,
                'requested_voucher' => ! empty($data['voucher_code']) ? strtoupper(trim($data['voucher_code'])) : null,
            ]);
            foreach ($validated as $item) {
                $sewa->items()->create([
                    'product_id' => $item['product']->id, 'qty' => $item['qty'],
                    'normal_price' => $item['product']->harga_sewa,
                    'discount_bps' => $item['product']->effective_discount_bps,
                    'harga_unit' => $item['harga_unit'],
                ]);
            }
            if ($sewa->requested_voucher) {
                if (! $member) {
                    $this->loyalty->applyVoucher($sewa);
                }
            }
            if ($requestedPoints !== null) {
                $sewa->setRelation('redemption', $this->loyalty->requestRedemption($sewa, $member, $requestedPoints));
            }

            return [$sewa, $validated];
        });
    }

    public function confirm(Sewa $sewa, array $data = [], ?User $admin = null): void
    {
        BusinessTransaction::run(function () use ($sewa, $data, $admin) {
            $sewa->refresh();
            if ($sewa->status === 'booking') {
                return;
            }
            if ($sewa->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Hanya permintaan pending yang dapat dikonfirmasi.']);
            }
            $subtotal = 0;
            foreach ($sewa->items()->with('product')->get() as $item) {
                $this->inventory->assertAvailable($item->product, $sewa->tgl_sewa->toDateString(), $sewa->tgl_kembali->toDateString(), $item->qty, $sewa->id);
                if ($sewa->loyalty_eligible) {
                    $item->update([
                        'normal_price' => $item->product->harga_sewa,
                        'discount_bps' => $item->product->effective_discount_bps,
                        'harga_unit' => $item->product->rental_price,
                    ]);
                } elseif ($item->normal_price === null) {
                    $item->update(['normal_price' => $item->harga_unit]);
                }
                $subtotal += $item->harga_unit * $item->qty * $sewa->durasi_sewa;
            }
            if ($subtotal > 2000000000) {
                throw ValidationException::withMessages(['items' => 'Nilai sewa melewati batas transaksi.']);
            }
            if ($subtotal < $sewa->point_discount) {
                throw ValidationException::withMessages(['points' => 'Harga terbaru tidak mencukupi potongan poin yang disetujui.']);
            }
            $sewa->update([
                'rental_subtotal' => $subtotal, 'total_harga' => $subtotal - $sewa->point_discount,
                'point_rule_snapshot' => $sewa->point_rule_snapshot ?? PointRule::current()->snapshot(),
            ]);
            $this->loyalty->applyVoucher($sewa);
            $sewa->update(['status' => 'booking', 'confirmed_at' => now()]);
            $this->collectStagePayment($sewa, $data, $admin, 'confirmation');
        });
    }

    /** @param array<string, mixed> $data */
    public function activate(Sewa $sewa, array $data, User $admin): void
    {
        BusinessTransaction::run(function () use ($sewa, $data, $admin) {
            $sewa->refresh();
            if ($sewa->status === 'active') {
                return;
            }
            if ($sewa->status !== 'booking') {
                throw ValidationException::withMessages(['status' => 'Sewa harus berstatus booking.']);
            }
            $pickupDate = $data['tgl_diambil'];
            foreach ($sewa->items()->with('product')->get() as $item) {
                $this->inventory->assertAvailable($item->product, min($pickupDate, $sewa->tgl_sewa->toDateString()), max($pickupDate, $sewa->tgl_kembali->toDateString()), $item->qty, $sewa->id);
                $this->movement($sewa, $item->product_id, 'out', $item->qty, $pickupDate.' '.($data['jam_diambil'] ?? date('H:i')), $admin);
            }
            $sewa->update([
                'status' => 'active', 'tgl_diambil' => $pickupDate,
                'jam_diambil' => $data['jam_diambil'] ?? date('H:i'), 'nama_pengambil' => $data['nama_pengambil'],
            ]);
            $this->collectStagePayment($sewa, $data, $admin, 'pickup');
        });
    }

    /** @param array<string, mixed> $data */
    public function returnRental(Sewa $sewa, array $data, User $admin): void
    {
        BusinessTransaction::run(function () use ($sewa, $data, $admin) {
            $sewa->refresh();
            if ($sewa->status === 'completed' || $sewa->tgl_dikembalikan) {
                return;
            }
            if ($sewa->status !== 'active' && ! ($sewa->status === 'cancelled' && $sewa->tgl_diambil)) {
                throw ValidationException::withMessages(['status' => 'Tidak ada barang keluar yang dapat dikembalikan.']);
            }
            $date = $data['tgl_dikembalikan'];
            $returnTime = $data['jam_dikembalikan'] ?? now()->format('H:i');
            $returnedAt = Carbon::parse($date.' '.$returnTime);
            if ($returnedAt->isFuture()) {
                throw ValidationException::withMessages(['jam_dikembalikan' => 'Waktu pengembalian tidak boleh di masa depan.']);
            }
            if ($sewa->tgl_diambil && $returnedAt->lt($sewa->getActualPickupDatetime())) {
                throw ValidationException::withMessages(['jam_dikembalikan' => 'Pengembalian tidak boleh mendahului waktu pengambilan.']);
            }
            $lateFee = $sewa->status === 'cancelled'
                ? ['hours' => 0, 'amount' => 0]
                : $sewa->calculateLateFee($returnedAt);
            $rentalTotal = max(0, (int) $sewa->total_harga - (int) $sewa->late_fee);
            if ($sewa->status !== 'cancelled' && (isset($data['return_rental_amount']) || isset($data['return_late_fee_amount']))) {
                foreach (['return_rental_amount', 'return_late_fee_amount'] as $field) {
                    if (filter_var($data[$field] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2000000000]]) === false) {
                        throw ValidationException::withMessages([$field => 'Masukkan nominal pelunasan dalam rupiah bulat, minimal Rp0.']);
                    }
                }
                // Existing payments settle rental first; only unpaid amounts are editable.
                $paidRental = min((int) $sewa->paid_amount, $rentalTotal);
                $paidFee = max(0, (int) $sewa->paid_amount - $rentalTotal);
                $rentalTotal = $paidRental + (int) $data['return_rental_amount'];
                $lateFee['amount'] = $paidFee + (int) $data['return_late_fee_amount'];
            }
            $total = $rentalTotal + $lateFee['amount'];
            if ($total > 2000000000) {
                throw ValidationException::withMessages(['return_rental_amount' => 'Total tagihan maksimal Rp2.000.000.000.']);
            }
            if ($sewa->tgl_diambil && $date < $sewa->tgl_diambil->toDateString()) {
                throw ValidationException::withMessages(['tgl_dikembalikan' => 'Pengembalian tidak boleh mendahului pengambilan.']);
            }
            $direct = ($data['mode_cuci'] ?? 'auto') === 'direct_ready';
            foreach ($sewa->items()->with('product')->get() as $item) {
                $condition = $data['conditions'][$item->product_id] ?? [];
                $damaged = (int) ($condition['damaged_qty'] ?? 0);
                $inspection = (int) ($condition['inspection_qty'] ?? 0);
                if ($damaged < 0 || $inspection < 0 || $damaged + $inspection > $item->qty) {
                    throw ValidationException::withMessages(['conditions' => 'Jumlah rusak dan pemeriksaan melebihi barang yang dikembalikan.']);
                }
                $item->update(['damaged_qty' => $damaged, 'inspection_qty' => $inspection, 'return_notes' => $condition['notes'] ?? 'Diperiksa admin; sisanya baik']);
                $item->product->increment('stock_perbaikan', $damaged);
                $item->product->increment('stock_inspection', $inspection);
                $this->movement($sewa, $item->product_id, 'in', $item->qty, $date.' '.$returnTime, $admin, $item->return_notes);
            }
            $sewa->update([
                'status' => $sewa->status === 'cancelled' ? 'cancelled' : 'completed',
                'completed_at' => now(), 'tgl_dikembalikan' => $date,
                'jam_dikembalikan' => $returnTime,
                'late_fee' => $lateFee['amount'], 'late_fee_hours' => $lateFee['hours'],
                'total_harga' => $total,
                'rental_subtotal' => $rentalTotal + (int) $sewa->voucher_discount + (int) $sewa->point_discount,
                'paid_at' => (int) $sewa->paid_amount < $total ? null : $sewa->paid_at,
                'status_cuci' => $direct ? 'selesai_cuci' : 'proses_cuci',
                'tgl_selesai_cuci' => ($direct ? $returnedAt : $returnedAt->copy()->addHours(24))->toDateTimeString(),
            ]);
            if ($sewa->status !== 'cancelled') {
                $this->collectStagePayment($sewa, $data, $admin, 'return', required: true);
            }
            $this->loyalty->recognize($sewa, $admin);
        });
    }

    public function cancel(Sewa $sewa, User $admin): void
    {
        BusinessTransaction::run(function () use ($sewa, $admin) {
            $sewa->refresh();
            if ($sewa->status === 'cancelled') {
                return;
            }
            if ($sewa->status === 'completed' || $sewa->paid_at) {
                throw ValidationException::withMessages(['status' => 'Sewa selesai/lunas harus ditangani melalui refund, bukan pembatalan.']);
            }
            $this->loyalty->cancel($sewa, $admin);
            // Cancellation releases the allocation while preserving actual pickup history.
            $sewa->update(['status' => 'cancelled']);
        });
    }

    public function pay(Sewa $sewa, User $admin): void
    {
        $sewa->refresh();
        if ($sewa->paid_at) {
            return;
        }
        $this->recordPayment($sewa, $admin, max(0, (int) $sewa->total_harga - (int) $sewa->paid_amount),
            in_array($sewa->payment_method, ['cash', 'qris', 'transfer']) ? $sewa->payment_method : 'cash',
            'settle:'.$sewa->id.':'.$sewa->total_harga);
    }

    public function recordPayment(Sewa $sewa, User $admin, int $amount, string $method, string $key, ?string $notes = null): void
    {
        BusinessTransaction::run(function () use ($sewa, $admin, $amount, $method, $key, $notes) {
            $sewa->refresh();
            $existing = \App\Models\RentalPayment::where('idempotency_key', $key)->first();
            if ($existing) {
                if ($existing->sewa_id !== $sewa->id || (int) $existing->amount !== $amount || $existing->method !== $method) {
                    throw ValidationException::withMessages(['payment' => 'Form pembayaran sudah digunakan. Muat ulang halaman.']);
                }
                return;
            }
            if (! in_array($sewa->status, ['booking', 'active', 'completed'])) {
                throw ValidationException::withMessages(['payment' => 'Konfirmasi sewa terlebih dahulu.']);
            }
            if ($sewa->paid_at) {
                return;
            }
            $remaining = max(0, (int) $sewa->total_harga - (int) $sewa->paid_amount);
            if (! in_array($method, ['cash', 'qris', 'transfer']) || $amount < 0 || ($amount === 0 && $remaining > 0) || $amount > $remaining) {
                throw ValidationException::withMessages(['amount' => 'Nominal pembayaran harus lebih dari nol dan tidak melebihi sisa tagihan.']);
            }
            if ($sewa->redemption()->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages(['payment' => 'Setujui atau tolak permintaan penukaran poin terlebih dahulu agar tagihan final sebelum menerima pembayaran.']);
            }
            $sewa->payments()->create([
                'admin_id' => $admin->id, 'amount' => $amount, 'method' => $method,
                'notes' => $notes, 'idempotency_key' => $key,
            ]);
            $sewa->update(['paid_amount' => (int) $sewa->paid_amount + $amount]);
            if ($sewa->status === 'completed' && ! $sewa->completed_at) {
                $sewa->update(['completed_at' => $sewa->getActualReturnDatetime() ?? $sewa->updated_at]);
            }
            if ((int) $sewa->paid_amount >= (int) $sewa->total_harga) {
                $sewa->update(['paid_at' => now()]);
            }
            $this->loyalty->recognize($sewa, $admin);
        });
    }

    /** Cumulative target makes repeated refund submissions idempotent. */
    public function refund(Sewa $sewa, int $totalRefund, string $reason, User $admin): void
    {
        BusinessTransaction::run(function () use ($sewa, $totalRefund, $reason, $admin) {
            $sewa->refresh();
            if (trim($reason) === '' || (! $sewa->paid_at && ! ($sewa->status === 'cancelled' && $sewa->paid_amount > 0)) || $totalRefund < $sewa->refunded_rental || $totalRefund > $sewa->paid_amount) {
                throw ValidationException::withMessages(['refund' => 'Refund harus beralasan, dari transaksi lunas atau DP yang dibatalkan, dan tidak melebihi pembayaran diterima.']);
            }
            if ($totalRefund === (int) $sewa->refunded_rental && ($sewa->total_harga > 0 || DB::table('rental_refunds')->where('sewa_id', $sewa->id)->where('cumulative_amount', $totalRefund)->exists())) {
                return;
            }
            if ($totalRefund === (int) $sewa->total_harga) {
                $this->loyalty->cancel($sewa, $admin, 'Pengembalian poin karena refund penuh: '.$reason);
            }
            $earn = $sewa->member ? (int) $sewa->member->pointLedgers()->where('sewa_id', $sewa->id)->whereIn('kind', ['earn', 'earn_reversal'])->sum('delta_units') : 0;
            if ($earn > 0 && $sewa->point_rule_snapshot) {
                $rule = $sewa->point_rule_snapshot;
                $target = intdiv(max(0, (int) $sewa->total_harga - (int) $sewa->late_fee - $totalRefund) * (int) $rule['earn_units'], (int) $rule['earn_rupiah']);
                if ($target < $earn) {
                    $this->loyalty->entry($sewa->member, $target - $earn, 'earn_reversal', $reason, $sewa, $admin, "refund:{$sewa->id}:{$totalRefund}");
                }
            }
            DB::table('rental_refunds')->insert([
                'sewa_id' => $sewa->id, 'admin_id' => $admin->id,
                'amount' => $totalRefund - $sewa->refunded_rental, 'cumulative_amount' => $totalRefund,
                'reason' => $reason, 'created_at' => now(), 'updated_at' => now(),
            ]);
            $sewa->update(['refunded_rental' => $totalRefund]);
        });
    }

    /** @param array<string, mixed> $data */
    public function edit(Sewa $sewa, array $data, User $admin): void
    {
        BusinessTransaction::run(function () use ($sewa, $data, $admin) {
            $sewa->refresh();
            if ($sewa->status === 'active') {
                $this->editActive($sewa, $data, $admin);

                return;
            }
            if ($sewa->paid_at || $sewa->paid_amount > 0 || in_array($sewa->status, ['completed', 'cancelled'])) {
                throw ValidationException::withMessages(['status' => 'Transaksi dengan pembayaran, selesai, atau batal dikunci. Gunakan refund atau koreksi terpisah.']);
            }
            $target = $data['status'];
            $sync = [];
            $daily = 0;
            $old = $sewa->items()->get()->keyBy('product_id');
            foreach ($data['items'] as $input) {
                $product = Product::whereKey($input['product_id'])->firstOrFail();
                $this->inventory->assertAvailable($product, $data['tgl_sewa'], $data['tgl_kembali'], (int) $input['qty'], $sewa->id);
                $previous = $old->firstWhere('product_id', $product->id);
                $price = $previous->harga_unit ?? $product->rental_price;
                $sync[$product->id] = [
                    'qty' => $input['qty'], 'harga_unit' => $price,
                    'normal_price' => $previous->normal_price ?? $previous->harga_unit ?? $product->harga_sewa,
                    'discount_bps' => $previous->discount_bps ?? $product->effective_discount_bps,
                ];
                $daily += $price * (int) $input['qty'];
            }
            $duration = max(1, (int) Carbon::parse($data['tgl_sewa'])->diffInDays(Carbon::parse($data['tgl_kembali'])));
            $subtotal = $daily * $duration;
            if ($sewa->voucher_discount && $subtotal !== (int) $sewa->rental_subtotal) {
                throw ValidationException::withMessages(['items' => 'Nilai sewa dengan voucher terpakai dikunci agar ketentuan voucher tetap sesuai.']);
            }
            $total = $subtotal - (int) $sewa->point_discount - (int) $sewa->voucher_discount;
            if ($total < 0 || $subtotal > 2000000000) {
                throw ValidationException::withMessages(['items' => 'Nilai sewa tidak mencukupi potongan atau melebihi batas.']);
            }
            $sewa->update([
                ...collect($data)->only(['nama_penyewa', 'alamat', 'no_wa', 'instagram', 'jaminan', 'cabang', 'tgl_sewa', 'tgl_kembali'])->all(),
                'jam_sewa' => $data['jam_sewa'] ?? $sewa->jam_sewa,
                'jam_kembali' => $data['jam_kembali'] ?? $sewa->jam_kembali,
                'durasi_sewa' => $duration, 'rental_subtotal' => $subtotal, 'total_harga' => $total,
            ]);
            $sewa->products()->sync($sync);
            if ($target === 'cancelled') {
                $this->cancel($sewa, $admin);

                return;
            }
            if ($sewa->status === 'pending' && $target !== 'pending') {
                $this->confirm($sewa);
            }
            if ($sewa->status === 'booking' && in_array($target, ['active', 'completed'])) {
                $this->activate($sewa, $data, $admin);
            }
            if ($target === 'completed') {
                $this->returnRental($sewa, $data, $admin);
            }
        });
    }

    /** @param array<string, mixed> $data */
    private function editActive(Sewa $sewa, array $data, User $admin): void
    {
        if ($data['status'] !== 'active') {
            throw ValidationException::withMessages(['status' => 'Gunakan aksi pengembalian atau pembatalan untuk mengubah status sewa aktif.']);
        }
        foreach (['tgl_sewa', 'tgl_kembali'] as $field) {
            if ($data[$field] !== $sewa->$field->toDateString()) {
                throw ValidationException::withMessages([$field => 'Jadwal sewa aktif tetap mengikuti transaksi awal.']);
            }
        }
        foreach (['jam_sewa', 'jam_kembali'] as $field) {
            if (substr($data[$field] ?? $sewa->$field ?? '12:00', 0, 5) !== substr($sewa->$field ?: '12:00', 0, 5)) {
                throw ValidationException::withMessages([$field => 'Jadwal sewa aktif tetap mengikuti transaksi awal.']);
            }
        }
        $old = $sewa->items()->get()->keyBy('product_id');
        $requested = collect($data['items'])->keyBy('product_id');
        if ($requested->isEmpty()) {
            throw ValidationException::withMessages(['items' => 'Sisakan minimal satu jenis barang atau gunakan pembatalan seluruh sewa.']);
        }
        if ($requested->count() !== count($data['items'])) {
            throw ValidationException::withMessages(['items' => 'Produk yang sama hanya boleh dicantumkan sekali.']);
        }
        $extra = 0;
        $changed = false;
        foreach ($old as $id => $item) {
            $remaining = (int) ($requested->get($id)['qty'] ?? 0);
            $removed = (int) $item->qty - $remaining;
            if ($removed <= 0) {
                continue;
            }
            if ($sewa->refunded_rental > 0) {
                throw ValidationException::withMessages(['items' => 'Transaksi dengan refund tidak dapat diubah barangnya.']);
            }
            $changed = true;
            $extra -= $removed * (int) $item->harga_unit * max(1, (int) $sewa->durasi_sewa);
            $this->movement($sewa, $id, 'in', $removed, now()->toDateTimeString(), $admin, 'Pembatalan barang melalui edit sewa aktif; alokasi stok dilepas');
            if ($remaining > 0) {
                $item->update(['qty' => $remaining]);
            } else {
                $item->delete();
            }
        }
        foreach ($requested as $id => $input) {
            $previous = $old->get($id);
            $originalQty = (int) ($previous?->qty ?? 0);
            $added = (int) $input['qty'] - $originalQty;
            if ($added <= 0) {
                continue;
            }
            $changed = true;
            if ($sewa->refunded_rental > 0) {
                throw ValidationException::withMessages(['items' => 'Transaksi dengan refund tidak dapat ditambah barang. Buat transaksi baru.']);
            }
            $product = Product::findOrFail($id);
            $start = min($sewa->tgl_sewa->toDateString(), $sewa->tgl_diambil?->toDateString() ?? $sewa->tgl_sewa->toDateString());
            $end = max(today()->toDateString(), $sewa->tgl_kembali->toDateString(), $sewa->getEffectiveReturnDatetime()?->toDateString() ?? $sewa->tgl_kembali->toDateString());
            $this->inventory->assertAvailable($product, $start, $end, (int) $input['qty'], $sewa->id);
            $price = $previous?->harga_unit ?? $product->rental_price;
            $extra += $added * $price * max(1, (int) $sewa->durasi_sewa);
            if ($previous) {
                $previous->update(['qty' => (int) $input['qty']]);
            } else {
                $sewa->items()->create([
                    'product_id' => $id, 'qty' => (int) $input['qty'], 'harga_unit' => $price,
                    'normal_price' => $product->harga_sewa, 'discount_bps' => $product->effective_discount_bps,
                ]);
            }
            $movement = StockMovement::firstOrCreate([
                'sewa_id' => $sewa->id, 'product_id' => $id, 'kind' => 'out',
            ], [
                'admin_id' => $admin->id, 'qty' => $originalQty,
                'occurred_at' => now(), 'notes' => 'Penambahan barang saat sewa aktif',
            ]);
            $movement->increment('qty', $added);
        }
        $total = (int) $sewa->total_harga + $extra;
        if ($total < 0 || $total > 2000000000) {
            throw ValidationException::withMessages(['items' => 'Nilai sewa tidak mencukupi potongan atau melewati batas transaksi.']);
        }
        $updates = collect($data)->only(['nama_penyewa', 'alamat', 'no_wa', 'instagram', 'jaminan', 'cabang'])->all();
        if ($changed) {
            $updates += [
                'rental_subtotal' => ((int) $sewa->rental_subtotal ?: (int) $sewa->total_harga + (int) $sewa->point_discount + (int) $sewa->voucher_discount - (int) $sewa->late_fee) + $extra,
                'total_harga' => $total,
                'paid_at' => (int) $sewa->paid_amount < $total ? null : ($sewa->paid_at ?? now()),
            ];
        }
        $sewa->update($updates);
    }

    private function collectStagePayment(Sewa $sewa, array $data, ?User $admin, string $stage, bool $required = false): void
    {
        $remaining = max(0, (int) $sewa->total_harga - (int) $sewa->paid_amount);
        $option = $data['payment_option'] ?? 'none';
        if ($remaining === 0) {
            // Zero-value and previously paid rentals also need a consistent paid flag.
            if (! $sewa->paid_at) {
                $sewa->update(['paid_at' => now()]);
            }
            return;
        }
        if ($required && $option !== 'full') {
            throw ValidationException::withMessages(['payment_option' => 'Lunasi sisa tagihan beserta denda sebelum menyelesaikan pengembalian.']);
        }
        if ($option === 'none') {
            return;
        }
        if (! in_array($option, ['partial', 'full'], true) || ! $admin || empty($data['payment_key'])) {
            throw ValidationException::withMessages(['payment_option' => 'Data pembayaran tidak lengkap. Buka ulang form untuk melanjutkan.']);
        }
        if ($option === 'partial' && filter_var($data['payment_amount'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2000000000]]) === false) {
            throw ValidationException::withMessages(['payment_amount' => 'Masukkan nominal pembayaran dalam rupiah bulat, minimal Rp1.']);
        }

        // Full settlement always uses the final server total, including newly calculated fees.
        $amount = $option === 'full' ? $remaining : (int) ($data['payment_amount'] ?? 0);
        $stageLabel = match ($stage) {
            'confirmation' => 'persetujuan sewa',
            'pickup' => 'pengambilan barang',
            default => 'pengembalian barang',
        };
        $this->recordPayment($sewa, $admin, $amount, $data['payment_method'] ?? '',
            'stage:'.$stage.':'.$data['payment_key'], $data['payment_notes'] ?? 'Pembayaran saat '.$stageLabel);
        if ($required && (int) $sewa->paid_amount < (int) $sewa->total_harga) {
            throw ValidationException::withMessages(['payment_option' => 'Sisa tagihan belum lunas. Muat ulang form pengembalian.']);
        }
    }

    private function movement(Sewa $sewa, int $product, string $kind, int $qty, string $at, User $admin, ?string $notes = null): void
    {
        $movement = StockMovement::firstOrNew(['sewa_id' => $sewa->id, 'product_id' => $product, 'kind' => $kind]);
        if ($movement->exists) {
            if ($kind === 'in') {
                $movement->increment('qty', $qty);
            }

            return;
        }
        $movement->fill([
            'admin_id' => $admin->id, 'qty' => $qty, 'occurred_at' => $at, 'notes' => $notes,
        ])->save();
    }
}
