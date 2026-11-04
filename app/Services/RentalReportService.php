<?php

namespace App\Services;

use App\Models\Sewa;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RentalReportService
{
    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} */
    public function period(Request $request): array
    {
        $request->validate([
            'period' => 'nullable|in:7,30,custom',
            'from' => 'required_if:period,custom|nullable|date_format:Y-m-d',
            'to' => 'required_if:period,custom|nullable|date_format:Y-m-d|after_or_equal:from',
        ]);
        $end = CarbonImmutable::today('Asia/Jakarta');
        $start = $end->subDays($request->input('period', '7') === '30' ? 29 : 6);
        if ($request->input('period') === 'custom') {
            $start = CarbonImmutable::parse($request->input('from'), 'Asia/Jakarta');
            $end = CarbonImmutable::parse($request->input('to'), 'Asia/Jakarta');
        }
        if ($start->diffInDays($end) > 366) {
            throw ValidationException::withMessages(['from' => 'Pilih rentang maksimal 367 hari.']);
        }

        return [$start->startOfDay(), $end->endOfDay()];
    }

    /** @return Builder<Sewa> */
    public function rentals(CarbonImmutable $from, CarbonImmutable $to): Builder
    {
        // Timestamps are persisted in the application's timezone by Laravel.
        return Sewa::where('status', 'completed')->whereNotNull('paid_at')->whereNotNull('recognized_at')
            ->whereBetween('recognized_at', [$from->setTimezone(config('app.timezone')), $to->setTimezone(config('app.timezone'))])
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('rental_refunds')->whereColumn('rental_refunds.sewa_id', 'sewas.id')->whereColumn('rental_refunds.cumulative_amount', 'sewas.total_harga'));
    }

    /** @return array{days: list<array{date:string, count:int, value:int}>, count:int, value:int, average:float|int} */
    public function trend(CarbonImmutable $from, CarbonImmutable $to, string $basis = 'recognized'): array
    {
        if ($basis === 'operational') {
            // Include legacy rentals without inventing payment or recognition timestamps.
            $rentals = Sewa::whereIn('status', ['active', 'completed'])
                ->whereBetween('tgl_sewa', [$from->toDateString(), $to->toDateString()])
                ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('rental_refunds')->whereColumn('rental_refunds.sewa_id', 'sewas.id')->whereColumn('rental_refunds.cumulative_amount', 'sewas.total_harga'))
                ->get();
            $grouped = $rentals->groupBy(fn ($rental) => $rental->tgl_sewa->toDateString());
        } else {
            $rentals = $this->rentals($from, $to)->get();
            $grouped = $rentals->groupBy(fn ($rental) => $rental->recognized_at->setTimezone('Asia/Jakarta')->toDateString());
        }
        $days = [];
        for ($day = $from; $day->lte($to); $day = $day->addDay()) {
            $rows = $grouped->get($day->toDateString(), collect());
            $days[] = ['date' => $day->toDateString(), 'count' => $rows->count(), 'value' => $rows->sum('net_rental')];
        }
        $count = array_sum(array_column($days, 'count'));
        $value = array_sum(array_column($days, 'value'));

        return ['days' => $days, 'count' => $count, 'value' => $value, 'average' => $count ? round($value / $count) : 0];
    }
}
