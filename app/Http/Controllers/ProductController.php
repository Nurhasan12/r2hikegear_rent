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
            'harga_sewa' => 'required|integer|min:0',
            'status' => 'required|string|in:Tersedia,Perbaikan,Habis',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|string',
        ]);

        $data = $request->only(['nama', 'deskripsi', 'katalog_id', 'stock', 'harga_sewa', 'status']);
        $data['stock_tersedia'] = $request->stock;

        // Auto-set status to Habis if stock is 0
        if ($request->stock == 0) {
            $data['status'] = 'Habis';
            $data['stock_tersedia'] = 0;
        }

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
            'harga_sewa' => 'required|integer|min:0',
            'status' => 'required|string|in:Tersedia,Perbaikan,Habis',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|string',
        ]);

        $data = $request->only(['nama', 'deskripsi', 'katalog_id', 'stock', 'harga_sewa', 'status']);

        // Calculate rented quantity
        $rentedQty = SewaItem::where('product_id', $product->id)
            ->whereHas('sewa', function ($q) {
                $q->whereIn('status', ['pending', 'active']);
            })
            ->sum('qty');

        $data['stock_tersedia'] = max(0, $request->stock - $rentedQty);

        // Auto-set status to Habis if stock_tersedia is 0 and status is Tersedia
        if ($data['stock_tersedia'] == 0 && $request->status === 'Tersedia') {
            $data['status'] = 'Habis';
        }

        // Handle image update
        if ($request->hasFile('image')) {
            // Option: delete old image if it's local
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
        // Delete image if local
        if ($product->image && str_starts_with($product->image, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $product->image));
        }

        $product->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus!');
    }
}
