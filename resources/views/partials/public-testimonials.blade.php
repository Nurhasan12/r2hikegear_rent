@php
    $publicTestimonials = \App\Models\Testimonial::where('is_published', true)->latest()->limit(6)->get();
@endphp
@if($publicTestimonials->isNotEmpty())
    @include('partials.testimonial-style')
    @php
        $testimonialSummary = \App\Models\Testimonial::where('is_published', true)->selectRaw('COUNT(*) as total, AVG(rating) as average')->first();
    @endphp
    <section id="testimoni" class="tm-section" aria-labelledby="tm-public-title"><div class="tm-wrap">
        <div class="tm-heading"><div><p class="tm-eyebrow">Cerita teman perjalanan</p><h2 id="tm-public-title">Pulang membawa cerita.</h2><p>Pengalaman mereka setelah bertualang bersama R2HikeGear.</p></div><div class="tm-score"><strong><span aria-hidden="true">★</span> {{ number_format($testimonialSummary->average, 1, ',', '.') }} <span>/ 5</span></strong>Dari {{ $testimonialSummary->total }} cerita penyewa</div></div>
        <div class="tm-grid">@foreach($publicTestimonials as $testimonial)@include('partials.testimonial-card')@endforeach</div>
    </div></section>
@endif
