@extends('layouts.admin')
@section('content')
@include('pages.admin.dashboard-style')
@include('pages.admin.testimonials.style')
<div class="overview" x-data="adminLayout">
    <header class="ov-topbar"><nav class="ov-breadcrumb" aria-label="Breadcrumb"><button type="button" @click="sidebarOpen = !sidebarOpen" aria-label="Buka atau tutup sidebar"><span class="material-symbols-outlined">menu</span></button><span>Admin</span><span class="material-symbols-outlined" style="font-size:14px">chevron_right</span><strong>Testimoni</strong></nav></header>
    <div class="ov-content">
        <div class="ov-heading"><div><p class="ov-eyebrow">CERITA TEMAN PERJALANAN</p><h1>Pengalaman yang mereka bawa pulang.</h1><p class="ov-subtitle">Ulasan penyewa setelah pengembalian barang. Testimoni baru langsung tampil di publik.</p></div><a href="{{ route('home') }}#testimoni" target="_blank" rel="noopener" class="ov-button"><span class="material-symbols-outlined">open_in_new</span>Lihat di publik</a></div>
        @include('pages.admin.members.feedback')
        <div class="ov-metrics" style="grid-template-columns:repeat(3,minmax(0,1fr));margin-bottom:24px">@foreach([['Total testimoni', $total], ['Ditampilkan', $published], ['Rata-rata bintang', $average ? number_format($average, 1, ',', '.').' / 5' : '—']] as [$label, $value])<article class="ov-card ov-metric"><p class="ov-caption">{{ $label }}</p><p class="ov-metric-value">{{ $value }}</p></article>@endforeach</div>
        <section class="ov-card ta-list" x-data="{ selected: null, view(item) { this.selected = item; this.$refs.detail.showModal(); } }" aria-labelledby="testimonial-list-title">
            <div class="ta-list-heading"><div><h2 id="testimonial-list-title">Daftar testimoni</h2><p class="ov-caption">Terbaru lebih dulu · 20 testimoni per halaman</p></div><span class="ov-tag">{{ $testimonials->total() }} testimoni</span></div>
            <div class="ta-table-wrap">
                <table class="ta-table">
                    <thead><tr><th scope="col">Penyewa</th><th scope="col">Ulasan</th><th scope="col">Rating</th><th scope="col">Tanggal sewa</th><th scope="col">Dikirim</th><th scope="col">Status</th><th scope="col">Tindakan</th></tr></thead>
                    <tbody>
                        @forelse($testimonials as $testimonial)
                            <tr>
                                <td><strong>{{ $testimonial->name }}</strong></td>
                                <td class="ta-review"><strong>{{ $testimonial->title }}</strong><p>{{ \Illuminate\Support\Str::limit($testimonial->description, 85) }}</p></td>
                                <td><span class="ta-rating"><span aria-hidden="true">★</span> {{ $testimonial->rating }} / 5</span></td>
                                <td class="ta-date">{{ $testimonial->rented_on->translatedFormat('d M Y') }}<small>sampai {{ $testimonial->returned_on->translatedFormat('d M Y') }}</small></td>
                                <td class="ta-date">{{ $testimonial->created_at->translatedFormat('d M Y') }}<small>{{ $testimonial->created_at->format('H:i') }}</small></td>
                                <td><span class="ta-status {{ $testimonial->is_published ? 'ta-published' : 'ta-hidden' }}">{{ $testimonial->is_published ? 'Ditampilkan' : 'Disembunyikan' }}</span></td>
                                <td><div class="ta-actions">
                                    <button type="button" class="ov-button" aria-label="View testimoni {{ $testimonial->name }}" @click="view(@js(['name' => $testimonial->name, 'title' => $testimonial->title, 'description' => $testimonial->description, 'rating' => $testimonial->rating, 'items' => $testimonial->items ?? [], 'rented_on' => $testimonial->rented_on->translatedFormat('d M Y'), 'returned_on' => $testimonial->returned_on->translatedFormat('d M Y'), 'submitted_at' => $testimonial->created_at->translatedFormat('d M Y H:i'), 'published' => $testimonial->is_published]))"><span class="material-symbols-outlined">visibility</span>View</button>
                                    <form action="{{ route('admin.testimonials.publication', $testimonial) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="is_published" value="{{ $testimonial->is_published ? 0 : 1 }}">
                                        <button class="ov-button ta-toggle" type="submit" aria-label="{{ $testimonial->is_published ? 'Sembunyikan' : 'Tampilkan' }} testimoni {{ $testimonial->name }}"><span class="material-symbols-outlined">{{ $testimonial->is_published ? 'visibility_off' : 'public' }}</span>{{ $testimonial->is_published ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                    </form>
                                </div></td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><div class="ta-empty"><span class="material-symbols-outlined">reviews</span><h3>Belum ada testimoni</h3><p>Ulasan yang dikirim penyewa setelah pengembalian barang akan muncul di sini.</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="ta-list-footer"><p>Menampilkan <strong>{{ $testimonials->firstItem() ?? 0 }}–{{ $testimonials->lastItem() ?? 0 }}</strong> dari <strong>{{ $testimonials->total() }}</strong> testimoni</p></div>
            @if($testimonials->hasPages())<div class="ta-pagination">{{ $testimonials->links('pagination.navigate') }}</div>@endif

            <dialog x-ref="detail" class="ta-dialog" aria-labelledby="testimonial-detail-title" @click="if ($event.target === $refs.detail) $refs.detail.close()">
                <header class="ta-dialog-heading"><div><p class="ov-eyebrow">CERITA PENYEWA</p><h2 id="testimonial-detail-title">Detail testimoni</h2></div><button type="button" class="ta-close" @click="$refs.detail.close()" aria-label="Tutup detail testimoni"><span class="material-symbols-outlined">close</span></button></header>
                <template x-if="selected"><div class="ta-dialog-body">
                    <div class="ta-detail-meta"><span class="ta-rating" x-text="'★ ' + selected.rating + ' / 5'"></span><span class="ta-status" :class="selected.published ? 'ta-published' : 'ta-hidden'" x-text="selected.published ? 'Ditampilkan di publik' : 'Disembunyikan'"></span></div>
                    <h3 x-text="selected.title"></h3><p class="ta-full-story" x-text="selected.description"></p>
                    <dl class="ta-detail-info"><div><dt>Penyewa</dt><dd x-text="selected.name"></dd></div><div><dt>Dikirim</dt><dd x-text="selected.submitted_at"></dd></div><div><dt>Tanggal sewa</dt><dd x-text="selected.rented_on"></dd></div><div><dt>Tanggal kembali</dt><dd x-text="selected.returned_on"></dd></div></dl>
                    <h4>Perlengkapan yang disewa</h4><ul class="ta-detail-items"><template x-for="(item, index) in selected.items" :key="index"><li><span x-text="item.name"></span><strong x-text="'× ' + item.qty"></strong></li></template></ul><p class="ov-caption" x-show="!selected.items.length">Tidak ada rincian alat.</p>
                </div></template>
                <footer class="ta-dialog-footer"><button type="button" class="ov-button ov-button-primary" @click="$refs.detail.close()">Tutup detail</button></footer>
            </dialog>
        </section>
    </div>
</div>
@endsection
