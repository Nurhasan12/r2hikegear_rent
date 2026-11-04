<form method="GET" class="program-grid mb-5">
<label>Periode<select name="period"><option value="7" @selected(request('period','7') === '7')>7 hari</option><option value="30" @selected(request('period') === '30')>30 hari</option><option value="custom" @selected(request('period') === 'custom')>Rentang tanggal</option></select></label>
<label>Dari<input type="date" name="from" value="{{ request('from', $from->toDateString()) }}"></label>
<label>Sampai<input type="date" name="to" value="{{ request('to', $to->toDateString()) }}"></label>
@if(isset($leaderboard))<label>Urutkan<select name="sort"><option value="count" @selected(request('sort') !== 'value')>Jumlah transaksi</option><option value="value" @selected(request('sort') === 'value')>Total nilai sewa</option></select></label>@endif
<div class="self-end mb-3"><button>Terapkan filter</button></div>
</form>
