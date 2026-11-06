@extends('layouts.landing')
@section('content')
    <main class="program max-w-lg mx-auto px-5 pt-32 pb-16">
        <div class="program-card">
            <p class="muted">R2HIKEGEAR • MEMBER</p>
            <h1>{{ $register ? 'Gabung untuk petualangan berikutnya' : 'Selamat datang kembali' }}</h1>
            <p class="muted mb-6">
                {{ $register ? 'Kumpulkan poin dari sewa yang selesai dan lunas.' : 'Masuk untuk melihat transaksi, poin, dan voucher milikmu.' }}
            </p>
            @include('partials.program-feedback')
            <form method="POST" action="{{ route($register ? 'member.register' : 'member.login') }}">
                @csrf
                @if ($register)
                    <label>Nama lengkap<input name="name" autocomplete="name" value="{{ old('name') }}" required
                            maxlength="255"></label>
                @endif
                <label>Nomor HP<input type="tel" name="phone" autocomplete="tel" value="{{ old('phone') }}"
                        placeholder="08xxxxxxxxxx atau +628xxxxxxxxxx" maxlength="30" required></label>
                @if ($register)
                    <label>Instagram<input type="text" name="instagram" value="{{ old('instagram') }}"
                            placeholder="@username" maxlength="255" autocapitalize="none" spellcheck="false"
                            required></label>
                    <label>Email<input type="email" name="email" autocomplete="email" value="{{ old('email') }}"
                            maxlength="255" required></label>
                @endif
                <label>Kata sandi<input type="password" name="password"
                        autocomplete="{{ $register ? 'new-password' : 'current-password' }}" required></label>
                @if (!$register)
                    <label><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                @endif
                <button type="submit" class="w-full">{{ $register ? 'Daftar member' : 'Masuk member' }}</button>
            </form>
            <p class="mt-5 text-sm">{{ $register ? 'Sudah punya akun?' : 'Belum punya akun?' }} <a
                    href="{{ route($register ? 'member.login' : 'member.register') }}">{{ $register ? 'Masuk' : 'Daftar sekarang' }}</a>
            </p>
            {{-- @if (!$register)<p class="mt-3 text-xs"><a href="{{ route('password.request') }}">Lupa kata sandi? Pulihkan lewat email</a></p>@endif --}}
        </div>
    </main>
@endsection
