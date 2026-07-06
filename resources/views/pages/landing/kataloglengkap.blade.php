<!-- Hero & Search Section -->
<section class="px-margin-desktop max-w-container-max mx-auto py-stack-lg">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-stack-md">
        <div class="space-y-2">
            <span class="font-label-caps text-label-caps text-secondary uppercase">Explore Premium Gear</span>
            <h1 class="font-headline-xl text-headline-xl text-on-surface">Katalog Peralatan</h1>
        </div>
        <div class="w-full md:w-96 relative">
            <input id="search-input"
                class="w-full bg-surface-container-low border-b border-outline focus:border-primary transition-all outline-none py-3 pl-4 pr-12 text-body-md"
                placeholder="Cari perlengkapan..." type="text" />
            <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant"
                data-icon="search">search</span>
        </div>
    </div>
</section>

<!-- Date Filter Section -->
<section class="px-margin-desktop max-w-container-max mx-auto mb-6">
    <div class="bg-surface-container-low p-4 rounded-xl border border-outline-variant/30 flex flex-col md:flex-row md:items-center gap-4">
        <div class="flex items-center gap-2 text-primary">
            <span class="material-symbols-outlined text-lg">event_note</span>
            <span class="font-semibold text-xs md:text-sm">Filter Ketersediaan Tanggal:</span>
        </div>
        <form action="{{ route('katalog.lengkap') }}" method="GET" class="flex-grow grid grid-cols-1 sm:grid-cols-2 md:flex md:items-center gap-3">
            <div class="flex-grow flex items-center bg-white border border-outline rounded-md px-3 py-1.5 gap-2">
                <span class="text-[11px] text-neutral-400 font-medium uppercase whitespace-nowrap">Mulai:</span>
                <input type="date" name="start_date" value="{{ $startDate }}" onchange="this.form.submit()"
                    class="border-none bg-transparent p-0 text-xs text-neutral-800 font-semibold focus:ring-0 cursor-pointer w-full" />
            </div>
            <div class="flex-grow flex items-center bg-white border border-outline rounded-md px-3 py-1.5 gap-2">
                <span class="text-[11px] text-neutral-400 font-medium uppercase whitespace-nowrap">Selesai:</span>
                <input type="date" name="end_date" value="{{ $endDate }}" onchange="this.form.submit()"
                    class="border-none bg-transparent p-0 text-xs text-neutral-800 font-semibold focus:ring-0 cursor-pointer w-full" />
            </div>
            <button type="submit" class="bg-primary text-white text-xs font-semibold px-4 py-2 rounded hover:bg-primary-container transition-all">
                Cek Stok
            </button>
        </form>
    </div>
</section>

<!-- Category Filter -->
<section class="px-margin-desktop max-w-container-max mx-auto mb-stack-md overflow-x-auto no-scrollbar">
    <div class="flex gap-stack-md border-b border-outline-variant w-max md:w-full" id="category-filters">
        <button data-category="All"
            class="pb-3 px-2 font-button text-button transition-all border-b-2 border-primary text-primary category-btn">Semua</button>
        @foreach($katalogs as $cat)
        <button data-category="{{ $cat->nama }}"
            class="pb-3 px-2 font-button text-button transition-all border-b-2 border-transparent text-on-surface-variant hover:text-primary category-btn">{{ $cat->nama }}</button>
        @endforeach
    </div>
</section>

<!-- Product Grid -->
<section class="px-margin-desktop max-w-container-max mx-auto pb-stack-lg">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
        @forelse($products as $product)
        <!-- Product Card -->
        <div class="group flex flex-col bg-surface-container-low p-4 rounded hover:bg-surface-container-high transition-all duration-300 cursor-pointer"
            data-catalog-item data-product-key="{{ $product->id }}" data-category="{{ $product->katalog->nama }}" data-title="{{ $product->nama }}" data-desc="{{ $product->deskripsi }}" role="button" tabindex="0">
            <div class="relative aspect-square overflow-hidden mb-stack-sm bg-white rounded-sm flex items-center justify-center p-4">
                <img class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"
                    src="{{ $product->image }}" alt="{{ $product->nama }}" />
                @if($product->stock_tersedia > 0)
                    <div class="absolute top-2 left-2 px-2 py-1 bg-white/80 backdrop-blur rounded-sm text-[10px] font-bold uppercase tracking-wider text-green-700">
                        Tersedia ({{ $product->stock_tersedia }})</div>
                @else
                    <div class="absolute top-2 left-2 px-2 py-1 bg-surface-container-highest/80 backdrop-blur rounded-sm text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">
                        Habis</div>
                @endif
            </div>
            <div class="flex flex-col gap-1 {{ $product->stock_tersedia > 0 ? '' : 'opacity-80' }}">
                <h3 class="font-headline-md text-[18px] text-on-surface leading-tight">{{ $product->nama }}</h3>
                <p class="text-on-surface-variant text-sm font-light truncate">{{ $product->deskripsi }}</p>
                <div class="flex items-center justify-between mt-4">
                    <div>
                        <span class="font-label-caps text-secondary text-[10px] block">RENTAL PRICE</span>
                        <span class="font-semibold text-primary">Rp {{ number_format($product->harga_sewa, 0, ',', '.') }} <span
                                class="text-xs font-light text-on-surface-variant">/ hari</span></span>
                    </div>
                    @if($product->stock_tersedia > 0)
                        <button class="p-2 border border-outline-variant hover:bg-primary hover:text-white transition-colors rounded-sm">
                            <span class="material-symbols-outlined text-[20px]" data-icon="add_shopping_cart">add_shopping_cart</span>
                        </button>
                    @else
                        <button class="p-2 border border-outline-variant text-outline-variant cursor-not-allowed rounded-sm" disabled>
                            <span class="material-symbols-outlined text-[20px]" data-icon="block">block</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <p class="text-sm text-on-surface-variant text-center col-span-4 py-8">Belum ada perlengkapan di katalog.</p>
        @endforelse
    </div>
</section>

<!-- Bottom Floating Selection Bar -->
<div id="selected-product-float"
    class="fixed bottom-5 left-1/2 z-50 hidden w-[calc(100%-1.5rem)] max-w-container-max -translate-x-1/2 rounded-[2rem] border border-white/20 bg-white/15 px-4 py-4 shadow-2xl backdrop-blur-xl md:px-6 md:py-5">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-center gap-4 min-w-0">
            <div class="w-16 h-16 rounded-2xl overflow-hidden bg-white border border-white/30 flex-shrink-0">
                <img id="selected-product-image" class="w-full h-full object-cover" alt="Produk terpilih"
                    src="" />
            </div>
            <div class="min-w-0">
                <p id="selected-product-category"
                    class="font-label-caps text-[10px] uppercase tracking-[0.2em] text-accent-tan mb-1"></p>
                <h3 id="selected-product-title" class="font-headline-md text-[18px] text-white truncate">Pilih beberapa produk</h3>
                <p id="selected-product-subtitle" class="text-white/75 font-body-md truncate">Klik kartu produk untuk menambah atau menghapus dari daftar pilihan.</p>
            </div>
        </div>
        <div class="flex flex-col gap-3 md:flex-row md:items-center">
            <div class="flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2">
                <span class="text-[10px] uppercase tracking-[0.2em] text-white/60">Dipilih</span>
                <span id="selected-product-count"
                    class="font-headline-md text-[18px] text-white leading-none">0</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden text-right md:block min-w-0 max-w-[28rem]">
                    <p id="selected-product-price" class="font-headline-md text-[18px] text-white"></p>
                    <div id="selected-product-list" class="mt-2 flex flex-wrap justify-end gap-2 text-right"></div>
                </div>
                <a id="selected-product-book-button" wire:navigate
                    class="inline-flex items-center justify-center gap-3 rounded-full bg-accent-tan px-6 py-4 font-button text-button text-primary pointer-events-none opacity-50 transition-all cursor-pointer"
                    href="#">
                    <span class="material-symbols-outlined">shopping_bag</span>
                    Pesan Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    (() => {
        const products = {
            @foreach($products as $product)
            '{{ $product->id }}': {
                id: {{ $product->id }},
                title: '{{ addslashes($product->nama) }}',
                subtitle: '{{ addslashes($product->deskripsi) }}',
                price: 'Rp {{ number_format($product->harga_sewa, 0, ',', '.') }}',
                raw_price: {{ $product->harga_sewa }},
                category: '{{ $product->katalog->nama }}',
                image: '{{ $product->image }}',
                stock_tersedia: {{ $product->stock_tersedia }}
            },
            @endforeach
        };

        const cards = document.querySelectorAll('[data-catalog-item]');
        const floatBar = document.getElementById('selected-product-float');
        const imageElement = document.getElementById('selected-product-image');
        const categoryElement = document.getElementById('selected-product-category');
        const titleElement = document.getElementById('selected-product-title');
        const subtitleElement = document.getElementById('selected-product-subtitle');
        const countElement = document.getElementById('selected-product-count');
        const priceElement = document.getElementById('selected-product-price');
        const listElement = document.getElementById('selected-product-list');
        const bookButton = document.getElementById('selected-product-book-button');
        const selectedProducts = [];

        // Client-side search and category filtering
        const categoryButtons = document.querySelectorAll('.category-btn');
        let activeCategory = 'All';
        let searchQuery = '';

        const filterAndSearch = () => {
            cards.forEach((card) => {
                const cardCategory = card.getAttribute('data-category');
                const cardTitle = card.getAttribute('data-title').toLowerCase();
                const cardDesc = card.getAttribute('data-desc').toLowerCase();
                
                const matchesCategory = activeCategory === 'All' || cardCategory === activeCategory;
                const matchesSearch = cardTitle.includes(searchQuery) || cardDesc.includes(searchQuery);
                
                if (matchesCategory && matchesSearch) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        };

        categoryButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                categoryButtons.forEach((b) => {
                    b.classList.remove('border-primary', 'text-primary');
                    b.classList.add('border-transparent', 'text-on-surface-variant');
                });
                btn.classList.add('border-primary', 'text-primary');
                btn.classList.remove('border-transparent', 'text-on-surface-variant');
                
                activeCategory = btn.getAttribute('data-category');
                filterAndSearch();
            });
        });

        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                searchQuery = e.target.value.toLowerCase().trim();
                filterAndSearch();
            });
        }

        // Selection items functionality
        const updateSelectedUi = () => {
            countElement.textContent = String(selectedProducts.length);
            priceElement.textContent = selectedProducts.length ?
                `${selectedProducts.length} produk terpilih` :
                'Belum ada produk dipilih';

            listElement.innerHTML = '';

            if (!selectedProducts.length) {
                titleElement.textContent = 'Pilih beberapa produk';
                subtitleElement.textContent =
                    'Klik kartu produk untuk menambah atau menghapus dari daftar pilihan.';
                bookButton.href = '#';
                bookButton.classList.add('pointer-events-none', 'opacity-50');
                floatBar.classList.add('hidden');
                return;
            }

            const firstProduct = selectedProducts[0];
            titleElement.textContent = `${selectedProducts.length} produk dipilih`;
            subtitleElement.textContent = 'Daftar pilihan ada di bawah tombol ini.';
            imageElement.src = firstProduct.image;
            imageElement.alt = firstProduct.title;
            categoryElement.textContent = firstProduct.category;

            selectedProducts.forEach((product) => {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.dataset.productKey = product.id;
                chip.className =
                    'inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-2 text-left text-white transition-colors hover:bg-white/20';
                chip.innerHTML = `
                    <span class="text-[10px] uppercase tracking-[0.2em] text-white/60">${product.category}</span>
                    <span class="max-w-40 truncate font-body-md text-sm">${product.title}</span>
                    <span class="material-symbols-outlined text-[18px] text-white/70">close</span>
                `;
                chip.addEventListener('click', (e) => {
                    e.stopPropagation();
                    toggleProduct(product.id);
                });
                listElement.appendChild(chip);
            });

            // Pass ID and qty to the form page
            const itemsParams = selectedProducts.map(({ id }) => ({
                id: id,
                qty: 1
            }));
            const params = new URLSearchParams();
            params.set('items', JSON.stringify(itemsParams));
            bookButton.href = `{{ route('form.pesan') }}?${params.toString()}&start_date={{ $startDate }}&end_date={{ $endDate }}`;
            bookButton.classList.remove('pointer-events-none', 'opacity-50');
        };

        const toggleProduct = (productKey) => {
            const product = products[productKey];
            if (!product || product.stock_tersedia <= 0) {
                return;
            }

            const existingIndex = selectedProducts.findIndex((item) => item.id === parseInt(productKey));

            if (existingIndex === -1) {
                selectedProducts.push(product);
            } else {
                selectedProducts.splice(existingIndex, 1);
            }

            floatBar.classList.remove('hidden');
            updateSelectedUi();

            cards.forEach((card) => {
                const isSelected = selectedProducts.some((item) => String(item.id) === String(card.dataset.productKey));
                card.classList.toggle('ring-2', isSelected);
                card.classList.toggle('ring-accent-tan', isSelected);
                card.classList.toggle('ring-offset-2', isSelected);
                card.classList.toggle('ring-offset-background', isSelected);
            });
        };

        updateSelectedUi();

        cards.forEach((card) => {
            const productKey = card.dataset.productKey;
            card.addEventListener('click', () => toggleProduct(productKey));
            card.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    toggleProduct(productKey);
                }
            });
        });
    })();
</script>
