<!-- Top Navigation Bar -->
<nav class="fixed top-0 left-0 right-0 z-50 glass-nav h-20 transition-all duration-500" id="main-nav" @if(!request()->routeIs('home')) style="background:#29231d" @endif
    x-data="{ mobileMenuOpen: false }">
    <div
        class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto h-full">
        <!-- UKURAN LOGO DIUBAH KE h-12 -->
        <a href="{{ route('home') }}#beranda"
            class="block flex-shrink-0 transition-transform hover:scale-[1.02] active:scale-95">
            <img src="{{ asset('logo.PNG') }}" alt="R2HikeGear Logo"
                class="h-12 w-auto object-contain brightness-0 invert" />
        </a>
        <div class="hidden md:flex gap-10 items-center">
            <a class="font-button text-[12px] uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors"
                href="{{ route('home') }}#beranda">Beranda</a>
            <a class="font-button text-[12px] uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors"
                href="{{ route('home') }}#katalog">Katalog</a>
            <a class="font-button text-[12px] uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors"
                href="{{ route('home') }}#lokasi">Lokasi</a>
            <a class="font-button text-[12px] uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors"
                href="{{ route('home') }}#kontak">Kontak</a>
        </div>
        <div class="flex items-center gap-4 md:gap-6">
            <a href="{{ auth()->check() && auth()->user()->role === 'member' ? route('member.dashboard') : route('member.login') }}" class="text-white text-xs font-semibold">{{ auth()->check() && auth()->user()->role === 'member' ? 'Akun Member' : 'Login Member' }}</a>
            <a href="{{ route('login') }}"
                class="hidden md:block border border-white/20 text-white hover:bg-white hover:text-primary px-5 py-2.5 rounded-full font-button text-xs transition-all tracking-wider">
                Login Admin
            </a>

            <a href="{{ route('katalog.lengkap') }}" wire:navigate
                class="bg-accent-tan text-primary px-8 py-3 rounded-full font-button text-button hover:bg-white transition-all shadow-xl">
                Sewa Sekarang
            </a>

            <button class="md:hidden text-white focus:outline-none flex items-center justify-center"
                @click="mobileMenuOpen = !mobileMenuOpen" aria-label="Toggle Menu">
                <span class="material-symbols-outlined text-3xl" x-text="mobileMenuOpen ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="md:hidden absolute top-20 left-0 right-0 bg-[#1f1b17]/95 border-b border-white/10 backdrop-blur-lg flex flex-col py-6 px-margin-mobile gap-6 shadow-2xl z-40"
        style="display: none;">

        <a class="font-button text-sm uppercase tracking-[0.2em] text-white/80 hover:text-accent-tan transition-colors py-2 border-b border-white/5"
            href="{{ route('home') }}#beranda" @click="mobileMenuOpen = false">Beranda</a>
        <a class="font-button text-sm uppercase tracking-[0.2em] text-white/80 hover:text-accent-tan transition-colors py-2 border-b border-white/5"
            href="{{ route('home') }}#katalog" @click="mobileMenuOpen = false">Katalog</a>
        <a class="font-button text-sm uppercase tracking-[0.2em] text-white/80 hover:text-accent-tan transition-colors py-2 border-b border-white/5"
            href="{{ route('home') }}#lokasi" @click="mobileMenuOpen = false">Lokasi</a>
        <a class="font-button text-sm uppercase tracking-[0.2em] text-white/80 hover:text-accent-tan transition-colors py-2"
            href="{{ route('home') }}#kontak" @click="mobileMenuOpen = false">Kontak</a>

        <!-- Bagian Tombol Aksi -->
        <div class="flex flex-col gap-3 mt-2">
            <a href="{{ route('katalog.lengkap') }}" wire:navigate @click="mobileMenuOpen = false"
                class="bg-accent-tan text-primary text-center py-4 rounded-full font-button text-button hover:bg-white transition-all shadow-xl">
                Sewa Sekarang
            </a>

            <!-- Tombol Login Khusus Admin -->
            <a href="{{ route('login') }}" @click="mobileMenuOpen = false"
                class="border border-white/20 text-white text-center py-4 rounded-full font-button text-button hover:bg-white hover:text-primary transition-all">
                Login Admin
            </a>
        </div>
    </div>
</nav>
