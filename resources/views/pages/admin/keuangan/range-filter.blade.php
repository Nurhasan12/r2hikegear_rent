<section class="ov-card fn-range-filter fn-noprint">
    <form x-navigate-get action="{{ route('admin.keuangan') }}" method="GET">
        <input type="hidden" name="view" value="{{ $reportView }}" :value="reportTab">
        <label class="cat-field">Periode laporan<select class="cat-input" name="period" x-model="rangeMode"><option value="month">Pilih bulan</option><option value="this_month">Bulan ini</option><option value="last_month">Bulan lalu</option><option value="7">7 hari terakhir</option><option value="30">30 hari terakhir</option><option value="custom">Rentang tanggal</option></select></label>
        <label class="cat-field" x-show="rangeMode === 'month'">Bulan<input class="cat-input" type="month" name="month" value="{{ $selectedMonth }}" :disabled="rangeMode !== 'month'" :required="rangeMode === 'month'"></label>
        <label class="cat-field" x-show="rangeMode === 'custom'" x-cloak>Dari tanggal<input class="cat-input" type="date" name="from" x-model="rangeFrom" :disabled="rangeMode !== 'custom'" :required="rangeMode === 'custom'"></label>
        <label class="cat-field" x-show="rangeMode === 'custom'" x-cloak>Sampai tanggal<input class="cat-input" type="date" name="to" x-model="rangeTo" :min="rangeFrom" :disabled="rangeMode !== 'custom'" :required="rangeMode === 'custom'"></label>
        <button class="ov-button ov-button-primary"><span class="material-symbols-outlined">filter_alt</span>Terapkan</button>
        <div class="fn-period-result"><span class="material-symbols-outlined">date_range</span><span>{{ $from->translatedFormat('d M Y') }} — {{ $to->translatedFormat('d M Y') }}<small>{{ $dailyHistory->count() }} hari · tanggal awal & akhir termasuk</small></span></div>
    </form>
</section>
