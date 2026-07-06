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

<!-- pt-20 di mobile agar tidak terlalu turun dari navbar, md:pt-32 di desktop -->
<main class="pt-20 md:pt-32 pb-12 px-4 md:px-margin-desktop max-w-container-max mx-auto">
    
    <!-- Page Title: Responsif ukuran font -->
    <div class="mb-6 md:mb-stack-lg border-l-4 border-primary pl-4 md:pl-6">
        <h1 class="font-headline-lg text-2xl md:text-headline-lg text-primary uppercase tracking-tight">
            Pengajuan Sewa
        </h1>
        <p class="font-body-md text-xs md:text-body-md text-on-surface-variant mt-1 max-w-2xl leading-relaxed">
            Lengkapi detail anda di bawah ini. Tim kami akan segera mengonfirmasi pesanan anda.
        </p>
    </div>
    
    <!-- Susunan Kolom: Di mobile Ringkasan Pesanan bisa ditaruh di atas atau bawah, di sini form tetap di atas namun ringkas -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-stack-lg items-start">
        
        <!-- Left Column: Form -->
        <section class="lg:col-span-7 space-y-4 md:space-y-stack-md">
            <!-- Form Identitas -->
            <div class="alpine-card p-4 md:p-gutter">
                <h2 class="font-label-caps text-[11px] md:text-label-caps text-primary mb-4 border-b border-outline-variant pb-2 tracking-wider">
                    Identitas Penyewa
                </h2>
                <form id="form-sewa" class="space-y-4 mt-2">
                    <div>
                        <label class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1">Nama Lengkap</label>
                        <input id="input-nama"
                            class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                            placeholder="Masukkan nama sesuai identitas" type="text" required />
                    </div>
                    <div>
                        <label class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1">Alamat Lengkap</label>
                        <textarea id="input-alamat"
                            class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                            placeholder="Alamat pengiriman atau rumah" rows="2" required></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1">No. WhatsApp</label>
                            <div class="flex">
                                <span class="bg-surface-variant px-3 py-2.5 md:py-3 text-sm text-on-surface-variant border-b border-outline-variant">+62</span>
                                <input id="input-wa"
                                    class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                                    placeholder="8123456789" type="tel" required />
                            </div>
                        </div>
                        <div>
                            <label class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1">Akun Instagram</label>
                            <div class="flex">
                                <span class="bg-surface-variant px-3 py-2.5 md:py-3 text-sm text-on-surface-variant border-b border-outline-variant">@</span>
                                <input id="input-ig"
                                    class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                                    placeholder="username" type="text" />
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dokumen Jaminan: Di mobile text lebih kecil agar tidak overflow -->
                    <div class="pt-2">
                        <label class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-2">Dokumen Jaminan</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 md:gap-4">
                            <label class="relative flex items-center justify-center p-3 md:p-4 alpine-card cursor-pointer group hover:bg-primary-container/10 transition-all has-[:checked]:border-primary has-[:checked]:bg-primary-container/10">
                                <input class="absolute opacity-0" name="guarantee" type="radio" value="KTP" checked />
                                <span class="font-label-caps text-xs md:text-label-caps">KTP</span>
                            </label>
                            <label class="relative flex items-center justify-center p-3 md:p-4 alpine-card cursor-pointer group hover:bg-primary-container/10 transition-all has-[:checked]:border-primary has-[:checked]:bg-primary-container/10">
                                <input class="absolute opacity-0" name="guarantee" type="radio" value="SIM" />
                                <span class="font-label-caps text-xs md:text-label-caps">SIM</span>
                            </label>
                            <label class="relative flex items-center justify-center p-3 md:p-4 alpine-card cursor-pointer group hover:bg-primary-container/10 transition-all has-[:checked]:border-primary has-[:checked]:bg-primary-container/10">
                                <input class="absolute opacity-0" name="guarantee" type="radio" value="Kartu Mahasiswa" />
                                <span class="font-label-caps text-[11px] md:text-label-caps text-center whitespace-nowrap">Kartu MHS</span>
                            </label>
                            <label class="relative flex items-center justify-center p-3 md:p-4 alpine-card cursor-pointer group hover:bg-primary-container/10 transition-all has-[:checked]:border-primary has-[:checked]:bg-primary-container/10">
                                <input class="absolute opacity-0" name="guarantee" type="radio" value="Kartu Pelajar" />
                                <span class="font-label-caps text-[11px] md:text-label-caps text-center whitespace-nowrap">K. Pelajar</span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Form Durasi & Cabang -->
            <div class="alpine-card p-4 md:p-gutter">
                <h2 class="font-label-caps text-[11px] md:text-label-caps text-primary mb-4 border-b border-outline-variant pb-2 tracking-wider">
                    Durasi & Lokasi
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-2">
                    <div>
                        <label class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1">Tanggal Sewa</label>
                        <div class="relative">
                            <input id="input-tgl-sewa"
                                class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                                type="date" required />
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-sm text-on-surface-variant pointer-events-none">calendar_today</span>
                        </div>
                    </div>
                    <div>
                        <label class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1">Tanggal Kembali</label>
                        <div class="relative">
                            <input id="input-tgl-kembali"
                                class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                                type="date" required />
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-sm text-on-surface-variant pointer-events-none">event_available</span>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 pt-4 border-t border-outline-variant/30">
                    <label for="lokasi-cabang" class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1.5">
                        Cabang Pengambilan Barang
                    </label>
                    <div class="relative">
                        <select id="lokasi-cabang" 
                            class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 pr-10 text-sm text-neutral-800 appearance-none focus:outline-none focus:border-primary transition-all cursor-pointer">
                            <option value="" disabled selected>Pilih lokasi cabang...</option>
                            <option value="Situbondo">Cabang Situbondo</option>
                            <option value="Bondowoso">Cabang Bondowoso</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-sm text-on-surface-variant pointer-events-none">
                            keyboard_arrow_down
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Right Column: Order Summary -->
        <aside class="lg:col-span-5 lg:sticky lg:top-32 space-y-4">
            <div class="bg-surface-container p-4 md:p-gutter rounded-lg border border-outline-variant/30">
                <h2 class="font-headline-md text-lg md:text-headline-md text-primary mb-4">Ringkasan Pesanan</h2>
                
                <!-- Daftar Produk: Dibuat lebih rapat di mobile -->
                <div class="space-y-3 mb-6 max-h-[260px] overflow-y-auto pr-1">
                    @forelse ($selectedProducts as $index => $item)
                        <div class="product-item flex gap-3 items-center pb-3 {{ $loop->last ? '' : 'border-b border-outline-variant/20' }}"
                             data-title="{{ $item['title'] ?? '-' }}" data-price="{{ $item['price'] ?? '-' }}">
                            <div class="w-12 h-12 md:w-16 md:h-16 bg-white overflow-hidden rounded border border-outline-variant/10 flex-shrink-0">
                                <img class="w-full h-full object-cover" src="{{ $item['image'] ?? '' }}"
                                    alt="{{ $item['title'] ?? 'Produk dipilih' }}" />
                            </div>
                            <div class="flex-grow min-w-0">
                                <p class="font-label-caps text-xs md:text-label-caps text-primary truncate">
                                    {{ $item['title'] ?? '-' }}</p>
                                <p class="text-[11px] md:text-sm text-on-surface-variant truncate">
                                    {{ $item['subtitle'] ?? '-' }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="font-label-caps text-xs md:text-label-caps text-primary">{{ $item['price'] ?? '-' }}</p>
                                <p class="text-[9px] uppercase text-on-surface-variant">{{ $item['category'] ?? '-' }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="rounded border border-outline-variant/20 bg-white/60 p-4 text-xs text-on-surface-variant">
                            Belum ada produk yang dipilih dari katalog.
                        </div>
                    @endforelse
                </div>

                <!-- Rincian Biaya -->
                <div class="space-y-2 border-t border-primary/20 pt-4 text-xs md:text-sm">
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Subtotal ({{ count($selectedProducts) }} Barang)</span>
                        <span class="font-medium text-neutral-800">Produk terpilih</span>
                    </div>
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Durasi Sewa</span>
                        <span id="display-durasi" class="font-medium text-neutral-800">-</span>
                    </div>
                    <div class="flex justify-between text-base md:text-headline-md font-bold text-primary pt-2 border-t border-dashed border-outline-variant/40">
                        <span>Total</span>
                        <span>{{ count($selectedProducts) }} Item</span>
                    </div>
                </div>
                
                <!-- Button Utama: padding disesuaikan agar pas di jempol mobile -->
                <button id="btn-kirim-wa"
                    class="w-full mt-5 bg-primary text-on-primary py-3.5 md:py-4 px-6 font-button text-xs md:text-button uppercase tracking-widest flex items-center justify-center gap-3 hover:opacity-90 active:scale-[0.98] transition-all">
                    <span class="material-symbols-outlined text-sm md:text-base">forum</span>
                    Ajukan Sewa via WhatsApp
                </button>
                <p class="text-center text-[9px] uppercase text-on-surface-variant mt-3 leading-relaxed">
                    Anda akan diarahkan ke admin WhatsApp kami untuk konfirmasi ketersediaan barang.
                </p>
            </div>

            <!-- Info Box -->
            <div class="flex items-start gap-2.5 p-3 md:p-4 bg-primary-container/5 border border-primary/10 rounded">
                <span class="material-symbols-outlined text-primary text-base md:text-lg flex-shrink-0">info</span>
                <p class="text-[11px] md:text-xs text-on-surface-variant leading-relaxed">
                    Sewa perlengkapan di R2HikeGear dijamin steril. Kami melakukan pembersihan mendalam setelah setiap penggunaan.
                </p>
            </div>
        </aside>
    </div>
</main>

<!-- JAVASCRIPT LOGIC (Tetap dipertahankan dengan selektor yang sama) -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tglSewaInput = document.getElementById('input-tgl-sewa');
        const tglKembaliInput = document.getElementById('input-tgl-kembali');
        const displayDurasi = document.getElementById('display-durasi');

        function hitungDurasi() {
            if (tglSewaInput.value && tglKembaliInput.value) {
                const tglSewa = new Date(tglSewaInput.value);
                const tglKembali = new Date(tglKembaliInput.value);
                const diffTime = tglKembali - tglSewa;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                if (diffDays > 0) {
                    displayDurasi.textContent = `${diffDays} Hari`;
                } else if (diffDays === 0) {
                    displayDurasi.textContent = `1 Hari`;
                } else {
                    displayDurasi.textContent = `-`;
                }
            }
        }
        tglSewaInput.addEventListener('change', hitungDurasi);
        tglKembaliInput.addEventListener('change', hitungDurasi);

        document.getElementById('btn-kirim-wa').addEventListener('click', function() {
            const nama = document.getElementById('input-nama').value.trim();
            const alamat = document.getElementById('input-alamat').value.trim();
            const wa = document.getElementById('input-wa').value.trim();
            const ig = document.getElementById('input-ig').value.trim() || '-';
            const jaminan = document.querySelector('input[name="guarantee"]:checked')?.value || '-';
            const tglSewa = tglSewaInput.value;
            const tglKembali = tglKembaliInput.value;
            const cabang = document.getElementById('lokasi-cabang').value;

            if (!nama || !alamat || !wa || !tglSewa || !tglKembali) {
                alert('Mohon lengkapi data identitas dan durasi sewa terlebih dahulu!');
                return;
            }
            if (!cabang) {
                alert('Silakan pilih Cabang Pengambilan barang!');
                return;
            }

            let textProduk = '';
            const productElements = document.querySelectorAll('.product-item');
            productElements.forEach((el, index) => {
                const title = el.getAttribute('data-title');
                const price = el.getAttribute('data-price');
                textProduk += `${index + 1}. ${title} (${price})\n`;
            });

            if (productElements.length === 0) {
                textProduk = '- Belum memilih item -\n';
            }

            const noAdmin = "6285882835513"; 
            const teksPesan = `Halo Admin R2HikeGear, saya ingin mengajukan sewa perlengkapan dengan detail berikut:\n\n*LOKASI PENGAMBILAN:*\n📍 Cabang: *${cabang}*\n\n*IDENTITAS PENYEWA:*\n• Nama: ${nama}\n• No. WA: +62${wa}\n• Instagram: @${ig}\n• Alamat: ${alamat}\n• Jaminan: ${jaminan}\n\n*DURASI SEWA:*\n• Tgl Sewa: ${tglSewa}\n• Tgl Kembali: ${tglKembali}\n• Total Durasi: ${displayDurasi.textContent}\n\n*DAFTAR BARANG:*\n${textProduk}\nApakah semua item di atas tersedia pada lokasi cabang tersebut? Terima kasih.`;

            window.open(`https://wa.me/${noAdmin}?text=${encodeURIComponent(teksPesan)}`, '_blank');
        });
    });
</script>