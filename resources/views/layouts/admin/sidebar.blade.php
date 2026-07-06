<!-- Side Navigation -->
<aside class="h-screen w-64 bg-surface-container-lowest border-r border-outline-variant flex flex-col z-50">
    <div class="p-8 flex items-center gap-3">
        <img alt="R2HikeGear" class="h-8 w-auto"
            src="https://lh3.googleusercontent.com/aida/AP1WRLvcgXald1wceO8RrpAy8F77pGmbVdQPMVnMO74OrQDuPl27JeKnwwpK9jtI27bhiYHa5zT69fHsDqz8iJbIvyr6D59SBLDyOqRqArj-vSKep_K4g9YZkJoTaS10B0LP-KR-o8AxaH_u2uQwy8JLx5pkEg2hFnzgm1MJRilPzDwmF-TFqWvZH2q95sRZm5urhimVeKpdaW82OHpCzMk_agshxQbCKqtOaxOnA4kGOguSfPA1xzoH5g8Zog" />
        <div class="flex flex-col">
            <span class="font-bold text-lg text-primary leading-tight">R2Admin</span>
            <span class="text-[10px] uppercase tracking-widest font-semibold text-on-surface-variant/60">Alpine
                Minimalist</span>
        </div>
    </div>
    <nav class="flex-1 px-4 space-y-1">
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
    <div class="p-4 mt-auto">
        <div class="bg-surface-container-low rounded-xl p-4 flex items-center gap-3">
            <img alt="Admin" class="w-10 h-10 rounded-full border border-outline-variant"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAGNrf4K3kBvh-AvGMpcaYrun31ZU4vR5ifHEPp4s91McE54kZ81C4EijETBNKxq5fhYbfZRqfyH1ZUelKGPynyCn6XD2Kl2G20dJF0SaoQll-ldg5ETQ1aODickKT0eMieegMmbUplmaUStURb8yItRryVkax65WdfsT0FuCFjpifFa_6LLkGuv8sby9E5HKsoaFlzbasm6z2Eay4wJcPKvzQCJlZhlTBYQcVmIsldLULT_XYQ_dsc" />
            <div class="overflow-hidden">
                <p class="font-bold text-xs truncate">Administrator</p>
                <p class="text-[10px] text-on-surface-variant truncate">admin@r2hikegear.com</p>
            </div>
            <button class="ml-auto text-on-surface-variant hover:text-primary">
                <span class="material-symbols-outlined text-lg">settings</span>
            </button>
        </div>
    </div>
</aside>
