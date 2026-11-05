<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>R2Admin - HikeGear Dashboard</title>
    <script>
        // Apply the saved layout before the browser paints the page.
        (() => {
            let open = window.innerWidth >= 768;
            try { if (open) open = localStorage.getItem('admin-sidebar-open') !== 'false'; } catch (e) {}
            document.documentElement.dataset.adminSidebar = open ? 'open' : 'closed';
        })();
    </script>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-primary-container": "#f0cba0",
                        "surface-variant": "#eae1da",
                        "tertiary-container": "#5b5a57",
                        "on-secondary-fixed-variant": "#54442a",
                        "surface-container": "#f6ece5",
                        "outline-variant": "#d2c4b7",
                        "tertiary": "#434340",
                        "secondary-container": "#f5dcb9",
                        "secondary": "#6d5c40",
                        "error-container": "#ffdad6",
                        "primary-container": "#705532",
                        "tertiary-fixed-dim": "#c8c6c2",
                        "on-secondary-fixed": "#251904",
                        "surface-container-low": "#fbf2eb",
                        "on-tertiary-fixed-variant": "#474744",
                        "on-primary-fixed": "#2a1800",
                        "surface-container-lowest": "#ffffff",
                        "outline": "#80756a",
                        "on-error": "#ffffff",
                        "on-surface-variant": "#4e453c",
                        "primary-fixed-dim": "#e5c095",
                        "on-primary": "#ffffff",
                        "tertiary-fixed": "#e5e2de",
                        "on-tertiary-fixed": "#1c1c1a",
                        "on-secondary": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "on-secondary-container": "#726044",
                        "surface-tint": "#755936",
                        "on-primary-fixed-variant": "#5b4221",
                        "on-tertiary-container": "#d4d1ce",
                        "on-background": "#1f1b17",
                        "surface-dim": "#e1d8d2",
                        "primary-fixed": "#ffddb6",
                        "surface-container-high": "#f0e6e0",
                        "on-surface": "#1f1b17",
                        "error": "#ba1a1a",
                        "secondary-fixed": "#f7dfbc",
                        "inverse-primary": "#e5c095",
                        "secondary-fixed-dim": "#dac3a1",
                        "background": "#fff8f4",
                        "surface-container-highest": "#eae1da",
                        "inverse-on-surface": "#f9efe8",
                        "on-error-container": "#93000a",
                        "surface-bright": "#fff8f4",
                        "primary": "#563e1d",
                        "surface": "#fff8f4",
                        "inverse-surface": "#34302b"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-mobile": "20px",
                        "stack-md": "24px",
                        "container-max": "1280px",
                        "stack-lg": "48px",
                        "gutter": "24px",
                        "stack-sm": "12px",
                        "margin-desktop": "64px",
                        "base": "8px"
                    },
                    "fontFamily": {
                        "sans": ["Inter", "sans-serif"],
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-xl": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-caps": ["Inter"],
                        "button": ["Inter"],
                        "body-md": ["Inter"]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #fff8f4;
            color: #1f1b17;
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .progress-circle {
            --percentage: 0;
            background: radial-gradient(closest-side, #fbf2eb 79%, transparent 80% 100%),
                conic-gradient(#563e1d calc(var(--percentage) * 1%), #eae1da 0);
        }

        .active-nav {
            background-color: #705532;
            color: #ffffff;
        }
        .admin-sidebar { position: fixed; inset: 0 auto 0 0; z-index: 50; width: 256px; flex-shrink: 0; transform: translateX(-100%); }
        html[data-admin-sidebar="open"] .admin-sidebar { transform: translateX(0); }
        @media (min-width: 768px) {
            .admin-sidebar { position: relative; margin-left: -256px; }
            html[data-admin-sidebar="open"] .admin-sidebar { margin-left: 0; }
        }
        @media (prefers-reduced-motion: reduce) { .admin-sidebar { transition: none; } }
    </style>
    @include('partials.program-style')
</head>

<body class="bg-surface text-on-surface">
    <div class="flex h-screen overflow-hidden" x-data="{
            sidebarOpen: document.documentElement.dataset.adminSidebar === 'open',
            desktop: window.innerWidth >= 768,
            init() {
                this.$watch('sidebarOpen', (open) => {
                    document.documentElement.dataset.adminSidebar = open ? 'open' : 'closed';
                    if (this.desktop) { try { localStorage.setItem('admin-sidebar-open', String(open)); } catch (e) {} }
                });
            },
            resizeSidebar() {
                const desktop = window.innerWidth >= 768;
                if (desktop === this.desktop) return;
                this.desktop = desktop;
                let open = desktop;
                try { if (desktop) open = localStorage.getItem('admin-sidebar-open') !== 'false'; } catch (e) {}
                this.sidebarOpen = open;
            }
        }" @resize.window.debounce.150ms="resizeSidebar()" @keydown.escape.window="sidebarOpen = false">
        <!-- Mobile Sidebar Backdrop Overlay -->
        <div x-show="sidebarOpen && !desktop" x-transition:opacity @click="sidebarOpen = false"
            class="fixed inset-0 bg-black/40 z-40 md:hidden" style="display: none;"></div>

        {{-- side bar --}}
        @include('layouts.admin.sidebar')
        <!-- Main Content -->
        <main class="flex-1 min-w-0 overflow-y-auto scrollbar-hide flex flex-col">

            @if(request()->routeIs('admin.members.*','admin.leaderboard','admin.vouchers*','admin.point-rules*','admin.rentals.*','admin.reports.*') && !request()->routeIs('admin.members.index','admin.members.show','admin.leaderboard','admin.vouchers','admin.point-rules','admin.reports.stock'))
            <div class="flex items-center gap-3 p-4 border-b border-outline-variant bg-white"><button type="button" @click="sidebarOpen = !sidebarOpen" aria-label="Buka atau tutup sidebar" aria-controls="admin-sidebar" :aria-expanded="sidebarOpen"><span class="material-symbols-outlined">menu</span></button><span class="text-sm font-semibold">R2HikeGear Admin</span></div>
            @endif
            {{-- content --}}
            @yield('content')

            {{-- footer --}}
            @include('layouts.admin.footer')
        </main>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        // Minimal micro-interactions for a professional feel
        document.querySelectorAll('a, button').forEach(el => {
            el.addEventListener('mousedown', () => {
                el.style.opacity = '0.7';
                el.style.transform = 'scale(0.99)';
            });
            el.addEventListener('mouseup', () => {
                el.style.opacity = '1';
                el.style.transform = 'scale(1)';
            });
            el.addEventListener('mouseleave', () => {
                el.style.opacity = '1';
                el.style.transform = 'scale(1)';
            });
        });
    </script>
</body>

</html>
