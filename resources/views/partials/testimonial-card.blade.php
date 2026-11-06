<article class="tm-card">
    <div class="tm-stars" role="img" aria-label="{{ $testimonial->rating }} dari 5 bintang">{{ str_repeat('★', $testimonial->rating) }}<span style="color:#d9cdbb">{{ str_repeat('★', 5 - $testimonial->rating) }}</span></div>
    <h3>{{ $testimonial->title }}</h3>
    <p class="tm-story">{{ $testimonial->description }}</p>
    <details><summary>Perlengkapan yang disewa</summary><ul class="tm-item-list">@foreach($testimonial->items as $item)<li>{{ $item['name'] }} × {{ $item['qty'] }}</li>@endforeach</ul></details>
    <div class="tm-person"><span class="tm-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($testimonial->name, 0, 1)) }}</span><div><strong>{{ $testimonial->name }}</strong><small>Sewa {{ $testimonial->rented_on->locale('id')->translatedFormat('d M Y') }} – {{ $testimonial->returned_on->locale('id')->translatedFormat('d M Y') }}</small><p class="tm-verified">✓ Pengalaman penyewa terverifikasi</p></div></div>
</article>
