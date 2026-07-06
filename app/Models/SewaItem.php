<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SewaItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sewa_id',
        'product_id',
        'qty',
        'harga_unit',
    ];

    /**
     * Get the rental booking that owns this item.
     */
    public function sewa(): BelongsTo
    {
        return $this->belongsTo(Sewa::class);
    }

    /**
     * Get the product details of this item.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
