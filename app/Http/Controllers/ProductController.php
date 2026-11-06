<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sewa;
use App\Services\BusinessTransaction;
use App\Services\InventoryService;
use App\Support\PointAmount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'katalog_id' => 'required|exists:katalogs,id',
            'stock' => 'required|integer|min:0|max:1000000',
            'stock_inspection' => 'nullable|integer|min:0',
            'discount_percent' => 'nullable|numeric|between:0,100|decimal:0,2',
            'discount_active' => 'nullable|boolean',
            'discount_starts_on' => 'nullable|required_with:discount_ends_on|date_format:Y-m-d',
            'discount_ends_on' => 'nullable|required_with:discount_starts_on|date_format:Y-m-d|after_or_equal:discount_starts_on',
            'stock_cuci' => 'nullable|integer|min:0',
            'stock_perbaikan' => 'nullable|integer|min:0',
            'harga_sewa' => 'required|integer|min:0|max:2000000000',
            'status' => 'nullable|string|in:Tersedia,Cuci,Perbaikan,Habis',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|string',
        ]);

        return BusinessTransaction::run(function () use ($request) {

            $stock = intval($request->stock);
            $stockCuci = intval($request->stock_cuci ?? 0);
            $stockPerbaikan = intval($request->stock_perbaikan ?? 0);
            $stockInspection = intval($request->stock_inspection ?? 0);

            if (($stockCuci + $stockPerbaikan + $stockInspection) > $stock) {
                return redirect()->back()->withErrors(['stock' => 'Jumlah stok cuci, perbaikan, dan pemeriksaan tidak boleh melebihi total stok produk.'])->withInput();
            }

            $data = $request->only(['nama', 'deskripsi', 'katalog_id', 'stock', 'harga_sewa']);
            $data['stock_inspection'] = $stockInspection;
            $data['discount_bps'] = intdiv(PointAmount::units((string) ($request->discount_percent ?? '0')), 100);
            $data['discount_active'] = $request->boolean('discount_active');
            $data['discount_starts_on'] = $request->input('discount_starts_on');
            $data['discount_ends_on'] = $request->input('discount_ends_on');
            $data['stock_cuci'] = $stockCuci;
            $data['stock_perbaikan'] = $stockPerbaikan;
            $data['status'] = $request->status ?: 'Tersedia';

            // Handle image upload or image URL
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'public');
                $data['image'] = '/storage/'.$path;
            } elseif ($request->filled('image_url')) {
                $data['image'] = $request->image_url;
            } else {
                // Fallback default image or icon placeholder
                $data['image'] = 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?q=80&w=300';
            }

            Product::create($data);
            Product::syncStockTersediaForToday();

            return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
        });
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'katalog_id' => 'required|exists:katalogs,id',
            'stock' => 'required|integer|min:0|max:1000000',
            'stock_inspection' => 'nullable|integer|min:0',
            'discount_percent' => 'nullable|numeric|between:0,100|decimal:0,2',
            'discount_active' => 'nullable|boolean',
            'discount_starts_on' => 'nullable|required_with:discount_ends_on|date_format:Y-m-d',
            'discount_ends_on' => 'nullable|required_with:discount_starts_on|date_format:Y-m-d|after_or_equal:discount_starts_on',
            'stock_cuci' => 'nullable|integer|min:0',
            'stock_perbaikan' => 'nullable|integer|min:0',
            'harga_sewa' => 'required|integer|min:0|max:2000000000',
            'status' => 'nullable|string|in:Tersedia,Cuci,Perbaikan,Habis',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|string',
        ]);

        return BusinessTransaction::run(function () use ($request, $product) {
            $product->refresh();
            $stock = intval($request->stock);
            $stockCuci = intval($request->stock_cuci ?? 0);
            $stockPerbaikan = intval($request->stock_perbaikan ?? 0);
            $stockInspection = intval($request->stock_inspection ?? 0);

            if (($stockCuci + $stockPerbaikan + $stockInspection) > $stock) {
                return redirect()->back()->withErrors(['stock' => 'Jumlah stok cuci, perbaikan, dan pemeriksaan tidak boleh melebihi total stok produk.'])->withInput();
            }

            $data = $request->only(['nama', 'deskripsi', 'katalog_id', 'stock', 'harga_sewa']);
            $data['stock_inspection'] = $stockInspection;
            $data['discount_bps'] = intdiv(PointAmount::units((string) ($request->discount_percent ?? '0')), 100);
            $data['discount_active'] = $request->boolean('discount_active');
            $data['discount_starts_on'] = $request->input('discount_starts_on');
            $data['discount_ends_on'] = $request->input('discount_ends_on');
            $data['stock_cuci'] = $stockCuci;
            $data['stock_perbaikan'] = $stockPerbaikan;

            $lastDate = Sewa::whereIn('status', ['pending', 'booking', 'active'])->max('tgl_kembali') ?? date('Y-m-d');
            $lastDate = max(date('Y-m-d'), $lastDate);
            $available = app(InventoryService::class)->available($product, date('Y-m-d'), $lastDate);
            $allocated = $product->stock - $product->stock_cuci - $product->stock_perbaikan - $product->stock_inspection - $available;
            if ($stock < max(0, $allocated) + $stockCuci + $stockPerbaikan + $stockInspection) {
                throw ValidationException::withMessages(['stock' => 'Stok baru tidak mencukupi reservasi dan barang yang belum siap disewa.']);
            }

            // Handle image update
            if ($request->hasFile('image')) {
                if ($product->image && str_starts_with($product->image, '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $product->image));
                }
                $path = $request->file('image')->store('products', 'public');
                $data['image'] = '/storage/'.$path;
            } elseif ($request->filled('image_url')) {
                $data['image'] = $request->image_url;
            }

            $product->update($data);
            Product::syncStockTersediaForToday();

            return redirect()->back()->with('success', 'Produk berhasil diperbarui!');
        });
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product): RedirectResponse
    {
        return BusinessTransaction::run(function () use ($product) {
            if ($product->sewaItems()->exists()) {
                throw ValidationException::withMessages(['product' => 'Produk memiliki riwayat sewa dan tidak boleh dihapus.']);
            }
            if ($product->image && str_starts_with($product->image, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $product->image));
            }

            $product->delete();

            return redirect()->back()->with('success', 'Produk berhasil dihapus!');
        });
    }
}
