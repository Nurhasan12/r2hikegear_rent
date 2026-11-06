<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    protected $guarded = ['id'];
    protected $attributes = ['audience' => 'members'];

    public function getAudienceLabelAttribute(): string
    {
        return match ($this->audience) {
            'general' => 'Umum — semua orang',
            'members' => 'Semua member',
            'personal' => 'Member tertentu',
            default => 'Penerima belum ditentukan',
        };
    }

    protected $casts = ['active' => 'boolean', 'starts_on' => 'date', 'ends_on' => 'date'];

    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function getAvailabilityStatusAttribute(): string
    {
        if (! $this->active) {
            return 'inactive';
        }
        if ($this->ends_on->lt(today())) {
            return 'expired';
        }
        $used = $this->getAttributes()['uses_count'] ?? $this->uses()->whereNull('released_at')->count();
        if ($used >= $this->quota) {
            return 'exhausted';
        }
        if ($this->starts_on->gt(today())) {
            return 'scheduled';
        }

        return 'active';
    }

    /** @return HasMany<VoucherUse, $this> */
    public function uses(): HasMany
    {
        return $this->hasMany(VoucherUse::class);
    }
}
