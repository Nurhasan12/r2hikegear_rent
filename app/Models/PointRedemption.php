<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PointRedemption extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['rule_snapshot' => 'array'];

    /** @return BelongsTo<User, $this> */
    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    /** @return BelongsTo<Sewa, $this> */
    public function sewa(): BelongsTo
    {
        return $this->belongsTo(Sewa::class);
    }
}
