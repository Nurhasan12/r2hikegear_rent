<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MemberImpersonationController extends Controller
{
    public function start(Request $request, User $member): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);
        abort_unless($member->role === 'member', 404);
        abort_if($request->session()->has('member_impersonation'), 403);
        $admin = $request->user();
        $context = [
            'admin_id' => $admin->id, 'member_id' => $member->id,
            'credential_signature' => $this->signature($admin),
            'expires_at' => now()->addMinutes((int) config('session.lifetime', 120))->timestamp,
        ];
        // Clear this browser's authentication and remember cookie without affecting other devices.
        Auth::guard('web')->logoutCurrentDevice();
        Auth::guard('web')->login($member, false);
        $this->clearConfirmation($request);
        $request->session()->put('member_impersonation', $context);
        $request->session()->regenerate();
        Log::info('member_impersonation.started', ['admin_id' => $admin->id, 'member_id' => $member->id, 'ip' => $request->ip()]);

        return redirect()->route('member.dashboard');
    }

    public function stop(Request $request): RedirectResponse
    {
        $context = $request->session()->get('member_impersonation');
        abort_unless(is_array($context) && (int) ($context['member_id'] ?? 0) === (int) $request->user()?->id, 403);
        $admin = User::find($context['admin_id'] ?? null);
        if (! $admin?->isAdmin() || (int) ($context['expires_at'] ?? 0) < now()->timestamp
            || ! hash_equals($this->signature($admin), (string) ($context['credential_signature'] ?? ''))) {
            Auth::guard('web')->logoutCurrentDevice();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Silakan masuk kembali ke akun admin.']);
        }
        $memberId = $request->user()->id;
        Auth::guard('web')->logoutCurrentDevice();
        Auth::guard('web')->login($admin, false);
        $request->session()->forget('member_impersonation');
        $this->clearConfirmation($request);
        $request->session()->regenerate();
        Log::info('member_impersonation.stopped', ['admin_id' => $admin->id, 'member_id' => $memberId, 'ip' => $request->ip()]);

        return redirect()->route('admin.members.show', $memberId)->with('success', 'Kembali ke akun admin.');
    }

    private function signature(User $user): string
    {
        return hash_hmac('sha256', $user->getAuthPassword(), (string) config('app.key'));
    }

    private function clearConfirmation(Request $request): void
    {
        $request->session()->forget(['auth.password_confirmed_at', 'password_hash_web', 'login.id', 'login.remember', 'url.intended']);
    }
}
