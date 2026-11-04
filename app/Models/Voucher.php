<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['active' => 'boolean', 'starts_on' => 'date', 'ends_on' => 'date'];

    /** @return HasMany<VoucherUse, $this> */
    public function uses(): HasMany
    {
        return $this->hasMany(VoucherUse::class);
    }
}
