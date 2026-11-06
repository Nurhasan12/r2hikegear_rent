@extends('layouts.admin')

@section('content')
@include('pages.admin.dashboard-style')
@include('pages.admin.katalog.style')
@include('pages.admin.keuangan.style')
@php
    $monthLabel = $periodLabel;
    $reportView = in_array(request('view'), ['overview','statement','books','cash'], true) ? request('view') : 'overview';
    $money = fn ($value) => 'Rp '.number_format($value, fmod((float) $value, 1) != 0 ? 2 : 0, ',', '.');
    $compact = fn ($value) => $value >= 1000000 ? number_format($value / 1000000, 1, ',', '.').' jt' : ($value >= 1000 ? number_format($value / 1000, 1, ',', '.').' rb' : number_format($value, 0, ',', '.'));
    $chartMax = max(4, $dailyHistory->max('income'), $dailyHistory->max('expenses'));
    $plotStart = $dailyHistory->count() === 1 ? 372 : 62;
    $plotEnd = $dailyHistory->count() === 1 ? 372 : 682;
    $position = fn ($row, $index, $metric) => ($dailyHistory->count() === 1 ? 372 : 62 + $index * 620 / ($dailyHistory->count() - 1)).','. (190 - $row[$metric] / $chartMax * 145);
    $incomePath = $dailyHistory->map(fn ($row,$index) => ($index ? 'L' : 'M').$position($row,$index,'income'))->implode(' ');
    $expensePath = $dailyHistory->map(fn ($row,$index) => ($index ? 'L' : 'M').$position($row,$index,'expenses'))->implode(' ');
    $palette = ['#dc2626','#f87171','#b91c1c','#fca5a5','#ef4444','#fecaca'];
    $cursor = 0;
    $expenseSegments = [];
    foreach ($expenseBreakdown as $index => $expense) {
        $end = $cursor + ($totalPengeluaranBulanIni > 0 ? $expense->total / $totalPengeluaranBulanIni * 100 : 0);
        $expenseSegments[] = $palette[$index % count($palette)].' '.$cursor.'% '.$end.'%';
        $cursor = $end;
    }
    $rentalShare = $totalPemasukanBulanIni > 0 ? round($sewaIncomeBulanIni / $totalPemasukanBulanIni * 100) : 0;
    $manualShare = $totalPemasukanBulanIni > 0 ? round($manualIncomeBulanIni / $totalPemasukanBulanIni * 100) : 0;
    $addForm = ['tanggal' => old('tanggal', today()->toDateString()), 'jenis' => old('jenis', 'pengeluaran'), 'kategori' => old('kategori', ''), 'nominal' => old('nominal', ''), 'keterangan' => old('keterangan', ''), 'affects_profit' => (bool) old('affects_profit', true)];
    $openForm = $errors->any() && session()->hasOldInput('tanggal');
    $oldTransactionId = filter_var(old('transaction_id'), FILTER_VALIDATE_INT) ?: null;
    $failedBookMonth = is_string(old('book_month')) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D', old('book_month')) ? old('book_month') : null;
    $restoreBookNote = $failedBookMonth && $errors->any();
    $bookForm = [
        'month' => $failedBookMonth ?? '',
        'label' => $failedBookMonth ? \Carbon\Carbon::parse($failedBookMonth.'-01')->translatedFormat('F Y') : '',
        'note' => $failedBookMonth ? old('note', '') : '',
        'action' => $failedBookMonth ? route('admin.keuangan.book-note', $failedBookMonth) : '',
    ];
    $filterParams = array_merge($periodParams, ['search' => $searchQuery, 'view' => 'cash']);
@endphp
<div x-data="navigationTabs(@js($reportView), 'view')">
<div class="overview catalogue finance" x-data="{
    showAddModal: @js($openForm), transactionForm: @js($addForm),
    rangeMode: @js($periodMode), rangeFrom: '{{ $from->toDateString() }}', rangeTo: '{{ $to->toDateString() }}',
    editingTransaction: @js($oldTransactionId !== null), transactionId: @js($oldTransactionId),
    transactionAction: @js($oldTransactionId ? route('admin.keuangan.update', $oldTransactionId) : route('admin.keuangan.store')),
    showBookNote: @js((bool) $restoreBookNote), bookForm: @js($bookForm),
    editTransaction(data) {
        this.transactionForm = {...data}; this.transactionId = data.id; this.editingTransaction = true;
        this.transactionAction = data.update_url; this.showAddModal = true;
    },
    editBookNote(data) { this.bookForm = {...data}; this.showBookNote = true; },
    chartDetail: 'Sorot atau pilih titik untuk melihat rincian harian.',
    money(value) { return 'Rp ' + new Intl.NumberFormat('id-ID', {maximumFractionDigits:2}).format(Number(value || 0)); },
    addTransaction(type = 'pengeluaran') {
        this.transactionForm = {tanggal:'{{ today()->toDateString() }}',jenis:type,kategori:'',nominal:'',keterangan:'',affects_profit:true};
        this.editingTransaction = false; this.transactionId = null; this.transactionAction = '{{ route('admin.keuangan.store') }}';
        this.showAddModal = true;
    }
}" @keydown.escape.window="showAddModal = false; showBookNote = false">
    <header class="ov-topbar"><nav class="ov-breadcrumb" aria-label="Breadcrumb"><button type="button" @click="sidebarOpen = !sidebarOpen" class="inline-flex mr-1 p-1.5 rounded-lg hover:bg-surface-container-low" aria-label="Buka atau tutup sidebar" aria-controls="admin-sidebar" :aria-expanded="sidebarOpen"><span class="material-symbols-outlined">menu</span></button><span>Admin</span><span class="material-symbols-outlined" style="font-size:14px">chevron_right</span><strong>Keuangan & Kas</strong></nav><div class="ov-topdate"><span class="material-symbols-outlined" style="font-size:16px">calendar_today</span>{{ now()->translatedFormat('l, d F Y') }}</div></header>
    <div class="ov-content">
        <div class="ov-heading"><div><p class="ov-eyebrow">R2HIKEGEAR • FINANCIAL OVERVIEW</p><h1>Keuangan tertata. Usaha terjaga.</h1><p class="ov-subtitle">Pantau penghasilan, kendalikan pengeluaran, dan catat setiap pergerakan kas.</p></div><div class="ov-actions fn-noprint"><a class="ov-button" href="{{ route('admin.keuangan',array_merge($periodParams,['export'=>'statement'])) }}"><span class="material-symbols-outlined">download</span>Unduh rekening koran</a><button type="button" class="ov-button ov-button-primary" @click="addTransaction()"><span class="material-symbols-outlined">add</span>Catat transaksi</button></div></div>
        @if(session('success'))<div class="ov-flash" role="status">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="ov-flash ov-flash-error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif

        @include('pages.admin.keuangan.range-filter')
        <section class="ov-metrics fn-six-metrics" aria-label="Ringkasan periode {{ $periodLabel }}">
            @foreach([
                ['Pemasukan periode', $report['income'], 'south_west', 'Sewa bersih & kas masuk', 'fn-income', true],
                ['Pengeluaran periode', $report['expenses'], 'north_east', 'Seluruh kas keluar tercatat', 'fn-expense', true],
                ['Laba tercatat', $report['profit'], 'monitoring', 'Pendapatan & biaya yang memengaruhi laba', $report['profit'] >= 0 ? 'fn-income' : 'fn-expense', true],
                ['Saldo awal periode', $report['opening'], 'account_balance_wallet', 'Saldo sebelum '.$from->translatedFormat('d M Y'), $report['opening'] < 0 ? 'fn-expense' : '', true],
                ['Saldo akhir periode', $report['closing'], 'savings', 'Saldo awal + pemasukan − pengeluaran', $report['closing'] < 0 ? 'fn-expense' : '', true],
                ['Voucher ditukarkan', $loyaltyDiscounts['voucher_amount'], 'confirmation_number', $loyaltyDiscounts['voucher_uses'].' pemakaian · tanggal mulai sewa pada periode pilihan · termasuk booking', 'fn-income', true],
            ] as [$label,$value,$icon,$caption,$tone,$isMoney])
                <article class="ov-card ov-metric"><div class="ov-metric-top"><span>{{ $label }}</span><span class="ov-icon {{ $tone }}"><span class="material-symbols-outlined">{{ $icon }}</span></span></div><p class="ov-metric-value {{ $tone }}">{{ $isMoney ? $money($value) : ($value === null ? '—' : number_format($value,1,',','.').'%') }}</p><p class="ov-metric-foot">{{ $caption }}</p></article>
            @endforeach
        </section>
        <nav class="fn-report-tabs fn-noprint" aria-label="Jenis laporan keuangan">
            @foreach([['overview','Ringkasan','monitoring'],['statement','Rekening koran','account_balance'],['books','Buku bulanan','menu_book'],['cash','Kelola catatan kas','edit_note']] as [$key,$label,$icon])
                <a @click.prevent="selectTab('{{ $key }}')" :class="{active: reportTab === '{{ $key }}'}" :aria-current="reportTab === '{{ $key }}' ? 'page' : null" href="{{ route('admin.keuangan',array_merge($periodParams,['view'=>$key])) }}"><span class="material-symbols-outlined">{{ $icon }}</span>{{ $label }}</a>
            @endforeach
        </nav>
        <div data-tab-panels>
        <div x-show="reportTab === 'overview'" x-cloak>
        <div class="fn-analytics">
            <div class="fn-main">
                <section class="ov-card">
                    <div class="ov-cardhead"><div><h2>Perjalanan keuangan harian</h2><p class="ov-caption">Pemasukan & pengeluaran · {{ $monthLabel }}</p></div><span class="ov-tag">{{ $dailyHistory->count() }} hari</span></div>
                    <div class="fn-chart-head"><div><p class="fn-amount fn-income">{{ $money($totalPemasukanBulanIni) }}</p><p class="ov-caption">Total pemasukan periode ini</p></div><div class="fn-chart-legend"><span><i class="ov-dot" style="background:#16a34a"></i>Pemasukan</span><span><i class="ov-dot" style="background:#dc2626"></i>Pengeluaran</span></div></div>
                    <div class="fn-chart-wrap"><svg class="fn-daily-chart" viewBox="0 0 715 240" role="group" aria-label="Grafik keuangan harian {{ $monthLabel }} dalam rupiah">
                        @for($tick=0;$tick<=4;$tick++)<line x1="62" x2="682" y1="{{ 190-$tick*36.25 }}" y2="{{ 190-$tick*36.25 }}" stroke="#eee5d9" stroke-dasharray="3 5"/><text x="51" y="{{ 194-$tick*36.25 }}" text-anchor="end">{{ $compact($chartMax*$tick/4) }}</text>@endfor
                        <path d="M{{ $plotStart }},190 {{ preg_replace('/^M/', 'L', $incomePath) }} L{{ $plotEnd }},190 Z" fill="#16a34a" fill-opacity=".06"/>
                        <path d="{{ $incomePath }}" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linejoin="round"/>
                        <path d="{{ $expensePath }}" fill="none" stroke="#dc2626" stroke-width="2" stroke-dasharray="5 4" stroke-linejoin="round"/>
                        @foreach($dailyHistory as $day)
                            @php
                                $x=$dailyHistory->count() === 1 ? 372 : 62+$loop->index*620/($dailyHistory->count()-1);
                                $detail=\Carbon\Carbon::parse($day['date'])->translatedFormat('d M Y').': pemasukan '.$money($day['income']).' (sewa '.$money($day['rental']).', kas manual '.$money($day['manual']).'), pengeluaran '.$money($day['expenses']).'.';
                            @endphp
                            <g tabindex="0" class="fn-point" role="button" aria-label="{{ $detail }}" @mouseenter="chartDetail = @js($detail)" @focus="chartDetail = @js($detail)" @click="chartDetail = @js($detail)" @keydown.enter="chartDetail = @js($detail)" @keydown.space.prevent="chartDetail = @js($detail)"><title>{{ $detail }}</title><circle cx="{{ $x }}" cy="{{ 190-$day['income']/$chartMax*145 }}" r="3" fill="#16a34a" stroke="#fff" stroke-width="1.5"/><circle cx="{{ $x }}" cy="{{ 190-$day['expenses']/$chartMax*145 }}" r="2.5" fill="#dc2626" stroke="#fff" stroke-width="1.5"/></g>
                            @if($loop->first || $loop->last || $loop->index % max(1,(int) ceil($dailyHistory->count()/7)) === 0)<text x="{{ $x }}" y="217" text-anchor="middle">{{ $day['label'] }}</text>@endif
                        @endforeach
                    </svg></div>
                    <p class="fn-chart-detail" x-text="chartDetail" aria-live="polite">Sorot atau pilih titik untuk melihat rincian harian.</p>
                    @if($totalPemasukanBulanIni == 0 && $totalPengeluaranBulanIni == 0)<p class="ov-caption">Belum ada pemasukan atau pengeluaran pada periode ini. Hari tanpa transaksi ditampilkan dengan nilai nol.</p>@endif
                    <div class="fn-sources"><div><div class="fn-source-label"><span>Pendapatan penyewaan</span><span>{{ $rentalShare }}%</span></div><p class="fn-source-value fn-income">{{ $money($sewaIncomeBulanIni) }}</p><div class="ov-track" role="img" aria-label="{{ $rentalShare }} persen pemasukan dari penyewaan"><span style="width:{{ $rentalShare }}%;background:#16a34a"></span></div></div><div><div class="fn-source-label"><span>Pemasukan kas manual</span><span>{{ $manualShare }}%</span></div><p class="fn-source-value fn-income">{{ $money($manualIncomeBulanIni) }}</p><div class="ov-track" role="img" aria-label="{{ $manualShare }} persen pemasukan dari kas manual"><span style="width:{{ $manualShare }}%;background:#86efac"></span></div></div></div>
                    <p class="fn-source-note">Pendapatan sewa aktif/selesai dihitung setelah potongan dan refund, mengikuti tanggal mulai sewa. Kas manual mengikuti tanggal pencatatan. Ini buku operasional usaha; pelunasan sewa dicatat terpisah.</p>
                </section>

                @include('pages.admin.keuangan.profit-summary')
            </div>

            <aside class="fn-side">
                <section class="ov-card fn-lifetime"><div class="ov-row"><div><h2>Akumulasi usaha</h2><p class="ov-caption">Seluruh periode</p></div><span class="fn-lifetime-icon"><span class="material-symbols-outlined">account_balance_wallet</span></span></div><p class="fn-lifetime-value">{{ $money($saldoSisaLifetime) }}</p><p class="ov-caption">Selisih pendapatan & pengeluaran tercatat</p><div class="fn-lifetime-row"><span>Total pendapatan</span><strong class="fn-income">{{ $money($totalPendapatanLifetime) }}</strong></div><div class="fn-lifetime-row"><span>Total pengeluaran</span><strong class="fn-expense">{{ $money($totalPengeluaranLifetime) }}</strong></div><p class="fn-lifetime-note">Berdasarkan nilai sewa aktif/selesai dan catatan kas usaha.</p></section>
                <section class="ov-card"><div class="ov-cardhead"><div><h2>Komposisi pengeluaran</h2><p class="ov-caption">{{ $monthLabel }} · per kategori</p></div><span class="ov-icon"><span class="material-symbols-outlined">donut_small</span></span></div><p class="fn-expense-value fn-expense">{{ $money($totalPengeluaranBulanIni) }}</p><div class="fn-expense-donut" role="img" aria-label="Pengeluaran {{ $money($totalPengeluaranBulanIni) }} dalam {{ $expenseBreakdown->count() }} kategori" style="background:{{ $totalPengeluaranBulanIni > 0 ? 'conic-gradient('.implode(', ',$expenseSegments).')' : '#f3eee5' }}"><div class="fn-donut-label"><strong>{{ $expenseBreakdown->count() }}</strong><span>Kategori pengeluaran</span></div></div><div class="fn-expense-categories">@forelse($expenseBreakdown as $expense)<div class="fn-expense-row"><span style="display:flex;gap:3px"><i class="ov-dot" style="background:{{ $palette[$loop->index % count($palette)] }};flex-shrink:0"></i>{{ $expense->kategori }}</span><div><strong>{{ $money($expense->total) }}</strong><small>{{ $totalPengeluaranBulanIni > 0 ? round($expense->total / $totalPengeluaranBulanIni * 100,1) : 0 }}%</small></div></div>@empty<div class="fn-empty">Belum ada pengeluaran tercatat<br>pada rentang ini.</div>@endforelse</div></section>
                <section class="ov-card"><h2>Catat pergerakan kas</h2><p class="ov-caption" style="margin-bottom:17px">Jaga setiap pemasukan dan biaya tetap tercatat.</p><button type="button" class="ov-button" style="width:100%;justify-content:flex-start" @click="addTransaction('pemasukan')"><span class="material-symbols-outlined">south_west</span>Catat pemasukan</button><button type="button" class="ov-button" style="width:100%;justify-content:flex-start;margin-top:9px" @click="addTransaction('pengeluaran')"><span class="material-symbols-outlined">north_east</span>Catat pengeluaran</button></section>
                <section class="ov-card fn-help"><h2>Tentang angka keuangan</h2><div class="fn-help-content"><div class="fn-help-item"><span class="material-symbols-outlined">hiking</span><div><strong>Pendapatan penyewaan</strong><p>Nilai sewa aktif/selesai setelah potongan dan refund, menurut tanggal mulai sewa.</p></div></div><div class="fn-help-item"><span class="material-symbols-outlined">edit_note</span><div><strong>Pencatatan kas manual</strong><p>Modal, pinjaman, dan penarikan dana dapat ditandai tidak memengaruhi laba. Catatan lama dianggap memengaruhi laba sampai dikoreksi.</p></div></div></div></section>
            </aside>
        </div>
        </div>
        <div x-show="reportTab === 'statement'" x-cloak>
            @include('pages.admin.keuangan.statement')
        </div>
        <div x-show="reportTab === 'books'" x-cloak>
            @include('pages.admin.keuangan.books')
        </div>
        <div x-show="reportTab === 'cash'" x-cloak>
            @include('pages.admin.keuangan.cash-records')
        </div>
        </div>
        <p class="ov-footer-note"><span class="material-symbols-outlined">info</span>Periode laporan: {{ $monthLabel }}. Rentang tanggal berlaku untuk ringkasan, rekening koran, dan catatan kas. Buku bulanan menampilkan bulan penuh yang bersinggungan dengan rentang.</p>
    </div>
    @include('pages.admin.keuangan.modal-transaction')
    @include('pages.admin.keuangan.modal-book-note')
</div>
</div>
@endsection
