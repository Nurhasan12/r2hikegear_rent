<!-- Featured Collections - Modern Dynamic Grid -->
<section id="katalog" class="bg-white py-stack-lg">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
        <div class="mb-20 flex flex-col md:flex-row md:items-end justify-between gap-8 reveal">
            <div class="max-w-2xl">
                <span class="font-label-caps text-accent-tan mb-4 block tracking-[0.2em] uppercase">CURATED
                    COLLECTIONS</span>
                <h2 class="font-headline-lg text-primary">Koleksi Perlengkapan Pilihan</h2>
            </div>
            <p class="text-on-surface-variant max-w-sm font-body-md">Kurasi peralatan terbaik dari brand lokal dan
                internasional
                untuk performa maksimal di medan tersulit.</p>
        </div>

        <!-- Perubahan pada class grid di bawah ini: grid-cols-2 untuk mobile, lg:grid-cols-4 untuk desktop -->
        <!-- Menyesuaikan gap-4 pada mobile agar tidak terlalu renggang, md:gap-8 untuk desktop -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8 mb-12">
            @forelse($products as $product)
                <div
                    class="group flex flex-col bg-surface-container-low rounded-[1.5rem] md:rounded-[2rem] overflow-hidden border border-outline-variant/20 hover:border-accent-tan transition-all duration-500 reveal reveal-delay-{{ ($loop->index % 4) * 100 }}">
                    <div
                        class="aspect-square relative overflow-hidden bg-surface-container-high flex items-center justify-center bg-white p-3 md:p-4">
                        @if ($product->stock_tersedia > 0)
                            <div
                                class="absolute top-3 left-3 md:top-4 md:left-4 z-10 bg-primary text-white text-[9px] md:text-[10px] font-label-caps px-2 py-0.5 md:px-3 md:py-1 rounded-full">
                                TERSEDIA</div>
                        @else
                            <div
                                class="absolute top-3 left-3 md:top-4 md:left-4 z-10 bg-neutral-500 text-white text-[9px] md:text-[10px] font-label-caps px-2 py-0.5 md:px-3 md:py-1 rounded-full">
                                HABIS</div>
                        @endif
                        <img class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"
                            src="{{ $product->image }}" alt="{{ $product->nama }}">
                    </div>
                    <div class="p-4 md:p-6 flex flex-col flex-grow">
                        <span
                            class="font-label-caps text-accent-tan text-[9px] md:text-[10px] mb-1 md:mb-2 block tracking-widest uppercase">{{ $product->katalog->nama }}</span>
                        <h3
                            class="font-headline-md text-sm md:text-lg text-primary mb-1 md:mb-2 line-clamp-2 md:line-clamp-none">
                            {{ $product->nama }}</h3>
                        <p class="text-primary text-sm md:text-base font-bold mt-auto">Rp
                            {{ number_format($product->harga_sewa, 0, ',', '.') }}<span
                                class="text-on-surface-variant font-normal text-xs md:text-sm">/hari</span></p>
                    </div>
                </div>
            @empty
                <p class="text-xs text-on-surface-variant text-center col-span-2 lg:col-span-4 py-8">Belum ada
                    perlengkapan terpilih.
                </p>
            @endforelse
        </div>
        <div class="flex justify-center">
            <a class="bg-primary text-white px-12 py-5 rounded-full font-button text-button hover:bg-primary-container transition-all shadow-xl"
                href="{{ route('katalog.lengkap') }}" wire:navigate>Lihat
                Katalog Lengkap</a>
        </div>
    </div>
</section>
