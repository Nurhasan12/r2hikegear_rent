<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sewa extends Model
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    public function payments(): HasMany
    {
        return $this->hasMany(RentalPayment::class)->latest('id');
    }

    protected $fillable = [
        'points_processed_at', 'member_id', 'confirmed_at', 'completed_at', 'paid_at', 'recognized_at',
        'point_rule_snapshot', 'rental_subtotal', 'voucher_discount', 'point_discount',
        'refunded_rental', 'requested_voucher', 'loyalty_eligible', 'paid_amount',
        'kode_sewa',
        'nama_penyewa',
        'alamat',
        'no_wa',
        'instagram',
        'jaminan',
        'payment_method',
        'tgl_sewa',
        'jam_sewa',
        'tgl_kembali',
        'jam_kembali',
        'durasi_sewa',
        'cabang',
        'total_harga',
        'late_fee',
        'late_fee_hours',
        'status',
        'tgl_diambil',
        'jam_diambil',
        'nama_pengambil',
        'tgl_dikembalikan',
        'jam_dikembalikan',
        'status_cuci',
        'tgl_selesai_cuci',
    ];

    protected $casts = [
        'late_fee' => 'integer', 'late_fee_hours' => 'integer',
        'points_processed_at' => 'datetime', 'confirmed_at' => 'datetime', 'completed_at' => 'datetime', 'paid_at' => 'datetime',
        'recognized_at' => 'datetime', 'point_rule_snapshot' => 'array', 'loyalty_eligible' => 'boolean',
        'tgl_sewa' => 'date',
        'tgl_kembali' => 'date',
        'tgl_diambil' => 'date',
        'tgl_dikembalikan' => 'date',
        'tgl_selesai_cuci' => 'datetime',
    ];

    /** @return BelongsTo<User, $this> */
    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    /** @return HasOne<PointRedemption, $this> */
    public function redemption(): HasOne
    {
        return $this->hasOne(PointRedemption::class);
    }

    public function getNetRentalAttribute(): int
    {
        return max(0, (int) $this->total_harga - (int) $this->late_fee - (int) $this->refunded_rental);
    }

    public function getNetLateFeeAttribute(): int
    {
        // Refunds reduce rental income first, then any remaining late fee.
        return max(0, (int) $this->total_harga - (int) $this->refunded_rental) - $this->net_rental;
    }

    /** @return array{hours: int, amount: int, hourly_rate: float} */
    public function calculateLateFee(\DateTimeInterface|string $returnedAt): array
    {
        $deadline = $this->getEffectiveReturnDatetime();
        $returned = Carbon::parse($returnedAt);
        // Only complete hours count; 59m59s is still within the grace period.
        $hours = $deadline ? (int) floor(max(0, $returned->getTimestamp() - $deadline->getTimestamp()) / 3600) : 0;
        $base = max(0, (int) $this->total_harga - (int) $this->late_fee);

        return [
            'hours' => $hours,
            // Round once after multiplication so fractional rupiah do not accumulate.
            'amount' => (int) round($base * $hours / 24),
            'hourly_rate' => $base / 24,
        ];
    }

    /** @return array{hours: int, amount: int, hourly_rate: float} */
    public function getLateFeeInfo(): array
    {
        $rate = max(0, (int) $this->total_harga - (int) $this->late_fee) / 24;
        if ($this->tgl_dikembalikan) {
            return ['hours' => (int) $this->late_fee_hours, 'amount' => (int) $this->late_fee, 'hourly_rate' => $rate];
        }

        return $this->status === 'active'
            ? $this->calculateLateFee(now())
            : ['hours' => 0, 'amount' => 0, 'hourly_rate' => $rate];
    }

    /**
     * Check whether the washing buffer is still active at the given date and time.
     */
    public function isInWashingBuffer(\DateTimeInterface|string|null $targetDate = null): bool
    {
        if (! in_array($this->status, ['completed', 'cancelled']) || ! $this->tgl_dikembalikan || $this->status_cuci !== 'proses_cuci' || ! $this->tgl_selesai_cuci) {
            return false;
        }

        $target = $targetDate ? Carbon::parse($targetDate) : Carbon::now();

        return $this->tgl_selesai_cuci->gt($target);
    }

    /**
     * Get the items for the rental booking.
     */
    /** @return HasMany<SewaItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(SewaItem::class);
    }

    /**
     * Get the products rented in this booking.
     */
    /** @return BelongsToMany<Product, $this> */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'sewa_items')
            ->withPivot('qty', 'harga_unit', 'normal_price', 'discount_bps', 'damaged_qty', 'inspection_qty', 'return_notes')
            ->withTimestamps();
    }

    /**
     * Get Carbon datetime for scheduled pickup.
     */
    public function getScheduledPickupDatetime(): ?Carbon
    {
        $jam = $this->jam_sewa ?: '12:00';

        return Carbon::parse($this->tgl_sewa->format('Y-m-d').' '.$jam);
    }

    /**
     * Get Carbon datetime for scheduled return.
     */
    public function getScheduledReturnDatetime(): ?Carbon
    {
        $jam = $this->jam_kembali ?: '12:00';

        return Carbon::parse($this->tgl_kembali->format('Y-m-d').' '.$jam);
    }

    /**
     * Get Carbon datetime for actual pickup.
     */
    public function getActualPickupDatetime(): ?Carbon
    {
        if ($this->tgl_diambil) {
            $jam = $this->jam_diambil ?: '12:00';

            return Carbon::parse($this->tgl_diambil->format('Y-m-d').' '.$jam);
        }

        return $this->getScheduledPickupDatetime();
    }

    /**
     * Get Carbon datetime for effective return deadline (24 hours * durasi_sewa from actual pickup time).
     */
    public function getEffectiveReturnDatetime(): ?Carbon
    {
        $durasi = max(1, $this->durasi_sewa ?: 1);

        if ($this->tgl_diambil) {
            $actualPickup = $this->getActualPickupDatetime();

            return $actualPickup ? (clone $actualPickup)->addDays($durasi) : null;
        }

        return $this->getScheduledReturnDatetime();
    }

    /**
     * Get Carbon datetime for actual return if recorded.
     */
    public function getActualReturnDatetime(): ?Carbon
    {
        if (! $this->tgl_dikembalikan) {
            return null;
        }
        $jam = $this->jam_dikembalikan ?: '12:00';

        return Carbon::parse($this->tgl_dikembalikan->format('Y-m-d').' '.$jam);
    }

    /**
     * Calculate lateness status and hours late.
     */
    /** @return array{is_late: bool, type: string, hours: int, text: string} */
    public function getLatenessInfo(): array
    {
        $now = Carbon::now();

        // Case 1: Pending / Booking but past scheduled pickup time
        if (in_array($this->status, ['pending', 'booking'])) {
            $scheduledPickup = $this->getScheduledPickupDatetime();
            if ($scheduledPickup && $now->greaterThan($scheduledPickup)) {
                $minutesLate = $scheduledPickup->diffInMinutes($now);
                $hoursLate = (int) ceil($minutesLate / 60);

                return [
                    'is_late' => true,
                    'type' => 'pickup',
                    'hours' => $hoursLate,
                    'text' => "Telat Diambil ({$hoursLate} Jam)",
                ];
            }
        }

        // Use the same actual-pickup deadline as inventory and late fees.
        if (in_array($this->status, ['active', 'completed']) || ($this->status === 'cancelled' && $this->tgl_diambil)) {
            $deadline = $this->getEffectiveReturnDatetime();
            $returnedAt = $this->getActualReturnDatetime();
            $end = $returnedAt ?? ($this->status !== 'completed' ? $now : null);
            if ($deadline && $end && $end->greaterThan($deadline)) {
                $minutesLate = (int) floor($deadline->diffInSeconds($end) / 60);
                $hoursLate = intdiv($minutesLate, 60);
                $minutes = $minutesLate % 60;
                $duration = $hoursLate > 0 ? "{$hoursLate} jam".($minutes > 0 ? " {$minutes} menit" : '') : ($minutes > 0 ? "{$minutes} menit" : 'kurang dari 1 menit');

                return [
                    'is_late' => true,
                    'type' => $returnedAt ? 'completed_late' : 'return',
                    'hours' => $hoursLate,
                    'text' => "Telat pengembalian · {$duration}",
                ];
            }
        }

        return [
            'is_late' => false,
            'type' => 'normal',
            'hours' => 0,
            'text' => 'Tepat Waktu',
        ];
    }
}
