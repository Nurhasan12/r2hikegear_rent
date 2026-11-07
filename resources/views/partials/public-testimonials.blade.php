@php
    $publicTestimonials = \App\Models\Testimonial::where('is_published', true)->latest()->limit(10)->get();
@endphp
@if($publicTestimonials->isNotEmpty())
    @include('partials.testimonial-style')
    @php
        $testimonialSummary = \App\Models\Testimonial::where('is_published', true)->selectRaw('COUNT(*) as total, AVG(rating) as average')->first();
    @endphp
    <section id="testimoni" class="tm-section" aria-labelledby="tm-public-title" x-data="{
        atStart: true, atEnd: false,
        sync() {
            const track = this.$refs.testimonials;
            this.atStart = track.scrollLeft <= 2;
            this.atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
        },
        move(direction) {
            const track = this.$refs.testimonials;
            track.scrollBy({ left: direction * (track.clientWidth + parseFloat(getComputedStyle(track).columnGap)), behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
        }
    }" x-init="$nextTick(() => sync())" @resize.window.debounce.100ms="sync()"><div class="tm-wrap">
        <div class="tm-heading"><div><p class="tm-eyebrow">Cerita teman perjalanan</p><h2 id="tm-public-title">Pulang membawa cerita.</h2><p>Pengalaman mereka setelah bertualang bersama R2HikeGear.</p></div><div class="tm-score"><strong><span aria-hidden="true">★</span> {{ number_format($testimonialSummary->average, 1, ',', '.') }} <span>/ 5</span></strong>Dari {{ $testimonialSummary->total }} cerita penyewa</div></div>
        <div class="tm-carousel-controls">
            <p id="tm-scroll-help"><span class="tm-story-count">{{ $publicTestimonials->count() }} cerita pilihan</span><span class="tm-scroll-hint">Geser untuk cerita lainnya</span></p>
            <div class="tm-carousel-buttons">
                <button type="button" aria-label="Testimoni sebelumnya" aria-controls="tm-public-track" :disabled="atStart" @click="move(-1)">&#8592;</button>
                <button type="button" aria-label="Testimoni berikutnya" aria-controls="tm-public-track" :disabled="atEnd" @click="move(1)">&#8594;</button>
            </div>
        </div>
        <div id="tm-public-track" class="tm-grid" x-ref="testimonials" @scroll.debounce.70ms="sync()" tabindex="0" role="region" aria-label="Cerita penyewa" aria-describedby="tm-scroll-help">@foreach($publicTestimonials as $testimonial)@include('partials.testimonial-card', ['compactTestimonial' => true])@endforeach</div>
    </div></section>
@endif
