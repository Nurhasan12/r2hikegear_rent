<style>
    .overview .ov-promos-head{display:flex;align-items:center;gap:10px}
    .overview .ov-promos-summary{display:flex;gap:16px;align-items:center;padding:11px 14px;margin-bottom:17px;background:#faf6f0;border:1px solid #eee4d8;border-radius:9px;font-size:10px;color:var(--muted);flex-wrap:wrap}
    .overview .ov-promos-summary strong{color:var(--ink);font-weight:600;font-size:14px;margin-right:3px}
    .overview .ov-promos-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;max-height:435px;overflow-y:auto}
    .overview .ov-promo{border:1px solid var(--line);border-radius:11px;overflow:hidden;min-width:0}
    .overview .ov-promo-body{padding:14px}
    .overview .ov-promo-percent{font-size:20px;font-weight:600;letter-spacing:-.7px;color:var(--ink)}
    .overview .ov-promo-name{font-size:12px;font-weight:600;margin:10px 0 2px;color:#493724;overflow-wrap:anywhere}
    .overview .ov-promo-prices{display:flex;flex-wrap:wrap;align-items:baseline;gap:7px;margin-top:12px;font-size:10px;color:var(--muted)}
    .overview .ov-promo-prices strong{font-size:13px;color:var(--ink);font-weight:600}
    .overview .ov-promo-period{background:#fcf9f5;border-top:1px solid var(--line);padding:10px 14px;display:flex;gap:7px;align-items:flex-start;font-size:9px;color:#8c7c6c;line-height:1.7}
    .overview .ov-promo-period .material-symbols-outlined{font-size:15px;margin-top:1px}
    .overview .ov-promo-status{font-size:9px;border-radius:5px;padding:4px 7px;font-weight:500}
    .overview .ov-promo-status-active{background:#f0f4ed;color:#647b52}
    .overview .ov-promo-status-scheduled{background:#f9f0df;color:#a17b3f}
    .overview .ov-promo-status-expired{background:#f1eeea;color:#9b8a78}
    @media(max-width:640px){.overview .ov-promos-list{grid-template-columns:1fr}.overview .ov-promos-summary{gap:10px}}
</style>
<section class="ov-card">
    <div class="ov-cardhead">
        <div class="ov-promos-head"><span class="ov-icon"><span class="material-symbols-outlined">sell</span></span><div><h2>Diskon & jadwal promo</h2><p class="ov-caption">Barang pilihan dengan harga lebih hemat</p></div></div>
        <a wire:navigate.preserve-scroll class="ov-link" href="{{ route('admin.katalog') }}">Atur diskon<span class="material-symbols-outlined">arrow_forward</span></a>
    </div>
    <div class="ov-promos-summary"><span><strong>{{ $activeDiscountCount }}</strong> barang diskon aktif</span><span><strong>{{ $scheduledDiscountCount }}</strong> terjadwal</span><span>Periode mengikuti WIB</span></div>
    <div class="ov-promos-list">
        @forelse($discountProducts as $product)
            @php
                $promoStatus = $product->discount_status;
                $promoLabel = ['active' => 'Aktif', 'scheduled' => 'Terjadwal', 'expired' => 'Berakhir'][$promoStatus] ?? 'Nonaktif';
            @endphp
            <article class="ov-promo">
                <div class="ov-promo-body">
                    <div class="ov-row"><strong class="ov-promo-percent">{{ $product->discount_percent }}% <span style="font-size:10px;font-weight:400;letter-spacing:0">OFF</span></strong><span class="ov-promo-status ov-promo-status-{{ $promoStatus }}">{{ $promoLabel }}</span></div>
                    <h3 class="ov-promo-name">{{ $product->nama }}</h3><p class="ov-caption">{{ $product->katalog?->nama ?? 'Peralatan' }}</p>
                    <div class="ov-promo-prices"><del>{{ $money($product->harga_sewa) }}</del><strong>{{ $money($product->discounted_price) }}</strong><span>/ hari</span></div>
                </div>
                <div class="ov-promo-period"><span class="material-symbols-outlined">date_range</span><div>@if($product->discount_starts_on && $product->discount_ends_on){{ $product->discount_starts_on->translatedFormat('d M Y') }} — {{ $product->discount_ends_on->translatedFormat('d M Y') }}@else Tanpa batas tanggal @endif @if($promoStatus === 'scheduled')<br>Harga promo berlaku saat jadwal dimulai.@elseif($promoStatus === 'expired')<br>Harga kembali normal; promo ini sudah berakhir.@endif</div></div>
            </article>
        @empty
            <div class="ov-empty" style="grid-column:1/-1"><span class="material-symbols-outlined" style="font-size:28px;color:#c6ae8d;display:block;margin-bottom:8px">local_offer</span>Belum ada diskon produk.<br>Atur persentase dan periode diskon melalui menu Edit Alat di Katalog Produk.</div>
        @endforelse
    </div>
    <p class="ov-caption" style="margin-top:14px">Jadwal berlaku pada pemesanan/konfirmasi. Harga transaksi yang sudah dikonfirmasi tetap tersimpan.</p>
</section>
