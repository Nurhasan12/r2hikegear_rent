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
</head>

<body class="bg-background text-on-surface font-body-md overflow-x-hidden selection:bg-accent-tan/30">

    @include('layouts.landing.navbar')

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
