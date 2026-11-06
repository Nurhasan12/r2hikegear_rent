@extends('layouts.landing')
@section('content')
@include('pages.member.dashboard-style')
<style>
    .member-space .ms-password-toggle{background:transparent;color:#705532;border:1px solid #e9dfd2}
</style>
<main class="program member-space max-w-6xl mx-auto px-5 pt-32 pb-16">
    <div class="ms-breadcrumb"><a href="{{ route('member.dashboard', ['tab'=>'profile']) }}">Akun member</a><span class="material-symbols-outlined">chevron_right</span>Kelola kata sandi</div>
    <header class="ms-hero"><div class="ms-welcome"><span class="ms-avatar material-symbols-outlined">lock</span><div><p class="ms-eyebrow">KEAMANAN AKUN</p><h1>Kelola kata sandi</h1><p>Perbarui sandi untuk akun {{ auth()->user()->name }}.</p></div></div><a class="ms-ghost" href="{{ route('member.dashboard', ['tab'=>'profile']) }}">Kembali ke profil</a></header>
    @include('partials.program-feedback')
    <section class="program-card" style="max-width:580px;margin-inline:auto">
        <h2>Ganti kata sandi</h2><p class="muted mb-4">Masukkan sandi saat ini dan sandi baru minimal 8 karakter. Jika lupa sandi saat ini, hubungi admin.</p>
        <form method="POST" action="{{ route('member.password.update') }}" x-data="{ visible: false, saving: false }" @submit="saving = true">
            @csrf
            <label>Kata sandi saat ini<input :type="visible ? 'text' : 'password'" type="password" name="current_password" autocomplete="current-password" required></label>
            <label>Kata sandi baru<input :type="visible ? 'text' : 'password'" type="password" name="password" autocomplete="new-password" minlength="8" required></label>
            <label>Ulangi kata sandi baru<input :type="visible ? 'text' : 'password'" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required></label>
            <div class="row justify-between"><button type="button" class="ms-password-toggle" @click="visible = !visible" :aria-pressed="visible" x-text="visible ? 'Sembunyikan sandi' : 'Tampilkan sandi'"></button><button :disabled="saving" x-text="saving ? 'Menyimpan…' : 'Simpan kata sandi'">Simpan kata sandi</button></div>
        </form>
    </section>
</main>
@endsection
