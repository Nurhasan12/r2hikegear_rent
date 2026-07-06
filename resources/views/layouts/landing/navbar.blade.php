<!-- Top Navigation Bar -->
<nav class="fixed top-0 left-0 right-0 z-50 glass-nav h-20 transition-all duration-500" id="main-nav">
    <div
        class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto h-full">
        <div class="font-headline-md text-2xl font-bold text-white tracking-tighter">R2HikeGear<span
                class="text-accent-tan">.</span></div>
        <div class="hidden md:flex gap-10 items-center">
            <a class="font-button text-[12px] uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors"
                href="#">Beranda</a>
            <a class="font-button text-[12px] uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors"
                href="{{ route('katalog.lengkap') }}" wire:navigate>Katalog</a>
            <a class="font-button text-[12px] uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors"
                href="#">Lokasi</a>
            <a class="font-button text-[12px] uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors"
                href="#">Kontak</a>
        </div>
        <div class="flex items-center gap-6">
            <button
                class="bg-accent-tan text-primary px-8 py-3 rounded-full font-button text-button hover:bg-white transition-all shadow-xl">Sewa
                Sekarang</button>
            <button class="md:hidden text-white">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>
</nav>
