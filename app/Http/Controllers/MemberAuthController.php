<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\BusinessTransaction;
use App\Services\LoyaltyService;
use App\Support\PhoneNumber;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class MemberAuthController extends Controller
{
    public function loginForm(): RedirectResponse
    {
        return redirect()->route('login', ['tab' => 'member']);
    }

    public function registerForm(): View
    {
        return view('pages.member.auth', ['register' => true]);
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate(['phone' => 'required|string', 'password' => 'required|string']);
        $phone = PhoneNumber::normalize($request->string('phone')->toString());
        $user = User::where('phone', $phone)->where('role', 'member')->first();
        if ($user && Hash::check($request->input('password'), $user->password) && $user->two_factor_secret && $user->two_factor_confirmed_at) {
            $request->session()->regenerate();
            $request->session()->put(['login.id' => $user->id, 'login.remember' => $request->boolean('remember')]);

            return redirect()->route('two-factor.login');
        }
        if (! Auth::attempt(['phone' => $phone, 'password' => $request->input('password'), 'role' => 'member'], $request->boolean('remember'))) {
            throw ValidationException::withMessages(['phone' => 'Nomor HP atau kata sandi tidak sesuai.']);
        }
        $request->session()->regenerate();

        return redirect()->route('member.dashboard');
    }

    public function register(Request $request): RedirectResponse
    {
        if (is_string($request->input('instagram'))) {
            $request->merge(['instagram' => ltrim(trim($request->input('instagram')), '@')]);
        }
        $request->validate([
            'name' => 'required|string|max:255', 'phone' => 'required|string|max:30',
            'instagram' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', Password::defaults()],
        ]);
        $phone = PhoneNumber::normalize($request->string('phone')->toString());
        $request->merge(['phone' => $phone, 'email' => strtolower($request->input('email'))]);
        $request->validate(['phone' => 'unique:users,phone', 'email' => 'unique:users,email']);
        $user = BusinessTransaction::run(function () use ($request) {
            $request->validate(['phone' => 'unique:users,phone', 'email' => 'unique:users,email']);

            $member = User::create($request->only('name', 'phone', 'instagram', 'email', 'password'));
            app(LoyaltyService::class)->welcome($member);

            return $member;
        });
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('member.dashboard');
    }
}
