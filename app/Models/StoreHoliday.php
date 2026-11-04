<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreHoliday extends Model
{
    protected $fillable = [
        'is_active',
        'tgl_mulai',
        'tgl_selesai',
        'keterangan',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'tgl_mulai' => 'date',
        'tgl_selesai' => 'date',
    ];

    /**
     * Get the current active holiday configuration.
     */
    public static function getActiveHoliday(): ?self
    {
        $holiday = self::first();
        if ($holiday && $holiday->is_active && $holiday->tgl_mulai && $holiday->tgl_selesai) {
            return $holiday;
        }

        return null;
    }

    /**
     * Check if a specific date range overlaps with the active holiday.
     */
    /** @return array{is_blocked: false}|array{is_blocked: true, holiday: self, message: string} */
    public static function isDateRangeOverlapping(string $startDate, string $endDate): array
    {
        $activeHoliday = self::getActiveHoliday();
        if (! $activeHoliday) {
            return ['is_blocked' => false];
        }

        $holidayStart = $activeHoliday->tgl_mulai->format('Y-m-d');
        $holidayEnd = $activeHoliday->tgl_selesai->format('Y-m-d');

        // Check date range overlap: startDate <= holidayEnd AND endDate >= holidayStart
        if ($startDate <= $holidayEnd && $endDate >= $holidayStart) {
            return [
                'is_blocked' => true,
                'holiday' => $activeHoliday,
                'message' => 'Toko TUTUP/LIBUR dari tanggal '.$activeHoliday->tgl_mulai->format('d M Y').' s/d '.$activeHoliday->tgl_selesai->format('d M Y').($activeHoliday->keterangan ? " ({$activeHoliday->keterangan})" : '').'. Pengambilan maupun pengembalian sewa tidak dapat diproses pada periode libur tersebut.',
            ];
        }

        return ['is_blocked' => false];
    }
}
