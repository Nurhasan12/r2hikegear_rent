<style>
    #rental-trend .trend-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:20px;flex-wrap:wrap}
    #rental-trend .trend-filter{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
    #rental-trend select,#rental-trend input{font:inherit;font-size:10px;color:#705532;background:#fff;border:1px solid #e8ded1;border-radius:7px;padding:7px 28px 7px 10px;max-width:100%;margin:0}
    #rental-trend input{padding:6px 8px;font-size:10px}#rental-trend label{font-size:10px;color:#8c7c6c;display:flex;gap:5px;align-items:center}
    #rental-trend .trend-custom{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
    #rental-trend .trend-summary{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px;padding:15px 0 18px;border-bottom:1px solid #eee6de;margin-bottom:18px}
    #rental-trend .trend-summary p{font-size:9px;color:#8c7c6c;margin-bottom:5px;line-height:1.6}
    #rental-trend .trend-summary strong{font-size:19px;font-weight:600;letter-spacing:-.7px;color:#563e1d;overflow-wrap:anywhere;display:block}
    #rental-trend .trend-switch{display:flex;gap:3px;padding:3px;background:#f7f1eb;border:1px solid #eee6de;border-radius:7px}
    #rental-trend .trend-switch button{padding:5px 9px;font-size:10px;color:#9a8b7c;border-radius:5px;cursor:pointer}
    #rental-trend .trend-switch button.selected{background:#fff;color:#563e1d;box-shadow:0 1px 4px #563e1d0a}
    #rental-trend #trend-detail{font-size:10px;color:#8c7c6c;background:#faf7f3;padding:10px 12px;border-radius:6px;margin:0 0 12px;line-height:1.6}
    #rental-trend #trend-status{font-size:10px;color:#8c7c6c;margin:12px 0;line-height:1.6}
    #rental-trend summary{font-size:10px;color:#8c7c6c;cursor:pointer}
    #rental-trend table{width:100%;border-collapse:collapse;font-size:10px;margin-top:12px}
    #rental-trend th,#rental-trend td{padding:9px 8px;border-bottom:1px solid #eee6de;text-align:left}
    #rental-trend th{color:#8c7c6c;font-weight:500}
    #rental-trend [role=button]{cursor:pointer;outline:none}#rental-trend [role=button]:focus{stroke:#cfb48e;stroke-width:4}
    @media(max-width:640px){#rental-trend .trend-summary{gap:8px}#rental-trend .trend-summary strong{font-size:15px}#rental-trend .trend-summary p{font-size:8px}}
</style>
<section class="ov-card" id="rental-trend" data-endpoint="{{ route('admin.reports.trend') }}" x-data="{ period: '7', metric: 'value', basis: 'operational' }">
    <div class="trend-head"><div><h2>Tren penyewaan harian</h2><p class="ov-caption" x-text="basis === 'operational' ? 'Sewa aktif & selesai · berdasarkan tanggal mulai sewa · setelah potongan dan refund' : 'Selesai & lunas · berdasarkan tanggal pengakuan · setelah potongan dan refund'">Sewa aktif & selesai · berdasarkan tanggal mulai sewa · setelah potongan dan refund</p></div>
        <form id="trend-filter" class="trend-filter">
            <select name="basis" aria-label="Dasar perhitungan tren" x-model="basis" onchange="this.form.requestSubmit()"><option value="operational">Sewa aktif & selesai</option><option value="recognized">Selesai & lunas</option></select>
            <select name="period" aria-label="Periode tren penyewaan" x-model="period" onchange="if(this.value !== 'custom') this.form.requestSubmit()"><option value="7">7 hari terakhir</option><option value="30">30 hari terakhir</option><option value="custom">Rentang tanggal</option></select>
            <div class="trend-custom" x-show="period === 'custom'" x-cloak>
                <label>Dari<input type="date" name="from" value="{{ today('Asia/Jakarta')->subDays(6)->toDateString() }}"></label>
                <label>Sampai<input type="date" name="to" value="{{ today('Asia/Jakarta')->toDateString() }}"></label>
            </div>
            <button class="ov-button" style="padding:7px 9px" aria-label="Terapkan filter tren"><span class="material-symbols-outlined" style="font-size:15px">refresh</span></button>
        </form>
    </div>
    <div class="trend-summary"><div><p>TOTAL TRANSAKSI</p><strong id="trend-count">—</strong></div><div><p>NILAI SEWA BERSIH</p><strong id="trend-value">—</strong></div><div><p>RATA-RATA TRANSAKSI</p><strong id="trend-average">—</strong></div></div>
    <div class="ov-row"><p class="ov-caption" style="margin:0" x-text="metric === 'value' ? 'Nilai sewa bersih per hari (Rp)' : 'Jumlah transaksi per hari'">Nilai sewa bersih per hari (Rp)</p><div class="trend-switch" role="group" aria-label="Metrik grafik"><button type="button" @click="metric = 'value'" :class="{selected: metric === 'value'}" :aria-pressed="metric === 'value'">Penghasilan</button><button type="button" @click="metric = 'count'" :class="{selected: metric === 'count'}" :aria-pressed="metric === 'count'">Transaksi</button></div></div>
    <div id="trend-value-chart" x-show="metric === 'value'" class="overflow-x-auto"></div>
    <div id="trend-count-chart" x-show="metric === 'count'" x-cloak class="overflow-x-auto"></div>
    <p id="trend-status" role="status" aria-live="polite">Memuat data penyewaan…</p>
    <p id="trend-detail" aria-live="polite">Sorot atau pilih titik untuk melihat angka harian.</p>
    <details><summary>Lihat tabel data harian (WIB)</summary><div class="max-h-64 overflow-auto"><table><thead><tr><th>Tanggal</th><th>Transaksi</th><th>Nilai sewa bersih</th></tr></thead><tbody id="trend-table"></tbody></table></div></details>
    <noscript>Aktifkan JavaScript untuk memuat grafik harian.</noscript>
</section>
<script>
(() => {
    const root = document.getElementById('rental-trend');
    const form = document.getElementById('trend-filter');
    const status = document.getElementById('trend-status');
    const money = value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
    const number = value => new Intl.NumberFormat('id-ID').format(value);
    const ns = 'http://www.w3.org/2000/svg';
    let pending;
    function draw(id, rows, metric, color) {
        const host = document.getElementById(id);
        host.replaceChildren();
        const svg = document.createElementNS(ns, 'svg');
        svg.setAttribute('viewBox', '0 0 640 230');
        svg.setAttribute('role', 'group');
        svg.setAttribute('aria-label', metric === 'count' ? 'Grafik jumlah transaksi' : 'Grafik nilai sewa rupiah');
        svg.style.width = '100%'; svg.style.minWidth = '300px';
        const max = Math.max(3, Math.ceil(Math.max(...rows.map(row => row[metric])) / 3) * 3);
        const point = (row, i) => [62 + i * 550 / Math.max(1, rows.length - 1), 182 - row[metric] / max * 150];
        for (let i = 0; i <= 3; i++) {
            const y = 182 - i * 50;
            const line = document.createElementNS(ns, 'line');
            for (const [key, value] of Object.entries({x1:62, x2:612, y1:y, y2:y, stroke:'#e8e0d6'})) line.setAttribute(key,value);
            svg.append(line);
            const text = document.createElementNS(ns, 'text');
            text.setAttribute('x','55'); text.setAttribute('y',y+4); text.setAttribute('text-anchor','end'); text.setAttribute('font-size','10'); text.setAttribute('fill','#756957');
            text.textContent = new Intl.NumberFormat('id-ID',{notation:'compact',maximumFractionDigits:1}).format(max*i/3);
            svg.append(text);
        }
        const area = document.createElementNS(ns, 'path');
        const first = point(rows[0], 0);
        const last = point(rows.at(-1), rows.length - 1);
        area.setAttribute('d', 'M' + first[0] + ',182 ' + rows.map((row,i) => 'L' + point(row,i).join(',')).join(' ') + ' L' + last[0] + ',182 Z');
        area.setAttribute('fill', color);
        area.setAttribute('fill-opacity', '.07');
        svg.append(area);
        const path = document.createElementNS(ns, 'path');
        path.setAttribute('d', rows.map((row,i) => (i ? 'L' : 'M') + point(row,i).join(',')).join(' '));
        path.setAttribute('fill','none'); path.setAttribute('stroke',color); path.setAttribute('stroke-width','2.5'); svg.append(path);
        rows.forEach((row,i) => {
            const [x,y] = point(row,i);
            const circle = document.createElementNS(ns,'circle');
            circle.setAttribute('cx',x); circle.setAttribute('cy',y); circle.setAttribute('r',rows.length > 60 ? '3' : '5'); circle.setAttribute('fill',color);
            circle.setAttribute('stroke','#fff'); circle.setAttribute('stroke-width','2'); circle.setAttribute('tabindex','0'); circle.setAttribute('role','button');
            const label = `${row.date}: ${row.count} transaksi, ${money(row.value)}`;
            circle.setAttribute('aria-label',label);
            const title = document.createElementNS(ns,'title'); title.textContent = label; circle.append(title);
            const select = () => { document.getElementById('trend-detail').textContent = label; };
            circle.addEventListener('mouseenter',select); circle.addEventListener('focus',select); circle.addEventListener('click',select);
            circle.addEventListener('keydown',event => { if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); select(); } });
            svg.append(circle);
            if (i === 0 || i === rows.length-1 || i % Math.max(1,Math.ceil(rows.length/5)) === 0) {
                const text = document.createElementNS(ns,'text'); text.setAttribute('x',x); text.setAttribute('y','208'); text.setAttribute('text-anchor','middle'); text.setAttribute('font-size','10'); text.setAttribute('fill','#756957'); text.textContent = row.date.slice(5); svg.append(text);
            }
        });
        host.append(svg);
    }
    async function load(event) {
        event?.preventDefault();
        pending?.abort(); pending = new AbortController();
        const controller = pending;
        root.setAttribute('aria-busy','true'); status.textContent = 'Memuat data penyewaan…';
        try {
            const params = new URLSearchParams(new FormData(form));
            if (params.get('period') !== 'custom') { params.delete('from'); params.delete('to'); }
            const response = await fetch(root.dataset.endpoint + '?' + params, {headers:{Accept:'application/json'},signal:controller.signal});
            const data = await response.json();
            if (!response.ok) throw new Error(Object.values(data.errors || {}).flat().join(' ') || 'Gagal memuat laporan.');
            if (controller !== pending) return;
            document.getElementById('trend-count').textContent = number(data.count);
            document.getElementById('trend-value').textContent = money(data.value);
            document.getElementById('trend-average').textContent = money(data.average);
            const emptyMessage = params.get('basis') === 'operational'
                ? 'Tidak ada sewa aktif atau selesai dengan tanggal mulai pada periode ini. Pilih 30 hari atau rentang tanggal untuk melihat transaksi lebih lama.'
                : 'Tidak ada transaksi selesai dan lunas yang diakui pada periode ini. Transaksi lama tanpa catatan pelunasan tidak termasuk; pilih Sewa aktif & selesai untuk melihatnya.';
            status.textContent = data.count ? `Data ${data.days[0].date} sampai ${data.days.at(-1).date} (WIB).` : emptyMessage;
            draw('trend-count-chart',data.days,'count','#a38157'); draw('trend-value-chart',data.days,'value','#563e1d');
            const table = document.getElementById('trend-table'); table.replaceChildren();
            data.days.forEach(day => { const tr = document.createElement('tr'); [day.date,number(day.count),money(day.value)].forEach(value => { const td = document.createElement('td'); td.textContent = value; tr.append(td); }); table.append(tr); });
            document.getElementById('trend-detail').textContent = 'Sorot atau pilih titik untuk melihat angka harian.';
        } catch (error) {
            if (error.name !== 'AbortError') {
                status.textContent = error.message + ' Terapkan filter untuk mencoba lagi.';
                ['trend-count','trend-value','trend-average'].forEach(id => document.getElementById(id).textContent = '—');
                ['trend-count-chart','trend-value-chart','trend-table'].forEach(id => document.getElementById(id).replaceChildren());
                document.getElementById('trend-detail').textContent = 'Data belum tersedia. Coba muat ulang dengan menerapkan filter.';
            }
        } finally { if (controller === pending) root.setAttribute('aria-busy','false'); }
    }
    form.addEventListener('submit',load); load();
})();
</script>
