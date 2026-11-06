<main class="pt-28 md:pt-36">
    <section class="px-4 md:px-margin-desktop max-w-container-max mx-auto pt-6 pb-4 md:py-stack-lg">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 md:gap-stack-md">
            <div class="space-y-1">
                <span class="text-[10px] md:text-xs font-bold tracking-[0.2em] text-secondary uppercase block">Explore
                    Premium Gear</span>
                <h1 class="text-2xl md:text-4xl font-bold text-on-surface tracking-tight">Katalog Peralatan</h1>
            </div>
            <div class="w-full md:w-80 relative flex items-center">
                <input id="search-input"
                    class="w-full bg-surface-container-low border border-outline-variant/60 focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all outline-none py-2.5 pl-4 pr-10 rounded-xl text-sm placeholder:text-outline"
                    placeholder="Cari perlengkapan..." type="text" />
                <span
                    class="material-symbols-outlined absolute right-3.5 text-on-surface-variant text-xl pointer-events-none"
                    data-icon="search">search</span>
            </div>
        </div>
    </section>

    <section class="px-4 md:px-margin-desktop max-w-container-max mx-auto mb-4 md:mb-6">
        <div
            class="bg-surface-container-low p-3 md:p-4 rounded-xl border border-outline-variant/30 flex flex-col lg:flex-row lg:items-center gap-3 md:gap-4">
            <div class="flex items-center gap-2 text-primary shrink-0">
                <span class="material-symbols-outlined text-lg">event_note</span>
                <span class="font-bold text-xs md:text-sm">Filter Ketersediaan Tanggal:</span>
            </div>

            <form action="{{ route('katalog.lengkap') }}" method="GET"
                class="w-full flex flex-col sm:flex-row sm:items-center gap-2.5">
                <div class="w-full grid grid-cols-2 gap-2">
                    <div
                        class="flex items-center bg-white border border-outline-variant rounded-lg px-2.5 py-2 gap-1.5 focus-within:border-primary transition-colors">
                        <span class="text-[9px] text-neutral-400 font-bold uppercase whitespace-nowrap">Mulai:</span>
                        <input type="date" name="start_date" value="{{ $startDate }}"
                            onchange="this.form.submit()"
                            class="border-none bg-transparent p-0 text-xs text-neutral-800 font-semibold focus:ring-0 cursor-pointer w-full" />
                    </div>
                    <div
                        class="flex items-center bg-white border border-outline-variant rounded-lg px-2.5 py-2 gap-1.5 focus-within:border-primary transition-colors">
                        <span class="text-[9px] text-neutral-400 font-bold uppercase whitespace-nowrap">Selesai:</span>
                        <input type="date" name="end_date" value="{{ $endDate }}" onchange="this.form.submit()"
                            class="border-none bg-transparent p-0 text-xs text-neutral-800 font-semibold focus:ring-0 cursor-pointer w-full" />
                    </div>
                </div>
                <button type="submit"
                    class="w-full sm:w-auto bg-primary text-white text-xs font-bold px-5 py-2.5 rounded-lg hover:bg-primary-container transition-all whitespace-nowrap shadow-sm shrink-0">
                    Cek Stok
                </button>
            </form>
        </div>
    </section>

    <section
        class="px-4 md:px-margin-desktop max-w-container-max mx-auto mb-6 overflow-x-auto no-scrollbar scroll-smooth">
        <div class="flex gap-4 md:gap-6 border-b border-outline-variant/50 w-max md:w-full" id="category-filters">
            <button data-category="All"
                class="pb-2.5 px-1 text-xs md:text-sm font-semibold transition-all border-b-2 border-primary text-primary category-btn whitespace-nowrap">
                Semua
            </button>
            @foreach ($katalogs as $cat)
                <button data-category="{{ $cat->nama }}"
                    class="pb-2.5 px-1 text-xs md:text-sm font-medium transition-all border-b-2 border-transparent text-on-surface-variant hover:text-primary category-btn whitespace-nowrap">
                    {{ $cat->nama }}
                </button>
            @endforeach
        </div>
    </section>

    <!-- Product Grid -->
    <section class="px-4 md:px-margin-desktop max-w-container-max mx-auto pb-stack-lg">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-gutter">
            @forelse($products as $product)
                <div class="group flex flex-col bg-surface-container-low p-2.5 md:p-4 rounded-xl border border-outline-variant/10 hover:bg-surface-container-high transition-all duration-300 cursor-pointer justify-between"
                    data-catalog-item data-product-key="{{ $product->id }}"
                    data-category="{{ $product->katalog->nama }}" data-title="{{ $product->nama }}"
                    data-desc="{{ $product->deskripsi }}" role="button" tabindex="0">

                    <div>
                        <div
                            class="relative aspect-square overflow-hidden mb-2 md:mb-3 bg-white rounded-lg flex items-center justify-center p-2 md:p-4 border border-outline-variant/10">
                            <img class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"
                                src="{{ $product->image }}" alt="{{ $product->nama }}" />

                            @if ($product->stock_tersedia > 0)
                                <div
                                    class="absolute top-1 left-1 md:top-2 md:left-2 px-1.5 py-0.5 bg-white/90 backdrop-blur rounded text-[9px] md:text-[10px] font-bold uppercase tracking-wider text-green-700 border border-green-100">
                                    {{ $product->stock_tersedia }} Ready
                                </div>
                            @else
                                <div
                                    class="absolute top-1 left-1 md:top-2 md:left-2 px-1.5 py-0.5 bg-surface-container-highest/90 backdrop-blur rounded text-[9px] md:text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">
                                    Habis
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col gap-0.5 {{ $product->stock_tersedia > 0 ? '' : 'opacity-70' }}">
                            <h3 class="font-bold text-xs md:text-base text-on-surface leading-tight line-clamp-2 min-h-[2rem] md:min-h-none"
                                title="{{ $product->nama }}">
                                <a href="{{ route('product.detail', ['product'=>$product, 'start_date'=>$startDate, 'end_date'=>$endDate]) }}">{{ $product->nama }}</a>
                            </h3>
                            <p
                                class="text-on-surface-variant text-[11px] md:text-sm font-light truncate hidden md:block">
                                {{ $product->deskripsi }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-end justify-between mt-2 md:mt-4 pt-2 border-t border-outline-variant/10">
                        <div class="min-w-0">
                            <span
                                class="font-bold text-[8px] md:text-[10px] text-secondary uppercase block tracking-wider leading-none mb-0.5">Harga</span>
                            <x-rental-price :product="$product" />
                        </div>

                        @if ($product->stock_tersedia > 0)
                            <button
                                class="p-1.5 md:p-2 border border-outline-variant hover:bg-primary hover:text-white transition-colors rounded-lg shrink-0 bg-white shadow-sm">
                                <span class="material-symbols-outlined text-base md:text-[20px] block"
                                    data-icon="add_shopping_cart">add_shopping_cart</span>
                            </button>
                        @else
                            <button
                                class="p-1.5 md:p-2 border border-outline-variant text-outline-variant/50 bg-neutral-50 cursor-not-allowed rounded-lg shrink-0"
                                disabled>
                                <span class="material-symbols-outlined text-base md:text-[20px] block"
                                    data-icon="block">block</span>
                            </button>
                        @endif
                    </div>

                </div>
            @empty
                <p class="text-sm text-on-surface-variant text-center col-span-2 lg:col-span-4 py-8">Belum ada
                    perlengkapan
                    di katalog.</p>
            @endforelse
        </div>
    </section>

    <!-- Bottom Floating Selection Bar -->
    <div id="selected-product-float" x-data="{ showList: window.location.hash === '#selected-product-float' }" wire:ignore
        @open-rental-cart.window="if (!$el.classList.contains('hidden')) { showList = true; } else { document.getElementById('search-input')?.focus(); }"
        class="fixed bottom-6 inset-x-0 mx-auto z-50 hidden w-[calc(100%-2rem)] md:w-[896px] rounded-2xl border border-neutral-200/60 bg-white/95 p-3 shadow-xl backdrop-blur-md md:p-4 transition-all duration-300">
        <div class="flex flex-col gap-3">
            <!-- BAR UTAMA (Atas) -->
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <!-- Sisi Kiri: Info Produk & Tombol Toggle Akordeon -->
                <div class="flex items-center gap-3 min-w-0">
                    <div
                        class="w-12 h-12 rounded-xl overflow-hidden bg-neutral-100 border border-neutral-200 flex-shrink-0">
                        <img id="selected-product-image" class="w-full h-full object-cover" alt="Produk terpilih"
                            src="" />
                    </div>
                    <div class="min-w-0">
                        <span id="selected-product-category"
                            class="block text-[10px] font-bold uppercase tracking-wider text-neutral-500 mb-0.5"></span>

                        <!-- Judul + Panah Akordeon Mini -->
                        <button @click="showList = !showList" type="button"
                            class="flex items-center gap-1.5 font-bold text-sm text-neutral-900 hover:text-primary transition-colors text-left focus:outline-none select-none group">
                            <span id="selected-product-title" class="truncate leading-tight">Pilih beberapa
                                produk</span>
                            <span class="material-symbols-outlined text-base transition-transform duration-200 shrink-0"
                                :class="showList ? 'rotate-180 text-primary' : 'text-neutral-400 group-hover:text-primary'">
                                keyboard_arrow_up
                            </span>
                        </button>

                        <p id="selected-product-subtitle"
                            class="text-xs text-neutral-600 truncate hidden md:block mt-0.5">
                            Klik kartu produk untuk menambah atau menghapus dari daftar.</p>
                    </div>
                </div>

                <!-- Sisi Kanan: Status Counter, Harga, & Aksi -->
                <div
                    class="flex items-center justify-between sm:justify-end gap-4 border-t border-neutral-200/60 pt-2 sm:border-t-0 sm:pt-0">
                    <div class="flex items-center gap-3 text-right">
                        <div
                            class="flex items-center gap-1.5 rounded-lg bg-neutral-100 border border-neutral-200 px-2.5 py-1 shrink-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-500">Item</span>
                            <span id="selected-product-count"
                                class="font-bold text-sm text-neutral-900 leading-none">0</span>
                        </div>
                        <div class="min-w-0">
                            <p id="selected-product-price"
                                class="font-bold text-sm md:text-base text-primary whitespace-nowrap"></p>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <a id="selected-product-book-button" wire:navigate
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary text-white px-5 py-2.5 text-xs font-bold uppercase tracking-wider pointer-events-none opacity-50 transition-all cursor-pointer hover:bg-primary-container whitespace-nowrap shadow-sm active:scale-95"
                        href="#">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        Pesan
                    </a>
                </div>
            </div>

            <!-- PANEL LIST AKORDEON (Bawah) -->
            <div class="transition-all duration-300 ease-in-out overflow-hidden max-h-0"
                :class="showList ? 'max-h-[250px] border-t border-neutral-200/60 mt-2 pt-2' : 'max-h-0'">
                <p class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider mb-2">Daftar Item Terpilih:
                </p>

                <!-- Target container untuk detail item. Pastikan warna teks diatur ke text-neutral-800 di sini agar suntikan JS otomatis berwarna hitam -->
                <div id="selected-product-list"
                    class="flex flex-wrap gap-2 max-h-[180px] overflow-y-auto pr-1 text-xs text-neutral-800 font-medium">
                    <!-- Suntikan data tag produk dari script JS Anda akan masuk ke sini -->
                </div>
            </div>
        </div>
    </div>

</main>

@php
    $jsProducts = $products->mapWithKeys(function ($product) {
        return [
            (string) $product->id => [
                'id' => $product->id,
                'title' => $product->nama,
                'subtitle' => $product->deskripsi,
                'price' => 'Rp ' . number_format($product->rental_price, 0, ',', '.'),
                'raw_price' => $product->rental_price,
                'category' => optional($product->katalog)->nama ?? 'Lainnya',
                'image' => $product->image,
                'stock_tersedia' => (int) $product->stock_tersedia,
            ],
        ];
    });
@endphp

<script>
    (() => {
        // Data Produk dari Laravel
        const products = {!! json_encode($jsProducts) !!};

        const cartKey = @js('r2-rental-cart:'.(auth()->id() ?? 'guest'));
        let savedCart = [];
        try { savedCart = JSON.parse(sessionStorage.getItem(cartKey) || '[]'); } catch {}
        const selectedProducts = (Array.isArray(savedCart) ? savedCart : [])
            .filter((id, index, ids) => ids.indexOf(id) === index)
            .map(id => products[String(id)])
            .filter(product => product && product.stock_tersedia > 0);
        let activeCategory = 'All';
        let searchQuery = '';

        const filterAndSearch = () => {
            document.querySelectorAll('[data-catalog-item]').forEach((card) => {
                const cardCategory = card.getAttribute('data-category');
                const cardTitle = card.getAttribute('data-title').toLowerCase();
                const cardDesc = card.getAttribute('data-desc').toLowerCase();

                const matchesCategory = activeCategory === 'All' || cardCategory === activeCategory;
                const matchesSearch = cardTitle.includes(searchQuery) || cardDesc.includes(searchQuery);

                card.style.display = (matchesCategory && matchesSearch) ? 'flex' : 'none';
            });
        };

        const updateSelectedUi = () => {
            try { sessionStorage.setItem(cartKey, JSON.stringify(selectedProducts.map(product => product.id))); } catch {}
            window.dispatchEvent(new CustomEvent('rental-cart-updated', {detail: {count: selectedProducts.length}}));
            document.querySelectorAll('[data-catalog-item]').forEach(card => {
                const selected = selectedProducts.some(product => String(product.id) === card.dataset.productKey);
                card.classList.toggle('ring-2', selected);
                card.classList.toggle('ring-accent-tan', selected);
            });
            const floatBar = document.getElementById('selected-product-float');
            const countElement = document.getElementById('selected-product-count');
            const priceElement = document.getElementById('selected-product-price');
            const listElement = document.getElementById('selected-product-list');
            const titleElement = document.getElementById('selected-product-title');
            const subtitleElement = document.getElementById('selected-product-subtitle');
            const imageElement = document.getElementById('selected-product-image');
            const bookButton = document.getElementById('selected-product-book-button');
            const categoryElement = document.getElementById('selected-product-category');

            if (!floatBar) return;

            if (!selectedProducts.length) {
                if (titleElement) titleElement.textContent = 'Pilih beberapa produk';
                if (bookButton) {
                    bookButton.href = '#';
                    bookButton.classList.add('pointer-events-none', 'opacity-50');
                }
                floatBar.classList.add('hidden');
                return;
            }

            if (countElement) countElement.textContent = String(selectedProducts.length);
            if (priceElement) priceElement.textContent = `${selectedProducts.length} produk terpilih`;

            if (listElement) {
                listElement.innerHTML = '';
                selectedProducts.forEach((product) => {
                    const chip = document.createElement('div');
                    chip.className =
                        'inline-flex items-center gap-2 rounded-xl border border-neutral-200 bg-neutral-100 px-2.5 py-1.5 text-left text-neutral-800 transition-colors shrink-0 max-w-full';
                    chip.innerHTML = `
                        <div class="flex flex-col min-w-0">
                            <span class="text-[9px] font-bold uppercase tracking-wider text-neutral-500 block leading-none mb-0.5">${product.category}</span>
                            <span class="max-w-[120px] md:max-w-[180px] truncate text-xs font-semibold text-neutral-800 leading-tight">${product.title}</span>
                        </div>
                        <button type="button" data-remove-id="${product.id}" class="w-5 h-5 rounded-md flex items-center justify-center hover:bg-neutral-200/80 transition-colors ml-1 shrink-0 focus:outline-none">
                            <span class="material-symbols-outlined text-base text-neutral-400 hover:text-red-600 transition-colors">close</span>
                        </button>
                    `;
                    listElement.appendChild(chip);
                });
            }

            const firstProduct = selectedProducts[0];
            if (titleElement) titleElement.textContent = `${selectedProducts.length} produk dipilih`;
            if (imageElement) {
                imageElement.src = firstProduct.image;
                imageElement.alt = firstProduct.title;
            }
            if (categoryElement) {
                categoryElement.textContent = firstProduct.category;
            }

            if (bookButton) {
                const itemsParams = selectedProducts.map(({
                    id
                }) => ({
                    id: id,
                    qty: 1
                }));
                const params = new URLSearchParams();
                params.set('items', JSON.stringify(itemsParams));
                bookButton.href =
                    `{{ route('form.pesan') }}?${params.toString()}&start_date={{ $startDate }}&end_date={{ $endDate }}`;
                bookButton.classList.remove('pointer-events-none', 'opacity-50');
            }

            floatBar.classList.remove('hidden');

            if (window.Alpine && typeof window.Alpine.initTree === 'function') {
                window.Alpine.initTree(floatBar);
            }
        };

        const toggleProduct = (productKey) => {
            const product = products[productKey];
            if (!product || product.stock_tersedia <= 0) return;

            const existingIndex = selectedProducts.findIndex((item) => item.id === parseInt(productKey));
            if (existingIndex === -1) {
                selectedProducts.push(product);
            } else {
                selectedProducts.splice(existingIndex, 1);
            }

            updateSelectedUi();

            document.querySelectorAll('[data-catalog-item]').forEach((card) => {
                const isSelected = selectedProducts.some((item) => String(item.id) === String(card
                    .dataset.productKey));
                card.classList.toggle('ring-2', isSelected);
                card.classList.toggle('ring-accent-tan', isSelected);
            });
        };

        const initListeners = () => {
            document.removeEventListener('click', handleGlobalClick);
            document.addEventListener('click', handleGlobalClick);
        };

        const handleGlobalClick = (event) => {
            const cartButton = event.target.closest('button');
            const cardContainer = event.target.closest('[data-catalog-item]');

            if (cartButton && cardContainer) {
                const hasCartIcon = cartButton.querySelector('[data-icon="add_shopping_cart"]') || event.target
                    .matches('[data-icon="add_shopping_cart"]');
                if (hasCartIcon && !cartButton.hasAttribute('disabled')) {
                    event.preventDefault();
                    event.stopPropagation();
                    if (cardContainer.dataset.productKey) {
                        toggleProduct(cardContainer.dataset.productKey);
                    }
                    return;
                }
            }

            const removeBtn = event.target.closest('button[data-remove-id]');
            if (removeBtn) {
                event.preventDefault();
                event.stopPropagation();
                toggleProduct(removeBtn.getAttribute('data-remove-id'));
                return;
            }

            const catBtn = event.target.closest('.category-btn');
            if (catBtn) {
                document.querySelectorAll('.category-btn').forEach((b) => {
                    b.classList.remove('border-primary', 'text-primary');
                    b.classList.add('border-transparent', 'text-on-surface-variant');
                });
                catBtn.classList.add('border-primary', 'text-primary');
                catBtn.classList.remove('border-transparent', 'text-on-surface-variant');
                activeCategory = catBtn.getAttribute('data-category');
                filterAndSearch();
            }
        };

        document.addEventListener('input', (event) => {
            if (event.target && event.target.id === 'search-input') {
                searchQuery = event.target.value.toLowerCase().trim();
                filterAndSearch();
            }
        });

        const bootstrapScript = () => {
            initListeners();
            filterAndSearch();
            updateSelectedUi();
        };

        bootstrapScript();
        document.addEventListener('livewire:navigated', bootstrapScript);
        document.addEventListener('livewire:update', bootstrapScript);
    })();
</script>
