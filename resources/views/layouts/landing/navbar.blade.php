@php
    $isMember = auth()->user()?->role === 'member';
    $rentalCartKey = 'r2-rental-cart:'.(auth()->id() ?? 'guest');
@endphp
<!-- Top Navigation Bar -->
<nav class="fixed top-0 left-0 right-0 z-50 glass-nav h-20 transition-all duration-500" id="main-nav" @if(!request()->routeIs('home')) style="background:#29231d" @endif
    x-data="{ mobileMenuOpen: false, cartCount: 0, init() { try { const items = JSON.parse(sessionStorage.getItem(@js($rentalCartKey)) || '[]'); this.cartCount = Array.isArray(items) ? items.length : 0; } catch {} } }"
    @rental-cart-updated.window="cartCount = $event.detail.count">
    <div
        class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto h-full">
        <!-- UKURAN LOGO DIUBAH KE h-12 -->
        <a href="{{ route('home') }}#beranda"
            class="block flex-shrink-0 transition-transform hover:scale-[1.02] active:scale-95">
            <img src="{{ asset('logo.PNG') }}" alt="R2HikeGear Logo"
                class="h-12 w-auto object-contain brightness-0 invert" />
        </a>
        <div class="hidden lg:flex gap-6 items-center">
            <a class="font-button text-[12px] uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors"
                href="{{ route('home') }}#beranda">Beranda</a>
            <a class="font-button text-[12px] uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors"
                href="{{ route('home') }}#katalog">Katalog</a>
            <a class="font-button text-[12px] uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors"
                href="{{ route('home') }}#lokasi">Lokasi</a>
            <a class="font-button text-[12px] uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors"
                href="{{ route('home') }}#kontak">Kontak</a>
            <a class="font-button text-[12px] uppercase tracking-[0.1em] text-white/70 hover:text-white transition-colors"
                href="{{ route('rental.track') }}">Lacak Pesanan</a>
        </div>
        <div class="flex items-center gap-4 md:gap-6">
            @if($isMember)
                <a href="{{ route('katalog.lengkap') }}#selected-product-float"
                    @if(request()->routeIs('katalog.lengkap')) @click.prevent="window.dispatchEvent(new CustomEvent('open-rental-cart'))" @endif
                    class="inline-flex items-center gap-1.5 text-white text-[11px] md:text-xs font-semibold" :aria-label="'Keranjang, ' + cartCount + ' produk'">
                    <span class="material-symbols-outlined text-xl">shopping_cart</span>
                    <span class="hidden sm:inline">Keranjang</span>
                    <span class="rounded-full bg-accent-tan text-primary min-w-5 px-1.5 py-0.5 text-center text-[10px]" x-text="cartCount">0</span>
                </a>
                <a href="{{ route('member.dashboard') }}" class="inline-flex items-center gap-1.5 border border-white/20 rounded-full text-white px-3 md:px-5 py-2 text-[11px] md:text-xs font-semibold hover:bg-white hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-lg">dashboard</span>Dashboard
                </a>
            @else
            <a href="{{ route('login', ['tab' => 'member']) }}"
                class="border border-white/20 text-white hover:bg-white hover:text-primary px-3 md:px-5 py-2 md:py-2.5 rounded-full font-button text-xs transition-all tracking-wider">
                Login
            </a>

            <a href="{{ route('katalog.lengkap') }}" wire:navigate
                class="bg-accent-tan text-primary px-8 py-3 rounded-full font-button text-button hover:bg-white transition-all shadow-xl">
                Sewa Sekarang
            </a>
            @endif

            <button class="lg:hidden text-white focus:outline-none flex items-center justify-center"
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
        class="lg:hidden absolute top-20 left-0 right-0 bg-[#1f1b17]/95 border-b border-white/10 backdrop-blur-lg flex flex-col py-6 px-margin-mobile gap-6 shadow-2xl z-40"
        style="display:none;max-height:calc(100dvh - 5rem);overflow-y:auto;">

        <a class="font-button text-sm uppercase tracking-[0.2em] text-white/80 hover:text-accent-tan transition-colors py-2 border-b border-white/5"
            href="{{ route('home') }}#beranda" @click="mobileMenuOpen = false">Beranda</a>
        <a class="font-button text-sm uppercase tracking-[0.2em] text-white/80 hover:text-accent-tan transition-colors py-2 border-b border-white/5"
            href="{{ route('home') }}#katalog" @click="mobileMenuOpen = false">Katalog</a>
        <a class="font-button text-sm uppercase tracking-[0.2em] text-white/80 hover:text-accent-tan transition-colors py-2 border-b border-white/5"
            href="{{ route('home') }}#lokasi" @click="mobileMenuOpen = false">Lokasi</a>
        <a class="font-button text-sm uppercase tracking-[0.2em] text-white/80 hover:text-accent-tan transition-colors py-2"
            href="{{ route('home') }}#kontak" @click="mobileMenuOpen = false">Kontak</a>
        <a class="font-button text-sm uppercase tracking-[0.2em] text-white/80 hover:text-accent-tan transition-colors py-2"
            href="{{ route('rental.track') }}" @click="mobileMenuOpen = false">Lacak Pesanan</a>

        <!-- Bagian Tombol Aksi -->
        <div class="flex flex-col gap-3 mt-2">
            @if($isMember)
                <a href="{{ route('katalog.lengkap') }}#selected-product-float"
                    @if(request()->routeIs('katalog.lengkap')) @click.prevent="mobileMenuOpen = false; window.dispatchEvent(new CustomEvent('open-rental-cart'))" @else @click="mobileMenuOpen = false" @endif
                    class="inline-flex items-center justify-center gap-2 bg-accent-tan text-primary py-3 rounded-full font-button text-sm">
                    <span class="material-symbols-outlined">shopping_cart</span>Keranjang (<span x-text="cartCount">0</span>)
                </a>
                <a href="{{ route('member.dashboard') }}" class="border border-white/20 text-white text-center py-3 rounded-full font-button text-sm" @click="mobileMenuOpen = false">Dashboard Member</a>
            @else
            <a href="{{ route('katalog.lengkap') }}" wire:navigate @click="mobileMenuOpen = false"
                class="bg-accent-tan text-primary text-center py-4 rounded-full font-button text-button hover:bg-white transition-all shadow-xl">
                Sewa Sekarang
            </a>

            <a href="{{ route('login', ['tab' => 'member']) }}" @click="mobileMenuOpen = false"
                class="border border-white/20 text-white text-center py-4 rounded-full font-button text-button hover:bg-white hover:text-primary transition-all">
                Login
            </a>
            @endif
        </div>
    </div>
</nav>
