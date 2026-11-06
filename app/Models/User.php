<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password', 'phone', 'instagram'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    protected $attributes = ['role' => 'member', 'member_status' => 'active', 'point_units' => 0];

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    protected static function booted(): void
    {
        static::deleting(function (User $user) {
            $references = [
                'sewas' => ['member_id'], 'point_ledgers' => ['member_id', 'admin_id'],
                'point_redemptions' => ['member_id', 'admin_id'], 'point_rules' => ['admin_id'],
                'vouchers' => ['member_id'], 'voucher_uses' => ['member_id'],
                'stock_movements' => ['admin_id'], 'rental_refunds' => ['admin_id'], 'rental_payments' => ['admin_id'],
            ];
            foreach ($references as $table => $columns) {
                foreach ($columns as $column) {
                    if (DB::table($table)->where($column, $user->id)->exists()) {
                        throw ValidationException::withMessages(['password' => 'Akun memiliki riwayat bisnis yang harus disimpan. Hubungi admin untuk menonaktifkan akun.']);
                    }
                }
            }
        });
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** @return HasMany<Sewa, $this> */
    public function rentals(): HasMany
    {
        return $this->hasMany(Sewa::class, 'member_id');
    }

    /** @return HasMany<PointLedger, $this> */
    public function pointLedgers(): HasMany
    {
        return $this->hasMany(PointLedger::class, 'member_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }
}
