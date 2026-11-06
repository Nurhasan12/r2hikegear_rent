<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    protected $fillable = ['sewa_id', 'name', 'title', 'description', 'rating', 'items', 'rented_on', 'returned_on', 'is_published'];

    protected $casts = ['rating' => 'integer', 'items' => 'array', 'rented_on' => 'date', 'returned_on' => 'date', 'is_published' => 'boolean'];

    public function sewa(): BelongsTo
    {
        return $this->belongsTo(Sewa::class);
    }
}
