<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PointRule extends Model
{
    protected $guarded = ['id'];

    protected $attributes = ['registration_units' => 10000];

    protected $casts = ['effective_at' => 'datetime'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public static function current(): self
    {
        return self::where('effective_at', '<=', now())->orderByDesc('effective_at')->orderByDesc('id')->firstOrFail();
    }

    /** @return array{id:int, earn_rupiah:int, earn_units:int, redeem_min_units:int, redeem_step_units:int, redeem_value:int} */
    public function snapshot(): array
    {
        return ['id' => $this->id, 'earn_rupiah' => $this->earn_rupiah, 'earn_units' => $this->earn_units, 'redeem_min_units' => $this->redeem_min_units, 'redeem_step_units' => $this->redeem_step_units, 'redeem_value' => $this->redeem_value];
    }
}
