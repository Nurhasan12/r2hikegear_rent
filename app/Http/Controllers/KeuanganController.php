<?php

namespace App\Http\Controllers;

use App\Models\TransaksiKeuangan;
use App\Models\Sewa;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KeuanganController extends Controller
{
    /**
     * Display financial management page with transaction logs and monthly summary.
     */
    public function index(Request $request)
    {
        $selectedMonth = $request->query('month', date('Y-m'));
        $carbonDate = Carbon::parse($selectedMonth . '-01');

        $year = $carbonDate->year;
        $month = $carbonDate->month;

        // Rental income for selected month
        $sewaIncomeBulanIni = Sewa::whereIn('status', ['active', 'completed'])
            ->whereYear('tgl_sewa', $year)
            ->whereMonth('tgl_sewa', $month)
            ->sum('total_harga');

        // Manual income for selected month
        $manualIncomeBulanIni = TransaksiKeuangan::pemasukan()
            ->bulanIni($year, $month)
            ->sum('nominal');

        // Total income for selected month
        $totalPemasukanBulanIni = $sewaIncomeBulanIni + $manualIncomeBulanIni;

        // Total expenses for selected month
        $totalPengeluaranBulanIni = TransaksiKeuangan::pengeluaran()
            ->bulanIni($year, $month)
            ->sum('nominal');

        // Net balance for selected month
        $saldoSisaBulanIni = $totalPemasukanBulanIni - $totalPengeluaranBulanIni;

        // Lifetime stats
        $totalSewaLifetime = Sewa::whereIn('status', ['active', 'completed'])->sum('total_harga');
        $totalManualIncomeLifetime = TransaksiKeuangan::pemasukan()->sum('nominal');
        $totalPengeluaranLifetime = TransaksiKeuangan::pengeluaran()->sum('nominal');

        $totalPendapatanLifetime = $totalSewaLifetime + $totalManualIncomeLifetime;
        $saldoSisaLifetime = $totalPendapatanLifetime - $totalPengeluaranLifetime;

        // Query transactions
        $transaksis = TransaksiKeuangan::with('user')
            ->bulanIni($year, $month)
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('pages.admin.keuangan.index', compact(
            'selectedMonth',
            'sewaIncomeBulanIni',
            'manualIncomeBulanIni',
            'totalPemasukanBulanIni',
            'totalPengeluaranBulanIni',
            'saldoSisaBulanIni',
            'totalPendapatanLifetime',
            'saldoSisaLifetime',
            'transaksis'
        ));
    }

    /**
     * Store a new income or expense transaction.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:100',
            'nominal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $validated['user_id'] = auth()->id();

        TransaksiKeuangan::create($validated);

        return redirect()->back()->with('success', 'Transaksi keuangan berhasil dicatat!');
    }

    /**
     * Delete a transaction log.
     */
    public function destroy(TransaksiKeuangan $keuangan)
    {
        $keuangan->delete();

        return redirect()->back()->with('success', 'Transaksi keuangan berhasil dihapus!');
    }
}
