<?php

namespace App\Services;

use App\Models\Sewa;
use App\Models\TransaksiKeuangan;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class FinancialReportService
{
    public function period(Request $request): array
    {
        $request->validate([
            'month' => 'nullable|date_format:Y-m',
            'period' => 'nullable|in:month,this_month,last_month,7,30,custom',
            'from' => 'required_if:period,custom|nullable|date_format:Y-m-d',
            'to' => 'required_if:period,custom|nullable|date_format:Y-m-d|after_or_equal:from',
        ]);
        $today = CarbonImmutable::today('Asia/Jakarta');
        $period = $request->query('period') ?: 'month';
        $month = CarbonImmutable::parse(($request->query('month') ?: $today->format('Y-m')).'-01', 'Asia/Jakarta');
        $from = $month->startOfMonth();
        $to = $month->endOfMonth()->startOfDay();
        if ($period === 'this_month' || $period === 'last_month') {
            $month = $period === 'last_month' ? $today->subMonthNoOverflow() : $today;
            $from = $month->startOfMonth();
            $to = $month->endOfMonth()->startOfDay();
        } elseif (in_array($period, ['7', '30'], true)) {
            $from = $today->subDays((int) $period - 1);
            $to = $today;
        } elseif ($period === 'custom') {
            $from = CarbonImmutable::parse($request->query('from'), 'Asia/Jakarta')->startOfDay();
            $to = CarbonImmutable::parse($request->query('to'), 'Asia/Jakarta')->startOfDay();
        }
        if ($from->diffInDays($to) > 366) {
            throw ValidationException::withMessages(['from' => 'Pilih rentang maksimal 367 hari.']);
        }

        return [$from, $to, $period];
    }

    // All arithmetic is in integer cents; conversion to rupiah is only for presentation.
    public function minor(string|int|float|null $value): int
    {
        $text = is_float($value) ? sprintf('%.2f', $value) : (string) ($value ?? '0');
        $parts = explode('.', ltrim($text, '-'));
        $amount = (int) $parts[0] * 100 + (int) substr(str_pad($parts[1] ?? '', 2, '0'), 0, 2);

        return str_starts_with($text, '-') ? -$amount : $amount;
    }

    public function totalsBefore(?CarbonImmutable $before = null): array
    {
        $rentals = Sewa::whereIn('status', ['active', 'completed'])
            ->when($before, fn ($query) => $query->where('tgl_sewa', '<', $before->toDateString()))
            ->selectRaw('SUM(CASE WHEN total_harga > COALESCE(refunded_rental, 0) THEN total_harga - COALESCE(refunded_rental, 0) ELSE 0 END) as amount')->first();
        $rental = $this->minor($rentals?->amount);
        $cash = TransaksiKeuangan::when($before, fn ($query) => $query->where('tanggal', '<', $before->toDateString()))
            ->selectRaw('jenis, affects_profit, SUM(nominal) as amount')->groupBy('jenis', 'affects_profit')->get();
        $income = $rental;
        $expenses = 0;
        $profit = $rental;
        foreach ($cash as $row) {
            $amount = $this->minor($row->amount);
            if ($row->jenis === 'pemasukan') {
                $income += $amount;
            } else {
                $expenses += $amount;
            }
            if ($row->affects_profit) {
                $profit += $row->jenis === 'pemasukan' ? $amount : -$amount;
            }
        }

        return ['income' => $income, 'expenses' => $expenses, 'balance' => $income - $expenses, 'profit' => $profit];
    }

    public function entries(CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        $rows = collect();
        foreach (Sewa::whereIn('status', ['active', 'completed'])
            ->whereBetween('tgl_sewa', [$from->toDateString(), $to->toDateString()])->get() as $rental) {
            $amount = $rental->net_rental * 100;
            $rows->push([
                'date' => $rental->tgl_sewa->toDateString(), 'id' => $rental->id, 'source_order' => 0,
                'source' => 'sewa', 'reference' => $rental->kode_sewa, 'category' => 'Pendapatan sewa',
                'description' => $rental->nama_penyewa, 'income' => $amount, 'expenses' => 0,
                'rental' => $amount, 'late_fee' => 0, 'manual' => 0, 'profit_income' => $amount, 'profit_expenses' => 0,
                'affects_profit' => true, 'detail_url' => route('admin.rentals.show', $rental),
            ]);
            if ($rental->net_late_fee > 0) {
                $fee = $rental->net_late_fee * 100;
                $rows->push([
                    'date' => $rental->tgl_sewa->toDateString(), 'id' => $rental->id, 'source_order' => 1,
                    'source' => 'denda', 'reference' => $rental->kode_sewa, 'category' => 'Pendapatan denda',
                    'description' => $rental->nama_penyewa, 'income' => $fee, 'expenses' => 0,
                    'rental' => 0, 'late_fee' => $fee, 'manual' => 0, 'profit_income' => $fee, 'profit_expenses' => 0,
                    'affects_profit' => true, 'detail_url' => route('admin.rentals.show', $rental),
                ]);
            }
        }
        foreach (TransaksiKeuangan::with('user:id,name')
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])->get() as $cash) {
            $amount = $this->minor($cash->nominal);
            $income = $cash->jenis === 'pemasukan' ? $amount : 0;
            $expenses = $cash->jenis === 'pengeluaran' ? $amount : 0;
            $rows->push([
                'date' => $cash->tanggal->toDateString(), 'id' => $cash->id, 'source_order' => 2,
                'source' => 'manual', 'reference' => 'KAS-'.$cash->id, 'category' => $cash->kategori,
                'description' => $cash->keterangan ?? '', 'income' => $income, 'expenses' => $expenses,
                'rental' => 0, 'late_fee' => 0, 'manual' => $income,
                'profit_income' => $cash->affects_profit ? $income : 0,
                'profit_expenses' => $cash->affects_profit ? $expenses : 0,
                'affects_profit' => (bool) $cash->affects_profit, 'detail_url' => null,
            ]);
        }

        return $rows->sortBy([['date', 'asc'], ['source_order', 'asc'], ['id', 'asc']])->values();
    }

    public function report(CarbonImmutable $from, CarbonImmutable $to, bool $withBookDetails = false): array
    {
        $bookFrom = $from->startOfMonth();
        $bookTo = $to->endOfMonth()->startOfDay();
        $opening = $this->totalsBefore($bookFrom)['balance'];
        $balance = $opening;
        $allEntries = $this->entries($bookFrom, $bookTo)->map(function ($row) use (&$balance) {
            $balance += $row['income'] - $row['expenses'];
            $row['balance'] = $balance;

            return $row;
        });
        $beforeRange = $allEntries->where('date', '<', $from->toDateString());
        $periodOpening = $opening + $beforeRange->sum('income') - $beforeRange->sum('expenses');
        $entries = $allEntries->where('date', '>=', $from->toDateString())->where('date', '<=', $to->toDateString())->values();
        $daily = $entries->groupBy('date');
        $days = collect();
        for ($day = $from; $day->lte($to); $day = $day->addDay()) {
            $rows = $daily->get($day->toDateString(), collect());
            $days->push([
                'date' => $day->toDateString(), 'label' => $day->translatedFormat('d M'), 'day' => $day->day,
                'income' => $rows->sum('income') / 100, 'expenses' => $rows->sum('expenses') / 100,
                'rental' => $rows->sum('rental') / 100, 'late_fee' => $rows->sum('late_fee') / 100, 'manual' => $rows->sum('manual') / 100,
            ]);
        }
        $books = collect();
        $bookBalance = $opening;
        $previousRows = $withBookDetails ? $this->entries($bookFrom->subMonth(), $bookFrom->subDay()) : collect();
        for ($month = $bookFrom; $month->lte($bookTo); $month = $month->addMonth()) {
            $monthRows = $allEntries->filter(fn ($row) => str_starts_with($row['date'], $month->format('Y-m')));
            $income = $monthRows->sum('income');
            $expenses = $monthRows->sum('expenses');
            $profitIncome = $monthRows->sum('profit_income');
            $profitExpenses = $monthRows->sum('profit_expenses');
            $profit = $profitIncome - $profitExpenses;
            $end = $month->endOfMonth()->startOfDay();
            $state = $end->lt(CarbonImmutable::today('Asia/Jakarta')) ? 'closed' : ($month->isFuture() ? 'future' : 'open');
            $previousProfit = $previousRows->sum('profit_income') - $previousRows->sum('profit_expenses');
            $previousIncome = $previousRows->sum('income');
            $categories = $monthRows->where('expenses', '>', 0)->groupBy('category')
                ->map(fn ($rows, $name) => ['name' => $name, 'amount' => $rows->sum('expenses') / 100, 'count' => $rows->count()])
                ->sortByDesc('amount')->values();
            $monthDays = collect();
            if ($withBookDetails) {
                $groupedDays = $monthRows->groupBy('date');
                for ($date = $month; $date->lte($end); $date = $date->addDay()) {
                    $dayRows = $groupedDays->get($date->toDateString(), collect());
                    $monthDays->push(['day' => $date->day, 'date' => $date->toDateString(), 'income' => $dayRows->sum('income') / 100, 'expenses' => $dayRows->sum('expenses') / 100]);
                }
            }
            $books->push([
                'month' => $month->format('Y-m'), 'label' => $month->translatedFormat('F Y'),
                'from' => $month->toDateString(), 'to' => $end->toDateString(), 'state' => $state,
                'opening' => $bookBalance / 100, 'income' => $income / 100, 'expenses' => $expenses / 100,
                'profit' => $profit / 100, 'closing' => ($bookBalance + $income - $expenses) / 100,
                'profit_income' => $profitIncome / 100, 'profit_expenses' => $profitExpenses / 100,
                'count' => $monthRows->count(), 'margin' => $profitIncome > 0 ? round($profit / $profitIncome * 100, 1) : null,
                'rental' => $monthRows->sum('rental') / 100, 'late_fee' => $monthRows->sum('late_fee') / 100, 'manual' => $monthRows->sum('manual') / 100,
                'rental_count' => $monthRows->where('source', 'sewa')->count(),
                'cash_count' => $monthRows->where('source', 'manual')->count(),
                'categories' => $categories, 'days' => $monthDays,
                'previous_label' => $month->subMonth()->translatedFormat('F Y'),
                'has_previous' => $previousRows->isNotEmpty(), 'previous_profit' => $previousProfit / 100,
                'profit_change' => ($profit - $previousProfit) / 100,
                'income_growth' => $previousIncome > 0 ? round(($income - $previousIncome) / $previousIncome * 100, 1) : null,
            ]);
            $bookBalance += $income - $expenses;
            $previousRows = $monthRows;
        }
        $income = $entries->sum('income');
        $expenses = $entries->sum('expenses');
        $profitIncome = $entries->sum('profit_income');
        $profitExpenses = $entries->sum('profit_expenses');

        return [
            'entries' => $entries, 'days' => $days, 'books' => $books,
            'opening' => $periodOpening / 100, 'closing' => ($periodOpening + $income - $expenses) / 100,
            'income' => $income / 100, 'expenses' => $expenses / 100,
            'rental' => $entries->sum('rental') / 100, 'late_fee' => $entries->sum('late_fee') / 100, 'manual' => $entries->sum('manual') / 100,
            'movement' => ($income - $expenses) / 100, 'profit' => ($profitIncome - $profitExpenses) / 100,
            'profit_income' => $profitIncome / 100, 'profit_expenses' => $profitExpenses / 100,
            'non_profit_income' => ($income - $profitIncome) / 100,
            'non_profit_expenses' => ($expenses - $profitExpenses) / 100,
            'margin' => $profitIncome > 0 ? round(($profitIncome - $profitExpenses) / $profitIncome * 100, 1) : null,
        ];
    }
}
