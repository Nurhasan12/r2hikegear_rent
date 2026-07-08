{{-- <x-layouts::auth :title="__('Forgot password')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Forgot password')" :description="__('Enter your email to receive a password reset link')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                type="email"
                required
                autofocus
                placeholder="email@example.com"
            />

            <flux:button variant="primary" type="submit" class="w-full" data-test="email-password-reset-link-button">
                {{ __('Email password reset link') }}
            </flux:button>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400">
            <span>{{ __('Or, return to') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('log in') }}</flux:link>
        </div>
    </div>
</x-layouts::auth> --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Forbidden</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-white dark:bg-zinc-950 flex min-h-screen items-center justify-center p-6 select-none">

    <div class="flex items-center gap-6 divide-x divide-zinc-200 dark:divide-zinc-800">

        <h1 class="text-xl font-bold tracking-tight text-zinc-900 dark:text-white pl-2">
            403
        </h1>

        <div class="pl-6 flex flex-col items-start gap-3">
            <div class="space-y-0.5">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">
                    Akses Ditolak
                </h2>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">
                    Anda tidak memiliki izin untuk melihat halaman ini.
                </p>
            </div>

            <a href="{{ url('/') }}"
                class="text-xs font-medium text-zinc-900 hover:text-zinc-600 dark:text-zinc-100 dark:hover:text-zinc-400 transition-colors underline underline-offset-4 decoration-zinc-300 dark:decoration-zinc-700">
                Kembali ke Beranda &rarr;
            </a>
        </div>

    </div>

</body>

</html>
