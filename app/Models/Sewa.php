<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Carbon\Carbon;

class Sewa extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_sewa',
        'nama_penyewa',
        'alamat',
        'no_wa',
        'instagram',
        'jaminan',
        'tgl_sewa',
        'jam_sewa',
        'tgl_kembali',
        'jam_kembali',
        'durasi_sewa',
        'cabang',
        'total_harga',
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
        'tgl_sewa' => 'date',
        'tgl_kembali' => 'date',
        'tgl_diambil' => 'date',
        'tgl_dikembalikan' => 'date',
        'tgl_selesai_cuci' => 'date',
    ];

    /**
     * Check if this completed rental is still in washing buffer for a specific target date.
     */
    public function isInWashingBuffer($targetDate = null): bool
    {
        if ($this->status !== 'completed' || $this->status_cuci !== 'proses_cuci' || !$this->tgl_selesai_cuci) {
            return false;
        }

        $target = $targetDate ? Carbon::parse($targetDate)->startOfDay() : Carbon::today();
        return $this->tgl_selesai_cuci->gt($target);
    }

    /**
     * Get the items for the rental booking.
     */
    public function items(): HasMany
    {
        return $this->hasMany(SewaItem::class);
    }

    /**
     * Get the products rented in this booking.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'sewa_items')
                    ->withPivot('qty', 'harga_unit')
                    ->withTimestamps();
    }

    /**
     * Get Carbon datetime for scheduled pickup.
     */
    public function getScheduledPickupDatetime(): ?Carbon
    {
        if (!$this->tgl_sewa) return null;
        $jam = $this->jam_sewa ?: '12:00';
        return Carbon::parse($this->tgl_sewa->format('Y-m-d') . ' ' . $jam);
    }

    /**
     * Get Carbon datetime for scheduled return.
     */
    public function getScheduledReturnDatetime(): ?Carbon
    {
        if (!$this->tgl_kembali) return null;
        $jam = $this->jam_kembali ?: '12:00';
        return Carbon::parse($this->tgl_kembali->format('Y-m-d') . ' ' . $jam);
    }

    /**
     * Get Carbon datetime for actual pickup.
     */
    public function getActualPickupDatetime(): ?Carbon
    {
        if ($this->tgl_diambil) {
            $jam = $this->jam_diambil ?: '12:00';
            return Carbon::parse($this->tgl_diambil->format('Y-m-d') . ' ' . $jam);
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
        if (!$this->tgl_dikembalikan) return null;
        $jam = $this->jam_dikembalikan ?: '12:00';
        return Carbon::parse($this->tgl_dikembalikan->format('Y-m-d') . ' ' . $jam);
    }

    /**
     * Calculate lateness status and hours late.
     */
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

        // Case 2: Active rental but past effective return deadline (24h * durasi_sewa from pickup time)
        if ($this->status === 'active') {
            $effectiveReturn = $this->getEffectiveReturnDatetime();
            if ($effectiveReturn && $now->greaterThan($effectiveReturn)) {
                $minutesLate = $effectiveReturn->diffInMinutes($now);
                $hoursLate = (int) ceil($minutesLate / 60);
                return [
                    'is_late' => true,
                    'type' => 'return',
                    'hours' => $hoursLate,
                    'text' => "Telat Pengembalian ({$hoursLate} Jam)",
                ];
            }
        }

        // Case 3: Completed rental that was returned after effective return deadline
        if ($this->status === 'completed') {
            $effectiveReturn = $this->getEffectiveReturnDatetime();
            $actualReturn = $this->getActualReturnDatetime();
            if ($effectiveReturn && $actualReturn && $actualReturn->greaterThan($effectiveReturn)) {
                $minutesLate = $effectiveReturn->diffInMinutes($actualReturn);
                $hoursLate = (int) ceil($minutesLate / 60);
                return [
                    'is_late' => true,
                    'type' => 'completed_late',
                    'hours' => $hoursLate,
                    'text' => "Selesai (Telat {$hoursLate} Jam)",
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
