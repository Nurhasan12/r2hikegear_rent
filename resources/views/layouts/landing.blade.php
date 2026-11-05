<!DOCTYPE html>

<html class="light scroll-smooth" lang="id" style="">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />

    <!-- SEO Standar (Google, Bing, dll) -->
    <title>{{ $metaTitle ?? config('app.name') }}</title>
    <meta name="description"
        content="{{ $metaDescription ?? 'R2HikeGear: Rental Perlengkapan Outdoor Terpercaya. Siap menemani setiap petualanganmu mendaki Argopuro, Ijen, dan gunung lainnya.' }}">
    <meta name="keywords" content="rental outdoor, sewa alat gunung, rental tenda, R2HikeGear, sewaperalatan muncak">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Facebook / Open Graph Meta Tags -->
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $metaTitle ?? config('app.name') }}">
    <meta property="og:description"
        content="{{ $metaDescription ?? 'R2HikeGear: Rental Perlengkapan Outdoor Terpercaya. Siap menemani setiap petualanganmu mendaki Argopuro, Ijen, dan gunung lainnya.' }}">
    <meta property="og:image" content="{{ asset($metaImage ?? 'assets/logo.PNG') }}">

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta property="twitter:domain" content="{{ request()->getHost() }}">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="{{ $metaTitle ?? config('app.name') }}">
    <meta property="twitter:description"
        content="{{ $metaDescription ?? 'R2HikeGear: Rental Perlengkapan Outdoor Terpercaya. Siap menemani setiap petualanganmu mendaki Argopuro, Ijen, dan gunung lainnya.' }}">
    <meta property="twitter:image" content="{{ asset($metaImage ?? 'assets/logo.PNG') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&amp;family=Sora:wght@400;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script id="tailwind-config">
        try {
            tailwind.config = {
                darkMode: "class",
                theme: {
                    extend: {
                        "colors": {
                            "surface": "#fff8f4",
                            "on-background": "#1f1b17",
                            "secondary-fixed": "#f7dfbc",
                            "primary": "#563e1d",
                            "on-secondary-container": "#726044",
                            "on-primary": "#ffffff",
                            "on-error-container": "#93000a",
                            "primary-container": "#705532",
                            "on-primary-fixed-variant": "#5b4221",
                            "secondary": "#6d5c40",
                            "on-primary-container": "#f0cba0",
                            "on-error": "#ffffff",
                            "secondary-container": "#f5dcb9",
                            "surface-container": "#f6ece5",
                            "outline": "#80756a",
                            "background": "#fff8f4",
                            "on-tertiary": "#ffffff",
                            "surface-container-low": "#fbf2eb",
                            "on-tertiary-fixed-variant": "#474744",
                            "on-surface-variant": "#4e453c",
                            "surface-container-highest": "#eae1da",
                            "surface-container-high": "#f0e6e0",
                            "inverse-primary": "#e5c095",
                            "on-tertiary-container": "#d4d1ce",
                            "primary-fixed": "#ffddb6",
                            "on-secondary": "#ffffff",
                            "inverse-surface": "#34302b",
                            "error": "#ba1a1a",
                            "outline-variant": "#d2c4b7",
                            "tertiary-fixed": "#e5e2de",
                            "on-tertiary-fixed": "#1c1c1a",
                            "on-primary-fixed": "#2a1800",
                            "on-surface": "#1f1b17",
                            "secondary-fixed-dim": "#dac3a1",
                            "tertiary-fixed-dim": "#c8c6c2",
                            "surface-tint": "#755936",
                            "error-container": "#ffdad6",
                            "tertiary-container": "#5b5a57",
                            "surface-bright": "#fff8f4",
                            "tertiary": "#434340",
                            "primary-fixed-dim": "#e5c095",
                            "on-secondary-fixed-variant": "#54442a",
                            "surface-dim": "#e1d8d2",
                            "inverse-on-surface": "#f9efe8",
                            "surface-container-lowest": "#ffffff",
                            "on-secondary-fixed": "#251904",
                            "surface-variant": "#eae1da",
                            "accent-tan": "#D8C19F"
                        },
                        "borderRadius": {
                            "DEFAULT": "0.125rem",
                            "lg": "0.25rem",
                            "xl": "0.5rem",
                            "full": "0.75rem"
                        },
                        "spacing": {
                            "gutter": "24px",
                            "stack-sm": "12px",
                            "stack-md": "24px",
                            "stack-lg": "48px",
                            "margin-mobile": "20px",
                            "margin-desktop": "64px",
                            "base": "8px",
                            "container-max": "1280px",
                            "stack-xl": "120px"
                        },
                        "fontFamily": {
                            "headline-md": ["Sora", "sans-serif"],
                            "body-lg": ["Inter", "sans-serif"],
                            "headline-lg-mobile": ["Sora", "sans-serif"],
                            "headline-xl": ["Sora", "sans-serif"],
                            "headline-lg": ["Sora", "sans-serif"],
                            "label-caps": ["Inter", "sans-serif"],
                            "button": ["Inter", "sans-serif"],
                            "body-md": ["Inter", "sans-serif"]
                        },
                        "fontSize": {
                            "headline-md": ["24px", {
                                "lineHeight": "32px",
                                "fontWeight": "600"
                            }],
                            "body-lg": ["18px", {
                                "lineHeight": "28px",
                                "fontWeight": "300"
                            }],
                            "headline-lg-mobile": ["28px", {
                                "lineHeight": "34px",
                                "letterSpacing": "-0.01em",
                                "fontWeight": "700"
                            }],
                            "headline-xl": ["56px", {
                                "lineHeight": "1.1",
                                "letterSpacing": "-0.02em",
                                "fontWeight": "700"
                            }],
                            "headline-lg": ["40px", {
                                "lineHeight": "48px",
                                "letterSpacing": "-0.01em",
                                "fontWeight": "700"
                            }],
                            "label-caps": ["12px", {
                                "lineHeight": "16px",
                                "letterSpacing": "0.15em",
                                "fontWeight": "600"
                            }],
                            "button": ["14px", {
                                "lineHeight": "20px",
                                "fontWeight": "600"
                            }],
                            "body-md": ["16px", {
                                "lineHeight": "24px",
                                "fontWeight": "300"
                            }]
                        }
                    },
                },
            }
        } catch (_e) {}
    </script>
    <style>
        .glass-nav {
            background: rgba(31, 27, 23, 0.05);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .scrolled-nav {
            background: rgba(31, 27, 23, 0.95);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-gradient {
            background: linear-gradient(90deg, rgba(31, 27, 23, 0.85) 0%, rgba(31, 27, 23, 0.4) 50%, rgba(31, 27, 23, 0.1) 100%);
        }

        .stagger-item:nth-child(even) {
            transform: translateY(40px);
        }

        @media (max-width: 768px) {
            .stagger-item:nth-child(even) {
                transform: translateY(0);
            }

            .hero-gradient {
                background: linear-gradient(0deg, rgba(31, 27, 23, 0.9) 0%, rgba(31, 27, 23, 0.5) 100%);
            }
        }

        /* CSS Animations on load */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .animate-fade-in-up {
            opacity: 0;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .animate-fade-in {
            opacity: 0;
            animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Delays */
        .animation-delay-100 {
            animation-delay: 100ms;
        }

        .animation-delay-200 {
            animation-delay: 200ms;
        }

        .animation-delay-300 {
            animation-delay: 300ms;
        }

        .animation-delay-400 {
            animation-delay: 400ms;
        }

        .animation-delay-500 {
            animation-delay: 500ms;
        }

        /* Scroll reveal styling */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: transform, opacity;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-scale {
            opacity: 0;
            transform: scale(0.95) translateY(10px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: transform, opacity;
        }

        .reveal-scale.active {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        /* Stagger delays */
        .reveal-delay-100 {
            transition-delay: 100ms;
        }

        .reveal-delay-200 {
            transition-delay: 200ms;
        }

        .reveal-delay-300 {
            transition-delay: 300ms;
        }

        .reveal-delay-400 {
            transition-delay: 400ms;
        }
    </style>
    @include('partials.program-style')
</head>

<body class="bg-background text-on-surface font-body-md overflow-x-hidden selection:bg-accent-tan/30">

    @php
        $activeHoliday = $activeHoliday ?? \App\Models\StoreHoliday::getActiveHoliday();
    @endphp

    @if ($activeHoliday)
        <div x-data="{ showHolidayNotice: true, showHolidayModal: true }">
            <!-- 1. POPUP ANNOUNCEMENT MODAL (With X close button) -->
            <div x-show="showHolidayModal"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm"
                style="display: none;">
                <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative border border-amber-200 text-neutral-800 space-y-4">
                    <!-- Close button X -->
                    <button @click="showHolidayModal = false" class="absolute top-4 right-4 p-1.5 text-neutral-400 hover:text-neutral-800 rounded-full hover:bg-neutral-100 transition-colors" aria-label="Tutup">
                        <span class="material-symbols-outlined text-xl">close</span>
                    </button>

                    <div class="flex items-center gap-3">
                        <div class="p-3 bg-amber-100 rounded-xl text-amber-700 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-2xl">event_busy</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-amber-700 uppercase tracking-widest block">Pengumuman Operasional</span>
                            <h3 class="text-base font-bold text-neutral-900 leading-snug">Toko Sedang Libur / Tutup</h3>
                        </div>
                    </div>

                    <div class="bg-amber-50/80 p-3.5 rounded-xl border border-amber-200/80 space-y-1.5 text-xs text-neutral-700">
                        <p class="font-medium text-amber-950">
                            <strong>Periode Libur Toko:</strong><br>
                            <span class="text-sm font-bold text-amber-700">{{ $activeHoliday->tgl_mulai->format('d M Y') }}</span> s/d <span class="text-sm font-bold text-amber-700">{{ $activeHoliday->tgl_selesai->format('d M Y') }}</span>
                        </p>
                        @if ($activeHoliday->keterangan)
                            <p class="text-neutral-600"><strong>Keterangan:</strong> {{ $activeHoliday->keterangan }}</p>
                        @endif
                    </div>

                    <p class="text-xs text-neutral-500 leading-relaxed">
                        Layanan pengambilan dan pengembalian sewa libur sementara pada periode di atas. Anda dapat kembali melakukan pemesanan untuk tanggal di luar jadwal libur.
                    </p>

                    <button @click="showHolidayModal = false" class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition-all shadow-md cursor-pointer">
                        Saya Mengerti
                    </button>
                </div>
            </div>

            <!-- 2. STICKY BANNER POSITIONED BELOW NAVBAR (top-20 z-40) WITH CLOSE BUTTON X -->
            <div x-show="showHolidayNotice"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="fixed top-20 left-0 right-0 z-40 bg-gradient-to-r from-amber-700 via-amber-600 to-amber-700 text-white shadow-lg border-b border-amber-500/40 backdrop-blur-md">
                <div class="max-w-container-max mx-auto px-3.5 py-2 flex items-center justify-between gap-2.5">
                    <!-- Left: Icon & Text content -->
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-7 h-7 rounded-full bg-white/15 backdrop-blur-sm flex items-center justify-center text-amber-200 shrink-0 border border-white/20">
                            <span class="material-symbols-outlined text-base animate-pulse">event_busy</span>
                        </div>
                        <div class="min-w-0 text-left">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="font-bold text-[10px] md:text-xs tracking-wide text-white uppercase bg-amber-800/60 px-1.5 py-0.5 rounded border border-amber-500/30 shrink-0">TOKO LIBUR</span>
                                <span class="text-xs md:text-sm font-bold text-amber-100 font-mono">
                                    {{ $activeHoliday->tgl_mulai->format('d M') }} – {{ $activeHoliday->tgl_selesai->format('d M Y') }}
                                </span>
                            </div>
                            <p class="text-[10px] md:text-xs text-amber-100/90 truncate font-normal leading-tight mt-0.5">
                                @if ($activeHoliday->keterangan)
                                    <span class="font-semibold">{{ $activeHoliday->keterangan }}</span> •
                                @endif
                                Pengambilan &amp; pengembalian sewa libur sementara.
                            </p>
                        </div>
                    </div>

                    <!-- Right: Close X Button -->
                    <button @click="showHolidayNotice = false"
                        class="w-6 h-6 rounded-full bg-black/20 hover:bg-black/40 text-white/90 hover:text-white flex items-center justify-center transition-colors shrink-0 border border-white/15"
                        title="Tutup Pemberitahuan">
                        <span class="material-symbols-outlined text-sm">close</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    @include('layouts.landing.navbar')
    @include('partials.member-impersonation')

    <main>
        @yield('content')
    </main>

    @include('layouts.landing.footer')


    <script>
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('main-nav');
            if (window.scrollY > 100) {
                nav.classList.add('scrolled-nav');
                nav.classList.remove('glass-nav');
            } else {
                nav.classList.remove('scrolled-nav');
                nav.classList.add('glass-nav');
            }
        });

        // Intersection Observer for scroll reveal animations
        document.addEventListener('DOMContentLoaded', () => {
            const reveals = document.querySelectorAll('.reveal, .reveal-scale');

            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.05,
                rootMargin: '0px 0px -50px 0px'
            });

            reveals.forEach(el => revealObserver.observe(el));
        });
    </script>
</body>

</html>
