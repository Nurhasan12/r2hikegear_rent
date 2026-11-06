<?php

namespace App\Http\Controllers;

use App\Models\FinancialBookNote;
use App\Models\TransaksiKeuangan;
use App\Services\FinancialReportService;
use App\Services\FinanceWorkbookExporter;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KeuanganController extends Controller
{
    public function index(Request $request, FinancialReportService $reports): View|StreamedResponse
    {
        $request->validate([
            'jenis' => 'nullable|in:semua,pemasukan,pengeluaran',
            'search' => 'nullable|string|max:100',
            'export' => 'nullable|in:statement,books',
            'book_month' => 'nullable|date_format:Y-m',
            'statement_page' => 'nullable|integer|min:1|max:1000000',
        ]);
        [$from, $to, $periodMode] = $reports->period($request);
        $loyaltyDiscounts = app(\App\Services\LoyaltyStatistics::class)->discounts($from, $to);
        $selectedMonth = $from->format('Y-m');
        $periodLabel = $from->isSameMonth($to) && $from->day === 1 && $to->day === $to->daysInMonth
            ? $from->translatedFormat('F Y') : $from->translatedFormat('d M Y').' – '.$to->translatedFormat('d M Y');
        $periodParams = $periodMode === 'custom'
            ? ['period' => 'custom', 'from' => $from->toDateString(), 'to' => $to->toDateString()]
            : ['period' => $periodMode, 'month' => $selectedMonth];
        $report = $reports->report($from, $to, true);
        $bookNotes = FinancialBookNote::with('user:id,name')->whereBetween('month', [$from->format('Y-m'), $to->format('Y-m')])->get()->keyBy('month');
        if ($request->filled('export')) {
            return $this->export($request->query('export'), $report, $from, $to, $bookNotes);
        }
        $typeFilter = $request->query('jenis') ?: 'semua';
        $searchQuery = trim($request->query('search') ?? '');
        $cashQuery = TransaksiKeuangan::whereBetween('tanggal', [$from->toDateString(), $to->toDateString()]);
        $transactionCounts = (clone $cashQuery)->selectRaw('jenis, COUNT(*) as total')->groupBy('jenis')->pluck('total', 'jenis');
        $expenseBreakdown = (clone $cashQuery)->pengeluaran()->selectRaw('kategori, SUM(nominal) as total')->groupBy('kategori')->orderByDesc('total')->get();
        $cashCategories = TransaksiKeuangan::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');
        $transaksis = (clone $cashQuery)->with('user')
            ->when($typeFilter !== 'semua', fn ($query) => $query->where('jenis', $typeFilter))
            ->when($searchQuery !== '', fn ($query) => $query->where(fn ($match) => $match
                ->where('kategori', 'like', '%'.$searchQuery.'%')->orWhere('keterangan', 'like', '%'.$searchQuery.'%')))
            ->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->paginate(10)->withQueryString();
        $page = (int) $request->query('statement_page', 1);
        $statementRows = new LengthAwarePaginator($report['entries']->forPage($page, 10)->values(), $report['entries']->count(), 10, $page, [
            'path' => $request->url(), 'query' => $request->except('statement_page'), 'pageName' => 'statement_page',
        ]);
        $dailyHistory = $report['days'];
        $sewaIncomeBulanIni = $report['rental'];
        $manualIncomeBulanIni = $report['manual'];
        $totalPemasukanBulanIni = $report['income'];
        $totalPengeluaranBulanIni = $report['expenses'];
        $saldoSisaBulanIni = $report['movement'];
        $lifetime = $reports->totalsBefore();
        $totalPendapatanLifetime = $lifetime['income'] / 100;
        $totalPengeluaranLifetime = $lifetime['expenses'] / 100;
        $saldoSisaLifetime = $lifetime['balance'] / 100;

        return view('pages.admin.keuangan.index', compact(
            'from', 'to', 'periodMode', 'periodLabel', 'periodParams', 'report', 'bookNotes', 'statementRows', 'loyaltyDiscounts',
            'typeFilter', 'searchQuery', 'transactionCounts', 'expenseBreakdown', 'cashCategories', 'dailyHistory',
            'totalPengeluaranLifetime', 'selectedMonth', 'sewaIncomeBulanIni', 'manualIncomeBulanIni',
            'totalPemasukanBulanIni', 'totalPengeluaranBulanIni', 'saldoSisaBulanIni', 'totalPendapatanLifetime',
            'saldoSisaLifetime', 'transaksis'
        ));
    }

    private function transactionData(Request $request, bool $defaultProfit = true): array
    {
        $data = $request->validate([
            'tanggal' => 'required|date_format:Y-m-d',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:100',
            'nominal' => 'required|numeric|decimal:0,2|min:0|max:9999999999999.99',
            'keterangan' => 'nullable|string|max:500',
            'affects_profit' => 'nullable|boolean',
        ]);
        $data['affects_profit'] = $request->boolean('affects_profit', $defaultProfit);

        return $data;
    }

    public function store(Request $request): RedirectResponse
    {
        TransaksiKeuangan::create([...$this->transactionData($request), 'user_id' => $request->user()->id]);

        return back()->with('success', 'Transaksi dicatat. Rekening koran dan rekap buku diperbarui.');
    }

    public function update(Request $request, TransaksiKeuangan $keuangan): RedirectResponse
    {
        $keuangan->update($this->transactionData($request, (bool) $keuangan->affects_profit));

        return back()->with('success', 'Transaksi diperbarui. Saldo dan rekap bulan terkait dihitung ulang.');
    }

    public function destroy(TransaksiKeuangan $keuangan): RedirectResponse
    {
        $keuangan->delete();

        return back()->with('success', 'Transaksi dihapus. Saldo dan rekap buku diperbarui.');
    }

    public function saveBookNote(Request $request, string $month): RedirectResponse
    {
        validator(['month' => $month], ['month' => 'required|date_format:Y-m'])->validate();
        $data = $request->validate(['note' => 'nullable|string|max:3000']);
        FinancialBookNote::updateOrCreate(['month' => $month], ['note' => $data['note'] ?? '', 'user_id' => $request->user()->id]);

        return back()->with('success', 'Catatan buku '.CarbonImmutable::parse($month.'-01')->translatedFormat('F Y').' disimpan.');
    }

    private function export(string $kind, array $report, CarbonImmutable $from, CarbonImmutable $to, $bookNotes): StreamedResponse
    {
        return app(FinanceWorkbookExporter::class)->download($kind, $report, $from, $to, $bookNotes);
    }
}
