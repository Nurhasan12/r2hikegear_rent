@include('pages.admin.dashboard-style')
@php
    $money = fn($value) => 'Rp ' . number_format($value, 0, ',', '.');
    $chartMax = max(1, $financialHistory->max('income'), $financialHistory->max('expenses'));
    $compact = fn($value) => $value >= 1000000
        ? number_format($value / 1000000, 1, ',', '.') . ' jt'
        : ($value >= 1000
            ? number_format($value / 1000, 0, ',', '.') . ' rb'
            : number_format($value, 0, ',', '.'));
    $palette = ['#563e1d', '#a38157', '#cfb48e', '#e7d5bd', '#b6ab98', '#8d8170'];
    $statuses = [
        'completed' => ['Selesai', '#563e1d'],
        'active' => ['Sedang disewa', '#a38157'],
        'booking' => ['Booking', '#cfb48e'],
        'pending' => ['Menunggu', '#e7d5bd'],
        'cancelled' => ['Dibatalkan', '#d4cdc3'],
    ];
    $segments = [];
    $cursor = 0;
    foreach ($statuses as $key => $meta) {
        $next = $cursor + ($monthlyRentalCount ? (($rentalStatusCounts[$key] ?? 0) / $monthlyRentalCount) * 100 : 0);
        $segments[] = $meta[1] . ' ' . $cursor . '% ' . $next . '%';
        $cursor = $next;
    }
@endphp
<div class="overview" x-data="{ showAddModal: false, showHolidayModal: {{ $errors->hasAny(['tgl_mulai', 'tgl_selesai', 'branches', 'branches.*', 'is_active']) || (old('_holiday_form') && $errors->any()) ? 'true' : 'false' }} }">
    <header class="ov-topbar">
        <div class="ov-breadcrumb">
            <button type="button" @click="sidebarOpen = !sidebarOpen"
                class="inline-flex mr-1 p-1.5 rounded-lg hover:bg-surface-container-low"
                aria-label="Buka atau tutup sidebar" aria-controls="admin-sidebar" :aria-expanded="sidebarOpen"><span
                    class="material-symbols-outlined">menu</span></button>
            <span>Admin</span><span class="material-symbols-outlined"
                style="font-size:14px">chevron_right</span><strong>Dashboard Overview</strong>
        </div>
        <div class="ov-topdate"><span class="material-symbols-outlined"
                style="font-size:16px">calendar_today</span>{{ now()->translatedFormat('l, d F Y') }}</div>
    </header>

    <div class="ov-content">
        <div class="ov-heading">
            <div>
                <p class="ov-eyebrow">R2HIKEGEAR • BUSINESS OVERVIEW</p>
                <h1>Semua dalam satu pandangan.</h1>
                <p class="ov-subtitle">Pantau penghasilan, penyewaan, dan kesiapan alat untuk petualangan berikutnya.
                </p>
            </div>
            <div class="ov-actions">
                <button type="button" @click="showHolidayModal = true" class="ov-button"><span
                        class="material-symbols-outlined">event_busy</span>Set Libur</button>
                <a wire:navigate.preserve-scroll href="{{ route('admin.keuangan') }}" class="ov-button"><span
                        class="material-symbols-outlined">account_balance_wallet</span>Lihat keuangan</a>
                <button type="button" @click="showAddModal = true" class="ov-button ov-button-primary"><span
                        class="material-symbols-outlined">add</span>Catat transaksi</button>
            </div>
        </div>

        @if (session('success'))
            <div class="ov-flash" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="ov-flash ov-flash-error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('dashboard') }}" method="GET" x-navigate-get class="ov-period-filter">
            <input type="hidden" name="date" value="{{ $targetDate }}">
            <label for="dashboard-period">Periode ringkasan</label>
            <select id="dashboard-period" name="period" onchange="this.form.requestSubmit()">
                @foreach (['month' => 'Bulan ini', '30' => '30 hari terakhir', 'year' => 'Tahun ini'] as $key => $label)
                    <option value="{{ $key }}" @selected($period === (string) $key)>{{ $label }}</option>
                @endforeach
            </select>
            <noscript><button type="submit" class="ov-button">Terapkan</button></noscript>
            <span>{{ $periodFrom->translatedFormat('d M Y') }} – {{ $periodTo->translatedFormat('d M Y') }}</span>
        </form>

        <section class="ov-metrics ov-dashboard-metrics" aria-label="Ringkasan keuangan">
            <article class="ov-card ov-metric ">
                <div class="ov-metric-top"><span>Total pendapatan</span><span class="ov-icon"><span
                            class="material-symbols-outlined">payments</span></span></div>
                @include('pages.admin.dashboard-metric-amount', ['value' => $totalRevenue])
                <p class="ov-metric-foot">Akumulasi sewa & pemasukan kas</p>
            </article>
            <article class="ov-card ov-metric ov-metric-income">
                <div class="ov-metric-top"><span>Penghasilan periode</span><span class="ov-icon"><span
                            class="material-symbols-outlined">trending_up</span></span></div>
                @include('pages.admin.dashboard-metric-amount', ['value' => $monthlyRevenue])
                <p class="ov-metric-foot">
                    @if ($revenueGrowth !== null)
                        <span
                            class="{{ $revenueGrowth >= 0 ? 'ov-positive' : 'ov-negative' }}">{{ $revenueGrowth >= 0 ? '+' : '' }}{{ number_format($revenueGrowth, 1, ',', '.') }}%</span>
                        vs {{ $previousFrom->format('d/m') }}–{{ $previousTo->format('d/m/Y') }}
                        @else{{ $periodLabel }} • sewa & kas masuk
                    @endif
                </p>
            </article>
            <article class="ov-card ov-metric ov-metric-expense">
                <div class="ov-metric-top"><span>Pengeluaran periode</span><span class="ov-icon"><span
                            class="material-symbols-outlined">receipt_long</span></span></div>
                @include('pages.admin.dashboard-metric-amount', ['value' => $monthlyExpenses])
                <p class="ov-metric-foot">Operasional & pemeliharaan alat</p>
            </article>
            <article class="ov-card ov-metric {{ $monthlyNetBalance < 0 ? 'ov-metric-expense' : 'ov-metric-income' }}">
                <div class="ov-metric-top"><span>Selisih periode</span><span class="ov-icon"><span
                            class="material-symbols-outlined">savings</span></span></div>
                @include('pages.admin.dashboard-metric-amount', ['value' => $monthlyNetBalance])
                <p class="ov-metric-foot">Penghasilan dikurangi pengeluaran</p>
            </article>
            @include('pages.admin.dashboard-loyalty')
        </section>

        <div class="ov-layout">
            <div class="ov-stack">
                <section class="ov-card">
                    <div class="ov-cardhead">
                        <div>
                            <h2>Ringkasan penghasilan</h2>
                            <p class="ov-caption">Penghasilan & pengeluaran periode pilihan</p>
                        </div><span class="ov-tag">{{ $periodLabel }}</span>
                    </div>
                    <div class="ov-finance-top">
                        <div>
                            <p class="ov-large ov-revenue-amount">{{ $money($monthlyRevenue) }}</p>
                            <p class="ov-caption">Penghasilan · {{ $periodLabel }}</p>
                        </div>
                        <div class="ov-legend"><span><i class="ov-dot"
                                    style="background:#563e1d"></i>Penghasilan</span><span><i class="ov-dot"
                                    style="background:#cfb48e"></i>Pengeluaran</span></div>
                    </div>
                    <svg class="ov-chart" viewBox="0 0 680 245" role="img"
                        aria-label="Grafik penghasilan dan pengeluaran {{ $periodLabel }}">
                        @for ($tick = 0; $tick <= 4; $tick++)
                            <line x1="60" x2="666" y1="{{ 195 - $tick * 40 }}"
                                y2="{{ 195 - $tick * 40 }}" stroke="#eee6de" stroke-dasharray="3 5" />
                            <text x="49" y="{{ 199 - $tick * 40 }}"
                                text-anchor="end">{{ $compact(($chartMax * $tick) / 4) }}</text>
                        @endfor
                        @foreach ($financialHistory as $month)
                            @php
                                $step = 606 / max(1, $financialHistory->count());
                                $barWidth = min(25, $step * 0.32);
                                $barGap = min(5, $step * 0.08);
                                $x = 60 + $loop->index * $step + ($step - 2 * $barWidth - $barGap) / 2;
                            @endphp
                            <g class="ov-bar" tabindex="0" role="img"
                                aria-label="{{ $month['period'] }}: penghasilan {{ $money($month['income']) }}, pengeluaran {{ $money($month['expenses']) }}">
                                <title>{{ $month['period'] }} — Penghasilan {{ $money($month['income']) }} •
                                    Pengeluaran {{ $money($month['expenses']) }}</title>
                                <rect x="{{ $x }}" y="35" width="{{ $barWidth }}" height="160"
                                    rx="5" fill="#faf7f3" />
                                <rect x="{{ $x }}" y="{{ 195 - ($month['income'] / $chartMax) * 160 }}"
                                    width="{{ $barWidth }}" height="{{ ($month['income'] / $chartMax) * 160 }}"
                                    rx="5" fill="#563e1d" />
                                <rect x="{{ $x + $barWidth + $barGap }}"
                                    y="{{ 195 - ($month['expenses'] / $chartMax) * 160 }}"
                                    width="{{ $barWidth }}"
                                    height="{{ ($month['expenses'] / $chartMax) * 160 }}" rx="5"
                                    fill="#cfb48e" />
                            </g>
                            @if ($loop->first || $loop->last || $loop->index % max(1, (int) ceil($financialHistory->count() / 6)) === 0)
                                <text x="{{ 60 + ($loop->index + 0.5) * $step }}" y="220"
                                    text-anchor="middle">{{ $month['label'] }}</text>
                            @endif
                        @endforeach
                    </svg>
                    @if ($financialHistory->sum('income') == 0 && $financialHistory->sum('expenses') == 0)
                        <p class="ov-caption">Belum ada penghasilan atau pengeluaran dalam periode ini.</p>
                    @endif
                    <div class="ov-finance-foot">
                        <div><span>Penghasilan
                                periode</span><strong>{{ $money($financialHistory->sum('income')) }}</strong></div>
                        <div><span>Pengeluaran
                                periode</span><strong>{{ $money($financialHistory->sum('expenses')) }}</strong></div>
                        <div><span>Selisih
                                periode</span><strong>{{ $money($financialHistory->sum('income') - $financialHistory->sum('expenses')) }}</strong>
                        </div>
                    </div>
                    <p class="ov-caption" style="margin-top:14px">Sewa aktif/selesai berdasarkan tanggal sewa +
                        pemasukan kas manual. Periode hingga hari ini.</p>
                </section>

                <div class="ov-pair">
                    <section class="ov-card">
                        <div class="ov-cardhead">
                            <div>
                                <h2>Alat paling sering disewa</h2>
                                <p class="ov-caption">Top 5 peralatan • {{ $periodLabel }}</p>
                            </div><span class="ov-icon"><span
                                    class="material-symbols-outlined">bar_chart</span></span>
                        </div>
                        @forelse($topEquipment as $item)
                            <div class="ov-rank"><span
                                    class="ov-rank-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="ov-rank-body">
                                    <div class="ov-row"><span class="ov-item-name"
                                            title="{{ $item['nama'] }}">{{ $item['nama'] }}</span><span
                                            class="ov-item-value">{{ $item['total_kali_disewa'] }} kali</span></div>
                                    <div class="ov-track" role="img"
                                        aria-label="{{ $item['nama'] }}: {{ $item['total_kali_disewa'] }} transaksi, {{ $item['total_unit_disewa'] }} unit">
                                        <span
                                            style="width:{{ ($item['total_kali_disewa'] / max(1, $topEquipment->max('total_kali_disewa'))) * 100 }}%;background:{{ $palette[$loop->index] }}"></span>
                                    </div>
                                    <p class="ov-caption">{{ $item['katalog'] }} · {{ $item['total_unit_disewa'] }}
                                        unit</p>
                                </div>
                            </div>
                        @empty<div class="ov-empty">Belum ada alat yang disewa pada periode ini.<br>Peringkat akan
                                muncul
                                saat sewa aktif.</div>
                        @endforelse
                        <p class="ov-caption" style="margin-top:18px">Berdasarkan jumlah transaksi aktif & selesai.
                        </p>
                    </section>
                    <section class="ov-card">
                        <div class="ov-cardhead">
                            <div>
                                <h2>Komposisi penyewaan</h2>
                                <p class="ov-caption">Tanggal mulai sewa · {{ $periodLabel }}</p>
                            </div>
                        </div>
                        <div class="ov-donut" role="img"
                            aria-label="{{ $monthlyRentalCount }} transaksi dalam periode pilihan; rincian status di bawah"
                            style="background:{{ $monthlyRentalCount ? 'conic-gradient(' . implode(', ', $segments) . ')' : '#f3eee7' }}">
                            <div class="ov-donut-center"><strong>{{ $monthlyRentalCount }}</strong><span>Total
                                    transaksi</span></div>
                        </div>
                        <div class="ov-status-list">
                            @foreach ($statuses as $key => $meta)
                                <div><i class="ov-dot"
                                        style="background:{{ $meta[1] }}"></i>{{ $meta[0] }}<strong>{{ $rentalStatusCounts[$key] ?? 0 }}</strong>
                                </div>
                            @endforeach
                        </div>
                        @if (!$monthlyRentalCount)
                            <p class="ov-caption" style="text-align:center;margin-top:15px">Belum ada transaksi dalam
                                periode ini.</p>
                        @endif
                    </section>
                </div>

                @include('partials.daily-trend')

                @include('pages.admin.dashboard-discounts')

                <section class="ov-card">
                    <div class="ov-cardhead">
                        <div>
                            <h2>Ketersediaan per kategori</h2>
                            <p class="ov-caption">Kesiapan inventaris untuk
                                {{ \Carbon\Carbon::parse($targetDate)->translatedFormat('d F Y') }}</p>
                        </div><a wire:navigate.preserve-scroll href="{{ route('admin.katalog') }}"
                            class="ov-link">Kelola alat<span
                                class="material-symbols-outlined">arrow_forward</span></a>
                    </div>
                    @forelse($inventoryStats as $stat)
                        @php($ready = max(0, $stat['total'] - $stat['rented']))
                        <div class="ov-inventory-row">
                            <div class="ov-row"><span class="ov-item-name">{{ $stat['nama'] }}</span><span
                                    class="ov-item-value">{{ $ready }} <span
                                        style="font-weight:400;color:var(--muted)">/ {{ $stat['total'] }}
                                        siap</span></span></div>
                            <div class="ov-track" role="img"
                                aria-label="{{ $stat['nama'] }}: {{ $ready }} dari {{ $stat['total'] }} unit tersedia">
                                <span
                                    style="width:{{ $stat['total'] > 0 ? min(100, ($ready / $stat['total']) * 100) : 0 }}%;background:{{ $palette[$loop->index % count($palette)] }}"></span>
                            </div>
                        </div>
                    @empty<div class="ov-empty">Belum ada kategori peralatan.</div>
                    @endforelse
                    <div class="ov-inventory-total">{{ $availableStock }} unit tersedia dari {{ $totalproductStock }}
                        total unit. Alokasi sewa, cuci, perbaikan, dan pemeriksaan memengaruhi ketersediaan.</div>
                </section>

                <details class="ov-card ov-details">
                    <summary><span>Rincian pemakaian & omzet peralatan</span><span
                            class="material-symbols-outlined ov-expand">expand_more</span></summary>
                    <div class="ov-details-content">@include('pages.admin.dashboard-equipment')</div>
                </details>

            </div>

            <aside class="ov-stack ov-aside">
                <section class="ov-card">
                    <div class="ov-operational ov-card" style="margin:-1px -1px 0;box-shadow:none">
                        <div class="ov-cardhead">
                            <div>
                                <h2>Aktivitas operasional</h2>
                                <p class="ov-caption">Siap untuk perjalanan berikutnya</p>
                            </div><span class="ov-live">Live</span>
                        </div>
                        <p class="ov-large">{{ $activeCount }}<span
                                style="font-size:12px;font-weight:400;letter-spacing:0;color:#e4cdb0"> sewa
                                aktif</span></p>
                        <div class="ov-opstats">
                            <div><strong>{{ $availableStock }}</strong><span>Unit siap disewa</span></div>
                            <div><strong>{{ $rentedOnDate }}</strong><span>Unit dialokasikan</span></div>
                        </div>
                        <form x-navigate-get action="{{ route('dashboard') }}" method="GET"><input type="hidden"
                                name="period" value="{{ $period }}"><label for="stock-date"
                                class="ov-caption" style="display:block;margin-bottom:7px">Lihat
                                stok per tanggal</label><input type="date" id="stock-date" name="date"
                                value="{{ $targetDate }}" onchange="this.form.submit()"
                                style="width:100%;background:#ffffff12;border:1px solid #ffffff35;border-radius:7px;padding:8px 10px;color:#fff;font-size:11px;color-scheme:dark;position:relative;z-index:1"><noscript><button
                                    class="ov-button" style="margin-top:8px">Tampilkan stok</button></noscript></form>
                    </div>
                    <div class="ov-quick"><a wire:navigate.preserve-scroll href="{{ route('admin.request') }}"><span
                                class="ov-icon"><span
                                    class="material-symbols-outlined">add_shopping_cart</span></span>Permintaan</a><a
                            wire:navigate.preserve-scroll href="{{ route('admin.penyewa') }}"><span
                                class="ov-icon"><span
                                    class="material-symbols-outlined">hiking</span></span>Penyewa</a><a
                            wire:navigate.preserve-scroll href="{{ route('admin.katalog') }}"><span
                                class="ov-icon"><span
                                    class="material-symbols-outlined">inventory_2</span></span>Peralatan</a><a
                            wire:navigate.preserve-scroll href="{{ route('admin.members.index') }}"><span
                                class="ov-icon"><span class="material-symbols-outlined">group</span></span>Member</a>
                    </div>
                </section>

                <section class="ov-card">
                    <div class="ov-cardhead" style="margin-bottom:4px">
                        <div>
                            <h2>Perlu perhatian</h2>
                            <p class="ov-caption">Tindak lanjut operasional hari ini</p>
                        </div><span class="material-symbols-outlined"
                            style="font-size:19px;color:#a38157">notifications_active</span>
                    </div>
                    @foreach ([['pending_actions', 'Permintaan menunggu', $newRequestsCount, route('admin.request')], ['assignment_return', 'Kembali hari ini', $dueTodayCount, route('admin.penyewa')], ['schedule', 'Lewat tanggal kembali', $unreturnedCount, route('admin.reports.stock')], ['inventory', 'Produk stok ≤ 2 unit', $criticalCount, route('admin.katalog')], ['loyalty', 'Pengajuan penukaran poin', $pendingRedemptionCount, route('admin.members.index')]] as [$icon, $label, $count, $url])
                        <a wire:navigate.preserve-scroll class="ov-alert" href="{{ $url }}"><span
                                class="material-symbols-outlined"
                                style="font-size:18px;color:#a38157">{{ $icon }}</span><span
                                class="ov-alert-text">{{ $label }}</span><strong>{{ $count }}</strong><span
                                class="material-symbols-outlined">chevron_right</span></a>
                    @endforeach
                </section>

                <section class="ov-card">
                    <div class="ov-cardhead">
                        <div>
                            <h2>Analisis pengeluaran</h2>
                            <p class="ov-caption">{{ $periodLabel }} • per kategori</p>
                        </div><span class="ov-icon"><span class="material-symbols-outlined">donut_small</span></span>
                    </div>
                    <p class="ov-expense-total">{{ $money($monthlyExpenses) }}</p>
                    <div class="ov-expense-strip" role="img" aria-label="Komposisi pengeluaran per kategori">
                        @foreach ($expenseBreakdown as $expense)
                            <span
                                style="width:{{ $monthlyExpenses > 0 ? ($expense->total / $monthlyExpenses) * 100 : 0 }}%;background:{{ $palette[$loop->index % count($palette)] }}"
                                title="{{ $expense->kategori }}: {{ $money($expense->total) }}"></span>
                        @endforeach
                    </div>
                    @forelse($expenseBreakdown as $expense)
                        <div class="ov-expense-row"><span><i class="ov-dot"
                                    style="background:{{ $palette[$loop->index % count($palette)] }}"></i>{{ $expense->kategori }}</span><strong
                                title="{{ $money($expense->total) }}">{{ $monthlyExpenses > 0 ? round(($expense->total / $monthlyExpenses) * 100) : 0 }}%
                                <span style="color:var(--muted);font-weight:400">·
                                {{ $money($expense->total) }}</span></strong></div>@empty<p class="ov-caption">
                            Belum ada pengeluaran tercatat dalam periode ini.</p>
                    @endforelse
                    <a wire:navigate.preserve-scroll class="ov-link" style="margin-top:12px"
                        href="{{ route('admin.keuangan') }}">Lihat rincian keuangan<span
                            class="material-symbols-outlined">arrow_forward</span></a>
                </section>

                <section class="ov-card">
                    <div class="ov-cardhead" style="margin-bottom:5px">
                        <div>
                            <h2>Penyewaan terbaru</h2>
                            <p class="ov-caption">5 transaksi terakhir</p>
                        </div><a wire:navigate.preserve-scroll href="{{ route('admin.penyewa') }}" class="ov-link"
                            aria-label="Lihat semua penyewaan"><span
                                class="material-symbols-outlined">arrow_outward</span></a>
                    </div>
                    @forelse($recentOrders as $order)
                        @php($statusMeta = $statuses[$order->status] ?? [$order->status, '#8d8170'])
                        <a wire:navigate.preserve-scroll class="ov-order"
                            href="{{ route('admin.rentals.show', $order) }}">
                            <div class="ov-avatar">{{ mb_strtoupper(mb_substr($order->nama_penyewa, 0, 2)) }}</div>
                            <div class="ov-order-body">
                                <div class="ov-row"><span class="ov-item-name"
                                        title="{{ $order->nama_penyewa }}">{{ $order->nama_penyewa }}</span><strong
                                        class="ov-item-value">{{ $money($order->total_harga) }}</strong></div>
                                <div class="ov-order-meta"><span>{{ $order->kode_sewa }} ·
                                        {{ $order->tgl_sewa->format('d M') }}</span><span
                                        class="ov-badge">{{ $statusMeta[0] }}</span></div>
                            </div>
                        </a>
                    @empty<div class="ov-empty" style="margin-top:15px">Belum ada penyewaan.<br>Transaksi terbaru
                            akan tampil di sini.</div>
                    @endforelse
                </section>

                <section class="ov-card" style="background:#f5ede3">
                    <div class="ov-row"><span class="ov-icon" style="background:#eadcc8"><span
                                class="material-symbols-outlined">groups</span></span><span class="ov-tag"
                            style="border-color:#e5d7c5">Komunitas R2</span></div>
                    <p style="font-size:30px;letter-spacing:-1px;font-weight:600;color:var(--ink);margin-top:15px">
                        {{ $memberCount }}<span
                            style="font-size:11px;letter-spacing:0;font-weight:400;color:var(--muted)"> member
                            terdaftar</span></p>
                    <p class="ov-caption" style="margin-bottom:14px">Kenali pelanggan yang kembali untuk petualangan
                        berikutnya.</p><a wire:navigate.preserve-scroll href="{{ route('admin.leaderboard') }}"
                        class="ov-link">Lihat leaderboard member<span
                            class="material-symbols-outlined">arrow_forward</span></a>
                </section>
            </aside>
        </div>
        <p class="ov-footer-note"><span class="material-symbols-outlined">info</span>Ringkasan mengikuti periode
            pilihan. Total pendapatan mencakup akumulasi sejak awal. Filter tren harian dan tanggal stok berlaku pada
            panel masing-masing.</p>
    </div>
    <div x-show="showHolidayModal" x-cloak x-trap.inert.noscroll="showHolidayModal"
        @keydown.escape.window="showHolidayModal = false" role="dialog" aria-modal="true"
        aria-labelledby="holiday-modal-title" aria-describedby="holiday-modal-description"
        class="ov-holiday-modal" style="display:none">
        <div class="ov-holiday-backdrop" x-show="showHolidayModal" x-transition.opacity @click="showHolidayModal = false"></div>
        <div class="ov-holiday-position">
            <div class="ov-holiday-panel" x-show="showHolidayModal" x-transition>
                <div class="ov-holiday-header">
                    <span class="ov-holiday-symbol"><span class="material-symbols-outlined">event_busy</span></span>
                    <div>
                        <p class="ov-eyebrow">JADWAL OPERASIONAL</p>
                        <h2 id="holiday-modal-title">Set libur cabang</h2>
                        <p id="holiday-modal-description">Atur waktu istirahat, siapkan petualangan berikutnya.</p>
                    </div>
                    <button type="button" @click="showHolidayModal = false" aria-label="Tutup pengaturan libur" class="ov-holiday-close"><span class="material-symbols-outlined">close</span></button>
                </div>
                @include('pages.admin.dashboard-holiday')
            </div>
        </div>
    </div>
    @include('pages.admin.dashboard-transaction')
</div>
