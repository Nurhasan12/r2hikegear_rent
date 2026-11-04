<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SewaItem extends Model
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    protected $fillable = [
        'normal_price', 'discount_bps', 'damaged_qty', 'inspection_qty', 'return_notes',
        'sewa_id',
        'product_id',
        'qty',
        'harga_unit',
    ];

    /**
     * Get the rental booking that owns this item.
     */
    /** @return BelongsTo<Sewa, $this> */
    public function sewa(): BelongsTo
    {
        return $this->belongsTo(Sewa::class);
    }

    /**
     * Get the product details of this item.
     */
    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
