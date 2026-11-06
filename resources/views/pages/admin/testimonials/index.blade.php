@extends('layouts.admin')
@section('content')
@include('pages.admin.dashboard-style')
@include('partials.testimonial-style')
<div class="overview" x-data="adminLayout">
    <header class="ov-topbar"><nav class="ov-breadcrumb" aria-label="Breadcrumb"><button type="button" @click="sidebarOpen = !sidebarOpen" aria-label="Buka atau tutup sidebar"><span class="material-symbols-outlined">menu</span></button><span>Admin</span><span class="material-symbols-outlined" style="font-size:14px">chevron_right</span><strong>Testimoni</strong></nav></header>
    <div class="ov-content">
        <div class="ov-heading"><div><p class="ov-eyebrow">CERITA TEMAN PERJALANAN</p><h1>Pengalaman yang mereka bawa pulang.</h1><p class="ov-subtitle">Ulasan penyewa setelah pengembalian barang. Testimoni baru langsung tampil di publik.</p></div><a href="{{ route('home') }}#testimoni" target="_blank" rel="noopener" class="ov-button"><span class="material-symbols-outlined">open_in_new</span>Lihat di publik</a></div>
        @include('pages.admin.members.feedback')
        <div class="ov-metrics" style="grid-template-columns:repeat(3,minmax(0,1fr));margin-bottom:24px">@foreach([['Total testimoni', $total], ['Ditampilkan', $published], ['Rata-rata bintang', $average ? number_format($average, 1, ',', '.').' / 5' : '—']] as [$label, $value])<article class="ov-card ov-metric"><p class="ov-caption">{{ $label }}</p><p class="ov-metric-value">{{ $value }}</p></article>@endforeach</div>
        <div class="tm-grid">@forelse($testimonials as $testimonial)<div style="display:flex;flex-direction:column;gap:10px">@include('partials.testimonial-card')<form action="{{ route('admin.testimonials.publication', $testimonial) }}" method="POST" style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding:0 4px 18px">@csrf<input type="hidden" name="is_published" value="{{ $testimonial->is_published ? 0 : 1 }}"><span class="ov-caption">{{ $testimonial->is_published ? 'Tampil di publik' : 'Disembunyikan' }}</span><button class="ov-button" type="submit"><span class="material-symbols-outlined">{{ $testimonial->is_published ? 'visibility_off' : 'visibility' }}</span>{{ $testimonial->is_published ? 'Sembunyikan' : 'Tampilkan' }}</button></form></div>@empty<div class="ov-card" style="grid-column:1/-1;text-align:center;padding:48px 24px"><span class="material-symbols-outlined" style="font-size:36px;color:#b69a71">reviews</span><h2 style="margin:12px 0">Cerita pertama segera hadir.</h2><p class="ov-caption">Link testimoni sudah disertakan dalam draft WhatsApp pengembalian barang. Ulasan yang dikirim penyewa akan muncul di sini.</p></div>@endforelse</div>
        <div style="margin-top:24px">{{ $testimonials->links('pagination.navigate') }}</div>
    </div>
</div>
@endsection
