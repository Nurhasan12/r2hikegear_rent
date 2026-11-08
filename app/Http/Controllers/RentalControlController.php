<?php

namespace App\Http\Controllers;

use App\Models\Sewa;
use App\Models\StockMovement;
use App\Services\InventoryService;
use App\Services\RentalReportService;
use App\Services\RentalService;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RentalControlController extends Controller
{
    public function show(Sewa $sewa): View
    {
        $sewa->load(['items.product', 'member', 'redemption', 'payments.admin']);
        $movements = StockMovement::where('sewa_id', $sewa->id)->orderBy('occurred_at')->get();
        $days = [];
        for ($day = CarbonImmutable::parse($sewa->tgl_sewa); $day->lte($sewa->tgl_kembali) && count($days) < 367; $day = $day->addDay()) {
            $days[] = ['date' => $day->toDateString(), 'units' => $sewa->items->sum('qty')];
        }

        return view('pages.admin.rental-detail', compact('sewa', 'movements', 'days'));
    }

    public function pay(Request $request, Sewa $sewa, RentalService $rentals): RedirectResponse
    {
        $data = $request->validate([
            'amount' => 'required|integer|min:0|max:2000000000',
            'method' => 'required|in:cash,qris,transfer',
            'notes' => 'nullable|string|max:1000',
            'payment_key' => 'required|uuid',
        ]);
        $rentals->recordPayment($sewa, $request->user(), (int) $data['amount'], $data['method'], $data['payment_key'], $data['notes'] ?? null);

        return back()->with('success', $sewa->paid_at
            ? 'Pembayaran lunas. Poin diberikan jika sewa juga sudah selesai.'
            : 'Pembayaran DP/bertahap tercatat. Sisa tagihan telah diperbarui.');
    }

    public function refund(Request $request, Sewa $sewa, RentalService $rentals): RedirectResponse
    {
        $data = $request->validate(['total_refund' => 'required|integer|min:0|max:2000000000', 'reason' => 'required|string|max:1000']);
        $rentals->refund($sewa, (int) $data['total_refund'], $data['reason'], $request->user());

        return back()->with('success', 'Refund dan koreksi poin tercatat.');
    }

    public function trend(Request $request, RentalReportService $reports): JsonResponse
    {
        $request->validate(['basis' => 'nullable|in:operational,recognized']);
        [$from, $to] = $reports->period($request);

        return response()->json($reports->trend($from, $to, $request->input('basis') ?: 'recognized'));
    }

    public function stock(Request $request, InventoryService $inventory): View
    {
        $request->validate(['date' => 'nullable|date_format:Y-m-d']);
        $date = $request->input('date') ?: now()->toDateString();
        $reservations = Sewa::with('items.product')->whereIn('status', ['pending', 'booking', 'active'])
            ->where('tgl_sewa', '<=', $date)->where('tgl_kembali', '>=', $date)->get();
        $conflictCandidates = Sewa::with('items.product')->whereIn('status', ['pending', 'booking'])
            ->where('tgl_kembali', '>=', now()->toDateString())->get();
        $conflictDetails = $inventory->conflictDetails($conflictCandidates);
        $conflicts = $conflictCandidates->filter(fn ($rental) => $conflictDetails->has($rental->id));
        $outstanding = Sewa::with('items.product')->where(fn ($q) => $q->where('status', 'active')
            ->orWhere(fn ($q) => $q->where('status', 'cancelled')->whereNotNull('tgl_diambil')->whereNull('tgl_dikembalikan')))->get();

        return view('pages.admin.reports.stock', compact('date', 'reservations', 'conflicts', 'outstanding', 'conflictDetails'));
    }
}
