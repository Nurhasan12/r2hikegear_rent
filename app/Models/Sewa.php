<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Sewa extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_sewa',
        'nama_penyewa',
        'alamat',
        'no_wa',
        'instagram',
        'jaminan',
        'tgl_sewa',
        'tgl_kembali',
        'durasi_sewa',
        'cabang',
        'total_harga',
        'status',
        'tgl_diambil',
        'nama_pengambil',
        'tgl_dikembalikan',
    ];

    protected $casts = [
        'tgl_sewa' => 'date',
        'tgl_kembali' => 'date',
        'tgl_diambil' => 'date',
        'tgl_dikembalikan' => 'date',
    ];

    /**
     * Get the items for the rental booking.
     */
    public function items(): HasMany
    {
        return $this->hasMany(SewaItem::class);
    }

    /**
     * Get the products rented in this booking.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'sewa_items')
                    ->withPivot('qty', 'harga_unit')
                    ->withTimestamps();
    }
}
