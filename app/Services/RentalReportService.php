<?php

namespace App\Services;

use App\Models\Sewa;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class RentalReportService
{
    /** The same ranking rules serve both the admin and member dashboards. */
    public function leaderboard(CarbonImmutable $from, CarbonImmutable $to, string $sort = 'points'): Collection
    {
        $totals = $this->rentals($from, $to)
            ->selectRaw('member_id, COUNT(*) as rental_count, SUM(CASE WHEN total_harga - COALESCE(late_fee, 0) > COALESCE(refunded_rental, 0) THEN total_harga - COALESCE(late_fee, 0) - COALESCE(refunded_rental, 0) ELSE 0 END) as rental_value')
            ->groupBy('member_id');
        $rows = User::where('users.role', 'member')
            ->leftJoinSub($totals, 'rental_totals', fn ($join) => $join->on('users.id', '=', 'rental_totals.member_id'))
            ->select('users.id', 'users.name', 'users.phone', 'users.member_status', 'users.point_units')
            ->selectRaw('COALESCE(rental_totals.rental_count, 0) as rental_count, COALESCE(rental_totals.rental_value, 0) as rental_value')
            ->get()->map(fn ($member) => [
                'member' => $member, 'points' => (int) $member->point_units,
                'count' => (int) $member->rental_count, 'value' => (int) $member->rental_value,
            ]);
        $order = $sort === 'value'
            ? [['value', 'desc'], ['points', 'desc'], ['member.name', 'asc'], ['member.id', 'asc']]
            : [['points', 'desc'], ['member.name', 'asc'], ['member.id', 'asc']];

        return $rows->sortBy($order)->values()->map(fn ($row, $index) => [...$row, 'rank' => $index + 1]);
    }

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
