<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreHoliday extends Model
{
    protected $fillable = [
        'is_active',
        'branches',
        'tgl_mulai',
        'tgl_selesai',
        'keterangan',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'branches' => 'array',
        'tgl_mulai' => 'date',
        'tgl_selesai' => 'date',
    ];

    public const BRANCHES = ['Situbondo', 'Bondowoso'];

    public function closedBranches(): array
    {
        // Existing holiday settings continue to apply to both branches.
        return $this->branches ?? self::BRANCHES;
    }

    public function branchLabel(): string
    {
        return 'Cabang '.implode(' & ', $this->closedBranches());
    }

    public function expireIfEnded(): void
    {
        if ($this->is_active && $this->tgl_selesai && $this->tgl_selesai->lt(today())) {
            // Match the saved dates so a concurrent admin update cannot be disabled.
            $updated = self::whereKey($this->getKey())
                ->where('is_active', true)
                ->whereDate('tgl_selesai', '<', today()->toDateString())
                ->update(['is_active' => false]);

            if ($updated) {
                $this->is_active = false;
            }
        }
    }

    /**
     * Get the current active holiday configuration.
     */
    public static function getActiveHoliday(): ?self
    {
        $holiday = self::first();
        $holiday?->expireIfEnded();
        if ($holiday && $holiday->is_active && $holiday->tgl_mulai && $holiday->tgl_selesai && $holiday->tgl_selesai->gte(today())) {
            return $holiday;
        }

        return null;
    }

    /**
     * Check if a specific date range overlaps with the active holiday.
     */
    /** @return array{is_blocked: false}|array{is_blocked: true, holiday: self, message: string} */
    public static function isDateRangeOverlapping(string $startDate, string $endDate, ?string $branch = null): array
    {
        $activeHoliday = self::getActiveHoliday();
        if (! $activeHoliday || ($branch !== null
            ? ! in_array($branch, $activeHoliday->closedBranches(), true)
            : array_diff(self::BRANCHES, $activeHoliday->closedBranches()) !== [])) {
            return ['is_blocked' => false];
        }

        $holidayStart = $activeHoliday->tgl_mulai->format('Y-m-d');
        $holidayEnd = $activeHoliday->tgl_selesai->format('Y-m-d');

        // Check date range overlap: startDate <= holidayEnd AND endDate >= holidayStart
        if ($startDate <= $holidayEnd && $endDate >= $holidayStart) {
            return [
                'is_blocked' => true,
                'holiday' => $activeHoliday,
                'message' => $activeHoliday->branchLabel().' tutup/libur dari tanggal '.$activeHoliday->tgl_mulai->format('d M Y').' s/d '.$activeHoliday->tgl_selesai->format('d M Y').($activeHoliday->keterangan ? " ({$activeHoliday->keterangan})" : '').'. Pengambilan maupun pengembalian sewa tidak dapat diproses pada periode libur tersebut.',
            ];
        }

        return ['is_blocked' => false];
    }
}
