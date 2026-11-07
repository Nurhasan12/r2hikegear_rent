@if($compactTestimonial ?? false)
<article class="tm-card" x-data="{ expanded: false }">
    <div class="tm-card-rating"><div class="tm-stars" role="img" aria-label="{{ $testimonial->rating }} dari 5 bintang">{{ str_repeat('★', $testimonial->rating) }}<span class="tm-empty-stars">{{ str_repeat('★', 5 - $testimonial->rating) }}</span></div><span class="tm-quote" aria-hidden="true">“</span></div>
    <h3 :class="{ 'tm-title-expanded': expanded }">{{ $testimonial->title }}</h3>
    <p class="tm-story" :class="{ 'tm-story-expanded': expanded }">{{ $testimonial->description }}</p>
    @if(mb_strlen($testimonial->description) > 60 || mb_strlen($testimonial->title) > 35)
        <button type="button" class="tm-read-more" @click="expanded = !expanded" :aria-expanded="expanded" x-text="expanded ? 'Ringkas cerita' : 'Baca cerita'">Baca cerita</button>
    @endif
    <div class="tm-card-footer">
        <div class="tm-person"><span class="tm-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($testimonial->name, 0, 1)) }}</span><div class="tm-person-info"><strong>{{ $testimonial->name }}</strong><small>{{ $testimonial->rented_on->locale('id')->translatedFormat('d M Y') }}</small></div></div>
        <p class="tm-verified"><span aria-hidden="true">✓</span> Penyewa terverifikasi</p>
        <details><summary>Lihat alat disewa</summary><ul class="tm-item-list">@foreach($testimonial->items as $item)<li>{{ $item['name'] }} × {{ $item['qty'] }}</li>@endforeach</ul></details>
    </div>
</article>
@else
<article class="tm-card">
    <div class="tm-stars" role="img" aria-label="{{ $testimonial->rating }} dari 5 bintang">{{ str_repeat('★', $testimonial->rating) }}<span style="color:#d9cdbb">{{ str_repeat('★', 5 - $testimonial->rating) }}</span></div>
    <h3>{{ $testimonial->title }}</h3>
    <p class="tm-story">{{ $testimonial->description }}</p>
    <details><summary>Perlengkapan yang disewa</summary><ul class="tm-item-list">@foreach($testimonial->items as $item)<li>{{ $item['name'] }} × {{ $item['qty'] }}</li>@endforeach</ul></details>
    <div class="tm-person"><span class="tm-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($testimonial->name, 0, 1)) }}</span><div><strong>{{ $testimonial->name }}</strong><small>Sewa {{ $testimonial->rented_on->locale('id')->translatedFormat('d M Y') }} – {{ $testimonial->returned_on->locale('id')->translatedFormat('d M Y') }}</small><p class="tm-verified">✓ Pengalaman penyewa terverifikasi</p></div></div>
</article>
@endif
