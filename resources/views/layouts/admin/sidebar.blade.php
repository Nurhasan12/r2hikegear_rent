<!-- Side Navigation -->
<aside
    class="fixed inset-y-0 left-0 z-50 w-64 bg-surface-container-lowest border-r border-outline-variant flex flex-col transition-transform duration-300 ease-in-out transform md:relative md:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">
    <div class="p-6 md:p-8 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img alt="R2HikeGear" class="h-8 w-auto" src="{{ asset('r2logo.PNG') }}" />
            {{-- <div class="flex flex-col">
                <span class="font-bold text-lg text-primary leading-tight">Admin</span>
            </div> --}}
        </div>
        <button @click="sidebarOpen = false"
            class="md:hidden p-1.5 hover:bg-surface-container-low rounded-lg text-on-surface-variant flex items-center justify-center"
            aria-label="Close Sidebar">
            <span class="material-symbols-outlined text-xl">close</span>
        </button>
    </div>
    <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
        <a class="flex items-center gap-3 rounded px-4 py-3 group transition-all {{ request()->routeIs('dashboard') ? 'active-nav' : 'text-on-surface-variant hover:bg-surface-container-low' }}"
            href="{{ route('dashboard') }}">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="font-medium text-sm">Dashboard Overview</span>
        </a>
        <a class="flex items-center gap-3 rounded px-4 py-3 group transition-all {{ request()->routeIs('admin.katalog') ? 'active-nav' : 'text-on-surface-variant hover:bg-surface-container-low' }}"
            href="{{ route('admin.katalog') }}">
            <span class="material-symbols-outlined group-hover:text-primary">inventory_2</span>
            <span class="text-sm">Katalog Produk</span>
        </a>
        <a class="flex items-center gap-3 rounded px-4 py-3 group transition-all {{ request()->routeIs('admin.request') ? 'active-nav' : 'text-on-surface-variant hover:bg-surface-container-low' }}"
            href="{{ route('admin.request') }}">
            <span class="material-symbols-outlined group-hover:text-primary">history</span>
            <span class="text-sm">Permintaan Sewa</span>
        </a>
        <a class="flex items-center gap-3 rounded px-4 py-3 group transition-all {{ request()->routeIs('admin.penyewa') ? 'active-nav' : 'text-on-surface-variant hover:bg-surface-container-low' }}"
            href="{{ route('admin.penyewa') }}">
            <span class="material-symbols-outlined group-hover:text-primary">person</span>
            <span class="text-sm">Penyewa</span>
        </a>
        <a class="flex items-center gap-3 rounded px-4 py-3 group transition-all {{ request()->routeIs('admin.keuangan') ? 'active-nav' : 'text-on-surface-variant hover:bg-surface-container-low' }}"
            href="{{ route('admin.keuangan') }}">
            <span class="material-symbols-outlined group-hover:text-primary">account_balance_wallet</span>
            <span class="text-sm">Keuangan &amp; Kas</span>
        </a>
        <a href="{{ route('admin.members.index') }}" class="flex items-center gap-3 rounded px-4 py-2.5 {{ request()->routeIs('admin.members.*') ? 'active-nav' : 'text-on-surface-variant hover:bg-surface-container-low' }}"><span class="material-symbols-outlined">group</span><span class="text-sm">Member</span></a>
        <a href="{{ route('admin.leaderboard') }}" class="flex items-center gap-3 rounded px-4 py-2.5 {{ request()->routeIs('admin.leaderboard') ? 'active-nav' : 'text-on-surface-variant hover:bg-surface-container-low' }}"><span class="material-symbols-outlined">leaderboard</span><span class="text-sm">Leaderboard Member</span></a>
        <a href="{{ route('admin.vouchers') }}" class="flex items-center gap-3 rounded px-4 py-2.5 {{ request()->routeIs('admin.vouchers') ? 'active-nav' : 'text-on-surface-variant hover:bg-surface-container-low' }}"><span class="material-symbols-outlined">confirmation_number</span><span class="text-sm">Voucher Member</span></a>
        <a href="{{ route('admin.point-rules') }}" class="flex items-center gap-3 rounded px-4 py-2.5 {{ request()->routeIs('admin.point-rules') ? 'active-nav' : 'text-on-surface-variant hover:bg-surface-container-low' }}"><span class="material-symbols-outlined">tune</span><span class="text-sm">Aturan Poin</span></a>
        <a href="{{ route('admin.reports.stock') }}" class="flex items-center gap-3 rounded px-4 py-2.5 {{ request()->routeIs('admin.reports.stock') ? 'active-nav' : 'text-on-surface-variant hover:bg-surface-container-low' }}"><span class="material-symbols-outlined">inventory</span><span class="text-sm">Reservasi & Barang Keluar</span></a>
        {{-- <a class="flex items-center gap-3 text-on-surface-variant hover:bg-surface-container-low px-4 py-3 rounded transition-all group"
            href="#">
            <span class="material-symbols-outlined group-hover:text-primary">account_balance_wallet</span>
            <span class="text-sm">Finance &amp; Invoices</span>
        </a>
        <a class="flex items-center gap-3 text-on-surface-variant hover:bg-surface-container-low px-4 py-3 rounded transition-all group"
            href="#">
            <span class="material-symbols-outlined group-hover:text-primary">bar_chart</span>
            <span class="text-sm">Analytic Reports</span>
        </a> --}}
    </nav>
    <div class="p-4 mt-auto space-y-2"> @auth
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
