<?php

namespace App\Http\Controllers;

use App\Http\Requests\RentalStageRequest;
use App\Models\Product;
use App\Models\Sewa;
use App\Services\RentalService;
use App\Services\VoucherService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    /**
     * Display pending rental requests in admin.
     */
    public function index(): View
    {
        $sewas = Sewa::with(['products', 'member', 'redemption'])
            ->where('status', 'pending')
            ->orderBy('id', 'desc')
            ->get();
        $allProducts = Product::orderBy('nama', 'asc')->get();
        $benefits = $sewas->mapWithKeys(function (Sewa $sewa) {
            $voucherDiscount = (int) $sewa->voucher_discount;
            $voucherIssue = null;
            if ($sewa->requested_voucher && $voucherDiscount === 0) {
                try {
                    $voucherDiscount = app(VoucherService::class)->quote(
                        $sewa->requested_voucher, (int) $sewa->rental_subtotal,
                        $sewa->member, '62'.$sewa->no_wa, $sewa->id
                    )['discount'];
                } catch (\Illuminate\Validation\ValidationException $exception) {
                    $voucherIssue = collect($exception->errors())->flatten()->first();
                }
            }
            $redemption = $sewa->redemption;
            $pendingPoints = $redemption?->status === 'pending';
            $pointDiscount = $pendingPoints ? (int) $redemption->discount : (int) $sewa->point_discount;

            return [$sewa->id => [
                'rental_subtotal' => (int) $sewa->rental_subtotal,
                'quoted_voucher_discount' => $voucherDiscount,
                'voucher_issue' => $voucherIssue,
                'redemption_status' => $redemption?->status,
                'redeem_points_label' => $redemption ? \App\Support\PointAmount::label((int) $redemption->units) : null,
                'quoted_point_discount' => $pointDiscount,
                'benefit_pending' => $pendingPoints || ($sewa->requested_voucher && ! $sewa->voucher_discount),
                'discount_exceeds_total' => $voucherDiscount + $pointDiscount > (int) $sewa->rental_subtotal,
                'estimated_final_total' => max(0, (int) $sewa->rental_subtotal - $voucherDiscount - $pointDiscount),
            ]];
        });

        return view('pages.admin.request.index', compact('sewas', 'allProducts', 'benefits'));
    }

    /**
     * Confirm a pending rental request to activate it.
     */
    public function confirm(RentalStageRequest $request, Sewa $sewa): RedirectResponse
    {
        app(RentalService::class)->confirm($sewa, $request->validated(), $request->user());
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Penyewaan dikonfirmasi; harga dan aturan poin tersimpan.');
    }

    public function reject(Sewa $sewa): RedirectResponse
    {
        app(RentalService::class)->cancel($sewa, request()->user());
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Permintaan dibatalkan.');
    }
}
