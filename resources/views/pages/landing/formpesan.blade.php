@php
    $selectedProducts = json_decode(request('items', '[]'), true);
    $selectedProducts = is_array($selectedProducts) ? $selectedProducts : [];
    if (empty($selectedProducts) && filled(request('product'))) {
        $selectedProducts = [
            [
                'title' => request('product'),
                'subtitle' => request('subtitle'),
                'category' => request('category'),
                'price' => request('price'),
                'image' => request('image'),
            ],
        ];
    }
    $selectedProduct = [
        'title' => request('product'),
        'subtitle' => request('subtitle'),
        'category' => request('category'),
        'price' => request('price'),
        'image' => request('image'),
        'qty' => request('qty', 1),
    ];
    $hasSelectedProduct = count($selectedProducts) > 0;
@endphp
<main class="pt-32 pb-stack-lg px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <!-- Page Title -->
    <div class="mb-stack-lg border-l-4 border-primary pl-6">
        <h1 class="font-headline-lg text-headline-lg text-primary uppercase tracking-tight">Pengajuan Sewa Perlengkapan
        </h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-2xl">Lengkapi detail anda di bawah ini.
            Tim
            kami akan segera mengonfirmasi pesanan anda untuk petualangan yang tak terlupakan.</p>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-stack-lg items-start">
        <!-- Left Column: Form -->
        <section class="lg:col-span-7 space-y-stack-md">
            <div class="alpine-card p-gutter">
                <h2
                    class="font-label-caps text-label-caps text-primary mb-stack-sm border-b border-outline-variant pb-2">
                    Identitas Penyewa</h2>
                <form class="space-y-stack-sm mt-stack-sm">
                    <div>
                        <label class="block font-label-caps text-[10px] uppercase text-on-surface-variant mb-1">Nama
                            Lengkap</label>
                        <input
                            class="w-full bg-surface-container-low border-b border-outline-variant p-3 font-body-md text-body-md focus:border-primary transition-all"
                            placeholder="Masukkan nama sesuai identitas" type="text" />
                    </div>
                    <div>
                        <label class="block font-label-caps text-[10px] uppercase text-on-surface-variant mb-1">Alamat
                            Lengkap</label>
                        <textarea
                            class="w-full bg-surface-container-low border-b border-outline-variant p-3 font-body-md text-body-md focus:border-primary transition-all"
                            placeholder="Alamat pengiriman atau alamat rumah" rows="3"></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                        <div>
                            <label class="block font-label-caps text-[10px] uppercase text-on-surface-variant mb-1">No.
                                WhatsApp</label>
                            <div class="flex">
                                <span
                                    class="bg-surface-variant px-3 py-3 font-body-md text-on-surface-variant border-b border-outline-variant">+62</span>
                                <input
                                    class="w-full bg-surface-container-low border-b border-outline-variant p-3 font-body-md text-body-md focus:border-primary transition-all"
                                    placeholder="8123456789" type="tel" />
                            </div>
                        </div>
                        <div>
                            <label class="block font-label-caps text-[10px] uppercase text-on-surface-variant mb-1">Akun
                                Instagram</label>
                            <div class="flex">
                                <span
                                    class="bg-surface-variant px-3 py-3 font-body-md text-on-surface-variant border-b border-outline-variant">@</span>
                                <input
                                    class="w-full bg-surface-container-low border-b border-outline-variant p-3 font-body-md text-body-md focus:border-primary transition-all"
                                    placeholder="username" type="text" />
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <label class="block font-label-caps text-[10px] uppercase text-on-surface-variant mb-3">Dokumen
                            Jaminan (Ditinggal selama masa sewa)</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <label
                                class="relative flex items-center justify-center p-4 alpine-card cursor-pointer group hover:bg-primary-container/10 transition-all">
                                <input class="absolute opacity-0" name="guarantee" type="radio" value="KTP" />
                                <span class="font-label-caps text-label-caps">KTP</span>
                            </label>
                            <label
                                class="relative flex items-center justify-center p-4 alpine-card cursor-pointer group hover:bg-primary-container/10 transition-all">
                                <input class="absolute opacity-0" name="guarantee" type="radio" value="SIM" />
                                <span class="font-label-caps text-label-caps">SIM</span>
                            </label>
                            <label
                                class="relative flex items-center justify-center p-4 alpine-card cursor-pointer group hover:bg-primary-container/10 transition-all">
                                <input class="absolute opacity-0" name="guarantee" type="radio"
                                    value="Kartu Mahasiswa" />
                                <span class="font-label-caps text-label-caps text-center">Kartu MHS</span>
                            </label>
                            <label
                                class="relative flex items-center justify-center p-4 alpine-card cursor-pointer group hover:bg-primary-container/10 transition-all">
                                <input class="absolute opacity-0" name="guarantee" type="radio"
                                    value="Kartu Pelajar" />
                                <span class="font-label-caps text-label-caps text-center">Kartu Pelajar</span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="alpine-card p-gutter">
                <h2
                    class="font-label-caps text-label-caps text-primary mb-stack-sm border-b border-outline-variant pb-2">
                    Durasi Sewa</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter mt-stack-sm">
                    <div>
                        <label class="block font-label-caps text-[10px] uppercase text-on-surface-variant mb-1">Tanggal
                            Sewa</label>
                        <div class="relative">
                            <input
                                class="w-full bg-surface-container-low border-b border-outline-variant p-3 font-body-md text-body-md focus:border-primary transition-all"
                                type="date" />
                            <span
                                class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">calendar_today</span>
                        </div>
                    </div>
                    <div>
                        <label class="block font-label-caps text-[10px] uppercase text-on-surface-variant mb-1">Tanggal
                            Pengembalian</label>
                        <div class="relative">
                            <input
                                class="w-full bg-surface-container-low border-b border-outline-variant p-3 font-body-md text-body-md focus:border-primary transition-all"
                                type="date" />
                            <span
                                class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">event_available</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Right Column: Order Summary -->
        <aside class="lg:col-span-5 lg:sticky lg:top-32 space-y-stack-md">
            <div class="bg-surface-container p-gutter rounded-lg border border-outline-variant/30">
                <h2 class="font-headline-md text-headline-md text-primary mb-stack-sm">Ringkasan Pesanan</h2>
                <div class="space-y-4 mb-stack-md">
                    @forelse ($selectedProducts as $index => $item)
                        <div
                            class="flex gap-4 items-center pb-4 {{ $loop->last ? '' : 'border-b border-outline-variant/20' }}">
                            <div
                                class="w-16 h-16 bg-white overflow-hidden rounded border border-outline-variant/10 flex-shrink-0">
                                <img class="w-full h-full object-cover" src="{{ $item['image'] ?? '' }}"
                                    alt="{{ $item['title'] ?? 'Produk dipilih' }}" />
                            </div>
                            <div class="flex-grow min-w-0">
                                <p class="font-label-caps text-label-caps text-primary truncate">
                                    {{ $item['title'] ?? '-' }}</p>
                                <p class="font-body-md text-sm text-on-surface-variant truncate">
                                    {{ $item['subtitle'] ?? '-' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-label-caps text-label-caps text-primary">{{ $item['price'] ?? '-' }}</p>
                                <p class="text-[10px] uppercase text-on-surface-variant">{{ $item['category'] ?? '-' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div
                            class="rounded border border-outline-variant/20 bg-white/60 p-4 text-sm text-on-surface-variant">
                            Belum ada produk yang dipilih dari katalog.
                        </div>
                    @endforelse
                </div>
                <div class="space-y-2 border-t border-primary/20 pt-4">
                    <div class="flex justify-between font-body-md text-on-surface-variant">
                        <span>Subtotal ({{ count($selectedProducts) }} Barang)</span>
                        <span>Produk terpilih</span>
                    </div>
                    <div class="flex justify-between font-body-md text-on-surface-variant">
                        <span>Durasi Sewa</span>
                        <span>3 Hari</span>
                    </div>
                    <div class="flex justify-between font-headline-md text-headline-md text-primary pt-2">
                        <span>Total</span>
                        <span>{{ count($selectedProducts) }} Item</span>
                    </div>
                </div>
                <button
                    class="w-full mt-stack-md bg-primary text-on-primary py-4 px-6 font-button text-button uppercase tracking-widest flex items-center justify-center gap-3 hover:opacity-90 active:scale-[0.98] transition-all">
                    <span class="material-symbols-outlined">forum</span>
                    Ajukan Sewa via WhatsApp
                </button>
                <p class="text-center text-[10px] uppercase text-on-surface-variant mt-4 leading-relaxed">
                    Dengan menekan tombol di atas, anda akan diarahkan ke admin WhatsApp kami untuk konfirmasi
                    ketersediaan
                    barang.
                </p>
            </div>
            <div class="flex items-start gap-3 p-4 bg-primary-container/5 border border-primary/10 rounded">
                <span class="material-symbols-outlined text-primary text-lg">info</span>
                <p class="text-xs text-on-surface-variant font-body-md">Sewa perlengkapan di R2HikeGear dijamin steril
                    dan
                    dalam kondisi prima. Kami melakukan pembersihan mendalam setelah setiap penggunaan.</p>
            </div>
        </aside>
    </div>
</main>
