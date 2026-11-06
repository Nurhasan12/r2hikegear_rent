@php
    $sidebarGroups = [
        ['label' => 'Ringkasan', 'items' => [
            ['route' => 'dashboard', 'match' => 'dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard Overview'],
        ]],
        ['label' => 'Operasional Sewa', 'items' => [
            ['route' => 'admin.katalog', 'match' => 'admin.katalog*', 'icon' => 'inventory_2', 'label' => 'Katalog Produk'],
            ['route' => 'admin.request', 'match' => 'admin.request*', 'icon' => 'assignment', 'label' => 'Permintaan Sewa'],
            ['route' => 'admin.penyewa', 'match' => ['admin.penyewa*', 'admin.rentals.*'], 'icon' => 'person', 'label' => 'Penyewa'],
            ['route' => 'admin.reports.stock', 'match' => 'admin.reports.*', 'icon' => 'inventory', 'label' => 'Reservasi & Barang Keluar'],
            ['route' => 'admin.testimonials', 'match' => 'admin.testimonials*', 'icon' => 'reviews', 'label' => 'Testimoni'],
        ]],
        ['label' => 'Keuangan', 'items' => [
            ['route' => 'admin.keuangan', 'match' => 'admin.keuangan*', 'icon' => 'account_balance_wallet', 'label' => 'Keuangan & Kas'],
        ]],
        ['label' => 'Program Member', 'items' => [
            ['route' => 'admin.members.index', 'match' => 'admin.members.*', 'icon' => 'group', 'label' => 'Member'],
            ['route' => 'admin.leaderboard', 'match' => 'admin.leaderboard', 'icon' => 'leaderboard', 'label' => 'Leaderboard Member'],
            ['route' => 'admin.vouchers', 'match' => 'admin.vouchers*', 'icon' => 'confirmation_number', 'label' => 'Voucher Member'],
            ['route' => 'admin.point-rules', 'match' => 'admin.point-rules*', 'icon' => 'tune', 'label' => 'Aturan Poin'],
        ]],
    ];
@endphp
<aside id="admin-sidebar" x-data="adminLayout" class="admin-sidebar bg-surface-container-lowest border-r border-outline-variant flex flex-col"
    :inert="!sidebarOpen" :aria-hidden="!sidebarOpen">
    <div class="px-5 py-6 flex items-center justify-between gap-3 shrink-0">
        <a href="{{ route('dashboard') }}" wire:navigate.preserve-scroll aria-label="Dashboard R2HikeGear"><img alt="R2HikeGear" class="h-8 w-auto" src="{{ asset('r2logo.PNG') }}" /></a>
        <button type="button" @click="sidebarOpen = false" class="p-2 hover:bg-surface-container-low rounded-xl text-on-surface-variant inline-flex" aria-label="Tutup sidebar" aria-controls="admin-sidebar" :aria-expanded="sidebarOpen">
            <span class="material-symbols-outlined text-xl">left_panel_close</span>
        </button>
    </div>
    <nav class="flex-1 min-h-0 px-3 pb-4 space-y-4 overflow-y-auto" aria-label="Menu admin">
        @foreach($sidebarGroups as $group)
            <section x-data="sidebarGroup('{{ $loop->index }}')">
                <button type="button" @click="toggle()" :aria-expanded="expanded" aria-controls="sidebar-group-{{ $loop->index }}" class="flex w-full items-center justify-between px-3 py-2 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary">
                    <span>{{ $group['label'] }}</span>
                    <span class="material-symbols-outlined text-base transition-transform" :class="{ '-rotate-90': !expanded }">expand_more</span>
                </button>
                <div id="sidebar-group-{{ $loop->index }}" x-show="expanded" class="space-y-1">
                    @foreach($group['items'] as $item)
                        <a href="{{ route($item['route']) }}" wire:navigate.preserve-scroll wire:current="active-nav shadow-sm"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors text-on-surface-variant hover:bg-surface-container-low">
                            <span class="material-symbols-outlined text-xl shrink-0">{{ $item['icon'] }}</span>
                            <span class="text-xs font-medium leading-5">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach
    </nav>
    <div class="p-4 mt-auto space-y-2 shrink-0"> @auth
            <div class="bg-surface-container-low rounded-xl p-4 flex items-center gap-3">
                <img alt="{{ auth()->user()->name }}"
                    class="w-10 h-10 rounded-full border border-outline-variant object-cover"
                    src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=E0E0E0&color=333" />

                <div class="overflow-hidden flex-1">
                    <p class="font-bold text-xs truncate text-on-surface" title="{{ auth()->user()->name }}">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-[10px] text-on-surface-variant truncate" title="{{ auth()->user()->email }}">
                        {{ auth()->user()->email }}
                    </p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit"
                    class="block w-full text-center bg-error-container text-error hover:bg-error hover:text-white py-2 rounded-xl text-xs font-semibold transition-all">
                    Logout
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}"
                class="block w-full text-center bg-accent-tan text-primary py-2.5 rounded-xl font-button text-xs font-semibold hover:bg-white transition-all">
                Login Admin
            </a>
        @endguest
    </div>
</aside>
