<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Log in') }}</title>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="antialiased bg-zinc-50 dark:bg-zinc-950">

    <div class="min-h-screen flex flex-col justify-center items-center p-6">
        <div
            class="w-full max-w-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm flex flex-col gap-6">

            <div class="flex flex-col items-center text-center gap-3">
                <img src="{{ asset('logo.PNG') }}" alt="Logo" class="h-12 w-auto object-contain" />

                <div class="space-y-0.5">
                    <h1 class="text-lg font-bold tracking-tight text-zinc-900 dark:text-white">
                        {{ __('Log in to your account') }}
                    </h1>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                        {{ __('Enter your email and password below to log in') }}
                    </p>
                </div>
            </div>

            <x-auth-session-status class="text-center text-xs text-red-500" :status="session('status')" />

            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
                @csrf

                <flux:input name="email" :label="__('Email address')" :value="old('email')" type="email" required
                    autofocus autocomplete="email" placeholder="email@example.com" class="text-xs" />

                <div class="flex flex-col gap-1.5 relative">
                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ __('Password') }}</label>
                    <div class="relative">
                        <input id="password-field" name="password" type="password" required
                            autocomplete="current-password" placeholder="••••••••"
                            class="w-full p-3 pl-3 pr-10 py-2 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-xl text-xs text-zinc-800 dark:text-zinc-100 focus:outline-none focus:border-zinc-400 dark:focus:border-zinc-500 transition-all" />

                        <button type="button" id="toggle-password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 flex items-center justify-center transition-colors">
                            <span class="material-symbols-outlined text-lg" id="eye-icon">visibility</span>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <flux:button variant="primary" type="submit"
                        class="w-full bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 rounded-xl py-2 text-xs font-semibold"
                        data-test="login-button">
                        {{ __('Log in') }}
                    </flux:button>
                </div>
            </form>
        </div>
    </div>

    @livewireScripts

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordField = document.getElementById('password-field');
            const toggleButton = document.getElementById('toggle-password');
            const eyeIcon = document.getElementById('eye-icon');

            toggleButton.addEventListener('click', function() {
                // Cek tipe input saat ini
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    eyeIcon.textContent = 'visibility_off'; // Ganti ikon jadi mata dicoret
                } else {
                    passwordField.type = 'password';
                    eyeIcon.textContent = 'visibility'; // Kembalikan ke ikon mata normal
                }
            });
        });
    </script>
</body>

</html>
