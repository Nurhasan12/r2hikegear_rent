<?php

namespace App\Models;

use App\Services\InventoryService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $washing_buffer_qty
 * @property int $manual_cuci_qty
 * @property int $total_cuci_qty
 */
class Product extends Model
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    protected $fillable = [
        'discount_bps', 'discount_active', 'discount_starts_on', 'discount_ends_on', 'stock_inspection',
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

    protected function casts(): array
    {
        return [
            'discount_active' => 'boolean',
            'discount_starts_on' => 'date:Y-m-d',
            'discount_ends_on' => 'date:Y-m-d',
        ];
    }

    /**
     * Get the catalog category that owns the product.
     */
    /** @return BelongsTo<Katalog, $this> */
    public function katalog(): BelongsTo
    {
        return $this->belongsTo(Katalog::class);
    }

    /**
     * Get the rental items containing this product.
     */
    /** @return HasMany<SewaItem, $this> */
    public function sewaItems(): HasMany
    {
        return $this->hasMany(SewaItem::class);
    }

    /**
     * Calculate available stock for a product across a specific date range.
     */
    public static function calculateStockTersediaForRange(Product $product, string $startDate, string $endDate): int
    {
        return app(InventoryService::class)->available($product, $startDate, $endDate);
    }

    public function getRentalPriceAttribute(): int
    {
        return $this->effective_discount_bps > 0 ? $this->discounted_price : (int) $this->harga_sewa;
    }

    public function getDiscountedPriceAttribute(): int
    {
        $bps = (int) $this->discount_bps;

        return intdiv((int) $this->harga_sewa * (10000 - $bps) + 5000, 10000);
    }

    public function getEffectiveDiscountBpsAttribute(): int
    {
        return $this->discount_status === 'active' ? (int) $this->discount_bps : 0;
    }

    public function getDiscountStatusAttribute(): string
    {
        if (! $this->discount_active || (int) $this->discount_bps <= 0) {
            return 'inactive';
        }

        $today = today('Asia/Jakarta')->toDateString();
        if ($this->discount_starts_on && $this->discount_starts_on->toDateString() > $today) {
            return 'scheduled';
        }
        if ($this->discount_ends_on && $this->discount_ends_on->toDateString() < $today) {
            return 'expired';
        }

        return 'active';
    }

    public function getDiscountPercentAttribute(): string
    {
        return rtrim(rtrim(number_format((int) $this->discount_bps / 100, 2, '.', ''), '0'), '.');
    }

    /**
     * Synchronize availability stock for today.
     */
    public static function syncStockTersediaForToday(): Collection
    {
        $today = today()->toDateString();
        $products = self::all();
        $availability = app(InventoryService::class)->availableMany($products, $today, $today);
        $washingBuffers = $products->isEmpty() ? collect() : SewaItem::whereIn('product_id', $products->modelKeys())
            ->whereHas('sewa', function ($q) use ($today) {
                $q->whereIn('status', ['completed', 'cancelled'])->whereNotNull('tgl_dikembalikan')
                    ->where('status_cuci', 'proses_cuci')
                    ->where('tgl_selesai_cuci', '>', $today);
            })
            ->get()->groupBy('product_id')
            ->map(fn ($items) => $items->sum(fn ($item) => max(0, $item->qty - $item->damaged_qty - $item->inspection_qty)));

        foreach ($products as $product) {
            $product->stock_tersedia = $availability->get($product->id, 0);

            $stockCuci = max(0, intval($product->stock_cuci ?? 0));
            $stockPerbaikan = max(0, intval($product->stock_perbaikan ?? 0));

            $washingBufferQty = $washingBuffers->get($product->id, 0);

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

            if ($product->isDirty(['stock_tersedia', 'status'])) {
                $product->save();
            }
        }

        return $products;
    }
}
