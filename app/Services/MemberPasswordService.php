<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MemberPasswordService
{
    public function update(User $member, string $password, ?string $keepSession = null): void
    {
        BusinessTransaction::run(function () use ($member, $password, $keepSession) {
            $member->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            DB::table('sessions')->where('user_id', $member->id)
                ->when($keepSession, fn ($query) => $query->where('id', '!=', $keepSession))->delete();
            DB::table('password_reset_tokens')->where('email', $member->email)->delete();
        });
    }
}
