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
        'stock_cuci',
        'stock_perbaikan',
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
     * Calculate available stock for a product across a specific date range.
     */
    public static function calculateStockTersediaForRange(Product $product, string $startDate, string $endDate): int
    {
        $stockCuci = max(0, intval($product->stock_cuci ?? 0));
        $stockPerbaikan = max(0, intval($product->stock_perbaikan ?? 0));

        // Rented quantity overlapping date range (or still active overdue)
        $rentedQty = SewaItem::where('product_id', $product->id)
            ->whereHas('sewa', function ($q) use ($startDate, $endDate) {
                $q->whereIn('status', ['pending', 'booking', 'active'])
                  ->where('tgl_sewa', '<=', $endDate)
                  ->where(function ($subQ) use ($startDate) {
                      $subQ->where('tgl_kembali', '>=', $startDate)
                           ->orWhere(function ($overdueQ) use ($startDate) {
                               $overdueQ->where('status', 'active')
                                        ->where('tgl_kembali', '<', $startDate);
                           });
                  });
            })
            ->sum('qty');

        // Returned items currently in washing buffer for startDate
        $washingBufferQty = SewaItem::where('product_id', $product->id)
            ->whereHas('sewa', function ($q) use ($startDate) {
                $q->where('status', 'completed')
                  ->where('status_cuci', 'proses_cuci')
                  ->where('tgl_selesai_cuci', '>', $startDate);
            })
            ->sum('qty');

        return max(0, $product->stock - $rentedQty - $washingBufferQty - $stockCuci - $stockPerbaikan);
    }

    /**
     * Synchronize availability stock for today.
     */
    public static function syncStockTersediaForToday(): void
    {
        $today = date('Y-m-d');
        $products = self::all();
        foreach ($products as $product) {
            $product->stock_tersedia = self::calculateStockTersediaForRange($product, $today, $today);

            $stockCuci = max(0, intval($product->stock_cuci ?? 0));
            $stockPerbaikan = max(0, intval($product->stock_perbaikan ?? 0));

            $washingBufferQty = SewaItem::where('product_id', $product->id)
                ->whereHas('sewa', function ($q) use ($today) {
                    $q->where('status', 'completed')
                      ->where('status_cuci', 'proses_cuci')
                      ->where('tgl_selesai_cuci', '>', $today);
                })
                ->sum('qty');

            $totalCuci = $stockCuci + $washingBufferQty;

            // Auto-adjust main status flag for display
            if ($stockPerbaikan >= $product->stock && $product->stock > 0) {
                $product->status = 'Perbaikan';
            } elseif ($totalCuci >= $product->stock && $product->stock > 0) {
                $product->status = 'Cuci';
            } elseif ($product->stock_tersedia == 0) {
                $product->status = 'Habis';
            } else {
                $product->status = 'Tersedia';
            }

            $product->save();
        }
    }
}
