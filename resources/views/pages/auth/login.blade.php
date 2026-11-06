@php
    $loginTab = old('login_tab', request('tab', 'admin')) === 'member' ? 'member' : 'admin';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · R2Hikegear</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @include('pages.auth.login-style')
</head>

<body class="login-page">
    <main class="login-shell" id="login-shell" data-active-tab="{{ $loginTab }}">
        <a href="{{ route('home') }}" class="login-back"><span
                class="material-symbols-outlined">arrow_back</span>Kembali ke beranda</a>
        <section class="login-card">
            <header class="login-header">
                <a href="{{ route('home') }}"><img src="{{ asset('logo.PNG') }}" alt="R2Hikegear" width="64"
                        height="64"></a>
                <p class="login-eyebrow">R2HIKEGEAR · TEMAN PETUALANGANMU</p>
                <h1>Selamat datang kembali.</h1>
                <p>Pilih akunmu untuk melanjutkan.</p>
            </header>

            <div class="login-tabs" role="tablist" aria-label="Jenis akun">
                @foreach (['member' => ['person', 'Member'], 'admin' => ['admin_panel_settings', 'Admin']] as $key => [$icon, $label])
                    <a href="{{ route('login', ['tab' => $key]) }}" role="tab" id="{{ $key }}-tab"
                        data-login-tab="{{ $key }}" aria-controls="{{ $key }}-panel"
                        aria-selected="{{ $loginTab === $key ? 'true' : 'false' }}"
                        tabindex="{{ $loginTab === $key ? '0' : '-1' }}"
                        class="{{ $loginTab === $key ? 'is-active' : '' }}">
                        <span class="material-symbols-outlined">{{ $icon }}</span>Login {{ $label }}
                    </a>
                @endforeach
            </div>

            <x-auth-session-status class="login-message" :status="session('status')" />
            @if ($errors->any())
                <div class="login-error" role="alert" data-login-error-tab="{{ $loginTab }}">
                    {{ $errors->first() }}</div>
            @endif

            @foreach (['member', 'admin'] as $account)
                <section id="{{ $account }}-panel" role="tabpanel" aria-labelledby="{{ $account }}-tab"
                    data-login-panel="{{ $account }}" @if ($loginTab !== $account) hidden @endif>
                    <p class="login-intro">
                        {{ $account === 'member' ? 'Lihat transaksi, kumpulkan poin, dan nikmati voucher member.' : 'Kelola penyewaan, peralatan, dan operasional toko.' }}
                    </p>
                    <form method="POST" action="{{ route($account === 'member' ? 'member.login' : 'login.store') }}"
                        class="login-form">
                        @csrf
                        <input type="hidden" name="login_tab" value="{{ $account }}">
                        @if ($account === 'member')
                            <label for="member-phone">Nomor WhatsApp
                                <input id="member-phone" type="tel" name="phone" value="{{ old('phone') }}"
                                    autocomplete="tel" placeholder="08xxxxxxxxxx" required>
                            </label>
                        @else
                            <label for="admin-email">Email admin
                                <input id="admin-email" type="email" name="email" value="{{ old('email') }}"
                                    autocomplete="username" placeholder="admin@email.com" required>
                            </label>
                        @endif
                        <div>
                            <label for="{{ $account }}-password">Kata sandi</label>
                            <div class="login-password">
                                <input id="{{ $account }}-password" name="password" type="password"
                                    autocomplete="current-password" placeholder="Masukkan kata sandi" required>
                                <button type="button" data-toggle-password="{{ $account }}-password"
                                    aria-label="Tampilkan kata sandi" aria-pressed="false">
                                    <span class="material-symbols-outlined">visibility</span>
                                </button>
                            </div>
                        </div>
                        <div class="login-options">
                            <label class="login-remember"><input type="checkbox" name="remember" value="1"
                                    @checked(old('remember'))>Ingat saya</label>
                            {{-- <a href="{{ route('password.request') }}">Lupa kata sandi?</a> --}}
                        </div>
                        <button type="submit" class="login-submit"
                            @if ($account === 'admin') data-test="login-button" @endif>Masuk
                            {{ $account === 'member' ? 'Member' : 'Admin' }}<span
                                class="material-symbols-outlined">arrow_forward</span></button>
                    </form>
                    @if ($account === 'member')
                        <p class="login-register">Belum punya akun? <a href="{{ route('member.register') }}">Daftar
                                member</a></p>
                    @endif
                </section>
            @endforeach
        </section>
        <p class="login-footnote">Peralatan siap. Petualangan dimulai.</p>
    </main>
    @livewireScripts
    <script>
        (() => {
            const root = document.getElementById('login-shell');
            if (!root || root.dataset.tabsReady) return;
            root.dataset.tabsReady = 'true';
            const tabs = Array.from(root.querySelectorAll('[data-login-tab]'));
            const panels = root.querySelectorAll('[data-login-panel]');
            const error = root.querySelector('[data-login-error-tab]');

            function selectTab(value, updateUrl = true) {
                if (!tabs.some(tab => tab.dataset.loginTab === value)) return;
                root.dataset.activeTab = value;
                tabs.forEach(tab => {
                    const active = tab.dataset.loginTab === value;
                    tab.classList.toggle('is-active', active);
                    tab.setAttribute('aria-selected', String(active));
                    tab.tabIndex = active ? 0 : -1;
                });
                panels.forEach(panel => {
                    panel.hidden = panel.dataset.loginPanel !== value;
                });
                if (error) error.hidden = error.dataset.loginErrorTab !== value;
                if (updateUrl) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', value);
                    window.history.replaceState(window.history.state, '', url);
                }
            }

            tabs.forEach((tab, index) => {
                tab.addEventListener('click', event => {
                    if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
                    event.preventDefault();
                    selectTab(tab.dataset.loginTab);
                });
                tab.addEventListener('keydown', event => {
                    let target;
                    if (event.key === 'ArrowRight') target = tabs[(index + 1) % tabs.length];
                    if (event.key === 'ArrowLeft') target = tabs[(index - 1 + tabs.length) % tabs
                        .length];
                    if (event.key === 'Home') target = tabs[0];
                    if (event.key === 'End') target = tabs[tabs.length - 1];
                    if (event.key === ' ') target = tab;
                    if (!target) return;
                    event.preventDefault();
                    selectTab(target.dataset.loginTab);
                    target.focus();
                });
            });

            root.querySelectorAll('[data-toggle-password]').forEach(button => {
                button.addEventListener('click', () => {
                    const input = document.getElementById(button.dataset.togglePassword);
                    const visible = input.type === 'password';
                    input.type = visible ? 'text' : 'password';
                    button.setAttribute('aria-pressed', String(visible));
                    button.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' :
                        'Tampilkan kata sandi');
                    button.querySelector('span').textContent = visible ? 'visibility_off' :
                    'visibility';
                });
            });
            selectTab(root.dataset.activeTab, false);
        })();
    </script>
</body>

</html>
