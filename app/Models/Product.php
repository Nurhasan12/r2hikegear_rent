<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'deskripsi',
        'katalog_id',
        'stock',
        'stock_tersedia',
        'harga_sewa',
        'status',
        'image',
    ];

    /**
     * Get the catalog category that owns the product.
     */
    public function katalog(): BelongsTo
    {
        return $this->belongsTo(Katalog::class);
    }

    /**
     * Get the rental items containing this product.
     */
    public function sewaItems(): HasMany
    {
        return $this->hasMany(SewaItem::class);
    }

    /**
     * Synchronize availability stock for today.
     */
    public static function syncStockTersediaForToday(): void
    {
        $today = date('Y-m-d');
        $products = self::all();
        foreach ($products as $product) {
            if ($product->status === 'Perbaikan') {
                $product->stock_tersedia = 0;
                $product->save();
                continue;
            }

            $rentedQty = SewaItem::where('product_id', $product->id)
                ->whereHas('sewa', function ($q) use ($today) {
                    $q->whereIn('status', ['pending', 'booking', 'active'])
                      ->where('tgl_sewa', '<=', $today)
                      ->where('tgl_kembali', '>=', $today);
                })
                ->sum('qty');

            $product->stock_tersedia = max(0, $product->stock - $rentedQty);

            // Auto-adjust status based on availability
            if ($product->stock_tersedia == 0 && $product->status === 'Tersedia') {
                $product->status = 'Habis';
            } elseif ($product->stock_tersedia > 0 && $product->status === 'Habis') {
                $product->status = 'Tersedia';
            }

            $product->save();
        }
    }
}
