@extends('layouts.landing')
@section('content')
    @include('partials.testimonial-style')
    <section class="tm-form-page"><div class="tm-form-card">
        <header class="tm-form-cover"><p class="tm-eyebrow">R2HikeGear · Cerita perjalananmu</p><h1 class="tm-form-title">Gimana petualangannya?</h1><p class="tm-form-intro">Terima kasih sudah mempercayakan perlengkapanmu pada kami. Ceritamu membantu teman perjalanan lain memilih alat untuk petualangan berikutnya.</p></header>
        <div class="tm-form-body">
            @if($submitted)
                <div class="tm-success"><span class="tm-success-symbol" aria-hidden="true">✓</span><h2>Ceritamu sudah kami terima.</h2><p>Terima kasih sudah berbagi pengalaman. Sampai jumpa di petualangan berikutnya!</p><a href="{{ route('home') }}#testimoni" class="tm-submit">Kembali ke beranda</a></div>
            @else
                <div class="tm-rental"><strong>Tanggal sewa</strong>{{ $sewa->tgl_sewa->locale('id')->translatedFormat('d M Y') }} – {{ $sewa->tgl_kembali->locale('id')->translatedFormat('d M Y') }}<strong style="margin-top:9px">Perlengkapanmu</strong><ul class="tm-item-list">@foreach($sewa->products as $product)<li>{{ $product->nama }} × {{ $product->pivot->qty }}</li>@endforeach</ul></div>
                @if($errors->any())<div class="tm-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
                <form method="POST" action="{{ \Illuminate\Support\Facades\URL::signedRoute('testimonials.store', $sewa) }}" x-data="{ rating: @js((int) old('rating', 0)), sending: false }" @submit="sending = true">
                    @csrf
                    <label class="tm-field"><span>Nama yang ditampilkan</span><input name="name" value="{{ old('name', $sewa->nama_penyewa) }}" required maxlength="100" autocomplete="name"></label>
                    <fieldset class="tm-rating"><legend>Pengalaman sewamu · pilih 1–5 bintang</legend><div class="tm-rating-options">@for($star = 1; $star <= 5; $star++)<label :class="{ 'tm-chosen': rating >= {{ $star }} }"><input type="radio" name="rating" value="{{ $star }}" x-model.number="rating" required @checked((int) old('rating') === $star) aria-label="{{ $star }} bintang"><span aria-hidden="true">★</span></label>@endfor</div></fieldset>
                    <label class="tm-field"><span>Judul cerita</span><input name="title" value="{{ old('title') }}" required maxlength="120" placeholder="Contoh: Perlengkapan bersih, perjalanan nyaman"></label>
                    <label class="tm-field"><span>Ceritakan pengalamanmu</span><textarea name="description" required maxlength="2000" rows="5" placeholder="Bagaimana kondisi alat dan pengalaman pelayanan kami?">{{ old('description') }}</textarea></label>
                    <label class="tm-consent"><input type="checkbox" name="publish_consent" value="1" required @checked(old('publish_consent'))><span>Saya setuju nama tampilan, ulasan, bintang, barang, dan tanggal sewa ini ditampilkan di website R2HikeGear.</span></label>
                    <button class="tm-submit" type="submit" :disabled="sending" x-text="sending ? 'Mengirim cerita…' : 'Kirim testimoni'">Kirim testimoni</button>
                </form>
            @endif
        </div>
    </div></section>
@endsection
