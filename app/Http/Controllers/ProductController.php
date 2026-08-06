<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SewaItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'katalog_id' => 'required|exists:katalogs,id',
            'stock' => 'required|integer|min:0',
            'stock_cuci' => 'nullable|integer|min:0',
            'stock_perbaikan' => 'nullable|integer|min:0',
            'harga_sewa' => 'required|integer|min:0',
            'status' => 'nullable|string|in:Tersedia,Cuci,Perbaikan,Habis',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|string',
        ]);

        $stock = intval($request->stock);
        $stockCuci = intval($request->stock_cuci ?? 0);
        $stockPerbaikan = intval($request->stock_perbaikan ?? 0);

        if (($stockCuci + $stockPerbaikan) > $stock) {
            return redirect()->back()->withErrors(['stock' => 'Jumlah stok cuci (' . $stockCuci . ') + perbaikan (' . $stockPerbaikan . ') tidak boleh melebihi total stok produk (' . $stock . ')!'])->withInput();
        }

        $data = $request->only(['nama', 'deskripsi', 'katalog_id', 'stock', 'harga_sewa']);
        $data['stock_cuci'] = $stockCuci;
        $data['stock_perbaikan'] = $stockPerbaikan;
        $data['status'] = $request->status ?: 'Tersedia';

        // Handle image upload or image URL
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = '/storage/' . $path;
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        } else {
            // Fallback default image or icon placeholder
            $data['image'] = 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?q=80&w=300';
        }

        Product::create($data);
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'katalog_id' => 'required|exists:katalogs,id',
            'stock' => 'required|integer|min:0',
            'stock_cuci' => 'nullable|integer|min:0',
            'stock_perbaikan' => 'nullable|integer|min:0',
            'harga_sewa' => 'required|integer|min:0',
            'status' => 'nullable|string|in:Tersedia,Cuci,Perbaikan,Habis',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|string',
        ]);

        $stock = intval($request->stock);
        $stockCuci = intval($request->stock_cuci ?? 0);
        $stockPerbaikan = intval($request->stock_perbaikan ?? 0);

        if (($stockCuci + $stockPerbaikan) > $stock) {
            return redirect()->back()->withErrors(['stock' => 'Jumlah stok cuci (' . $stockCuci . ') + perbaikan (' . $stockPerbaikan . ') tidak boleh melebihi total stok produk (' . $stock . ')!'])->withInput();
        }

        $data = $request->only(['nama', 'deskripsi', 'katalog_id', 'stock', 'harga_sewa']);
        $data['stock_cuci'] = $stockCuci;
        $data['stock_perbaikan'] = $stockPerbaikan;

        // Handle image update
        if ($request->hasFile('image')) {
            if ($product->image && str_starts_with($product->image, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $product->image));
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = '/storage/' . $path;
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        }

        $product->update($data);
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product)
    {
        if ($product->image && str_starts_with($product->image, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $product->image));
        }

        $product->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus!');
    }
}
