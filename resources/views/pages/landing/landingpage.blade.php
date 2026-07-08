<!-- PANDUAN: Pastikan kamu sudah memanggil font Alfa Slab One di head HTML kamu: -->
<!-- <link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&display=swap" rel="stylesheet"> -->

<header id="beranda" class="relative h-screen w-full flex items-center justify-center overflow-hidden pt-20 md:pt-32">
    <div class="absolute inset-0 z-0">
        <!-- Overlay gradient diperkuat sedikit agar teks putih & logo cokelat tetap kontras dan terbaca jelas -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-stone-900/80 z-10"></div>
        <div class="w-full h-full bg-cover bg-center"
            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBk44CzUfc1Z-UGL2i-Ybvc003hb0qIv4XQj9FPnHjfGNXJVzyaYdkQyDfDLARtNEbL7tFy4X2Z_kZmEMM0VqgdCq8Hvs1Nbh7Tf4EHkoSa9ulcPLuqfR47QWQedhIXCo1j9DS5GxdLq_leCKA2AeKweMclU2uncvzsQf0nJ2MngJnA08LqJt1FstAnGDAA1w4VQl8BZOnBa6WNOFbLJWHWmYgTIm7_L0tfEs2wG-K1HbesG_33Uu0C=s0')">
        </div>
    </div>

    <div
        class="relative z-20 w-full px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto flex justify-center text-center">
        <div class="max-w-3xl flex flex-col items-center">

            <!-- Teks Tagline: Dibuat lebih clean tanpa font tabrakan -->
            <span
                class="inline-block font-sans font-bold text-amber-500 mb-4 md:mb-6 tracking-[0.25em] uppercase opacity-90 text-xs md:text-sm animate-fade-in-up">
                Adventure Begins With Us
            </span>

            <!-- Headline Utama: Menggunakan file logo asli dari Screenshot 2026-07-07 at 15.22.35.png -->
            <h1 class="mb-6 md:mb-8 flex justify-center items-center w-full animate-fade-in animation-delay-200">
                <!-- Teks tersembunyi untuk SEO, gambar untuk visual -->
                <span class="sr-only">R2HikeGear</span>
                <img src="{{ asset('logo.PNG') }}" alt="R2HikeGear Logo"
                    class="h-16 sm:h-24 md:h-32 w-auto object-contain brightness-0 invert-[0.9] sepia-[0.3] saturate-[600%] hue-rotate-[15deg]">
                <!-- Tips: Filter CSS di atas opsional, hanya untuk memaksa logo gambar menjadi warna earth-tan jika file asli Anda berwarna hitam/gelap -->
            </h1>

            <!-- Deskripsi: Dipertajam dengan font yang kontras -->
            <p
                class="text-sm md:text-base font-sans text-stone-200/90 mb-6 max-w-xl leading-relaxed animate-fade-in-up animation-delay-300">
                <img src="{{ asset('r2logo.PNG') }}" alt="R2HikeGear Logo"
                    class="inline-block h-6 md:h-8 w-auto object-contain brightness-0 invert align-middle mr-1.5 -mt-1" />
                hadir sebagai solusi rental perlengkapan outdoor yang fokus pada kualitas, kebersihan, dan perawatan
                unit terbaik. Dengan harga yang ramah di kantong pelajar, mahasiswa, dan komunitas, kami berkomitmen
                membuat petualangan jadi lebih mudah diakses.
            </p>

            <!-- Titik Cabang: Dibuat lebih solid dengan warna aksen alam -->
            <div class="mb-8 md:mb-12 w-full flex flex-col items-center animate-fade-in-up animation-delay-400">
                <p class="text-xs md:text-sm font-semibold mb-3 text-amber-400 tracking-wide uppercase">Kini kami hadir
                    di 2 titik strategis:</p>
                <ul class="space-y-2 text-sm md:text-base text-stone-300 text-left inline-block">
                    <li class="flex items-center gap-2 hover:text-white transition-colors">
                        <span class="text-amber-500">📍</span> <span>Cabang Panji - Situbondo</span>
                    </li>
                    <li class="flex items-center gap-2 hover:text-white transition-colors">
                        <span class="text-amber-500">📍</span> <span>Cabang Prajekan - Bondowoso</span>
                    </li>
                </ul>
            </div>

            <!-- Tombol Aksi: Menggunakan skema warna premium alam (Emerald & Amber) -->
            <div
                class="flex flex-col sm:flex-row gap-4 md:gap-6 w-full sm:w-auto justify-center animate-fade-in-up animation-delay-500">
                <a href="{{ route('katalog.lengkap') }}" wire:navigate
                    class="bg-primary    text-white px-8 md:px-12 py-4 md:py-5 rounded-full font-bold text-sm md:text-base hover:bg-emerald-600 hover:scale-[1.02] transition-all shadow-xl w-full sm:w-auto text-center inline-block">
                    Jelajahi Katalog
                </a>

                <a href="https://wa.me/+6289682736504?text=Halo%20R2HikeGear,%20saya%20ingin%20konsultasi%20mengenai%20penyewaan%20alat%20outdoor..."
                    target="_blank" rel="noopener noreferrer"
                    class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-8 md:px-12 py-4 md:py-5 rounded-full font-bold text-sm md:text-base hover:bg-amber-500 hover:text-stone-950 hover:border-amber-500 transition-all w-full sm:w-auto text-center inline-block">
                    Konsultasi Gratis
                </a>
            </div>
        </div>
    </div>

    <div class="absolute bottom-10 right-margin-desktop z-20 hidden md:block animate-fade-in animation-delay-500">
        <div class="flex flex-col items-center gap-4">
            <div class="w-[1px] h-24 bg-gradient-to-t from-amber-500 to-transparent"></div>
            <span
                class="font-sans text-amber-500 text-[10px] [writing-mode:vertical-lr] tracking-widest uppercase opacity-70">
                Scroll to Explore
            </span>
        </div>
    </div>
</header>

<!-- Why Choose Us - Dioptimalkan untuk Tetap 1 Baris Sejajar -->
<section class="bg-surface py-12 md:py-24 overflow-hidden">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 md:gap-16 items-center">
            <div class="text-center lg:col-span-12">
                <div class="mb-12 md:mb-20 max-w-3xl mx-auto reveal">
                    <span
                        class="font-label-caps text-primary-container mb-3 md:mb-4 block tracking-[0.2em] uppercase text-xs md:text-sm">WHY
                        CHOOSE US</span>
                    <h2 class="text-2xl md:text-4xl font-headline-lg text-primary mb-4 md:mb-6">Kualitas yang
                        Menginspirasi Kepercayaan Petualang Sejati</h2>
                    <p class="text-on-surface-variant text-sm md:text-base font-body-md leading-relaxed">Kami memahami
                        bahwa di alam liar, peralatan Anda adalah garis pertahanan pertama. Itulah mengapa kami hanya
                        menyediakan yang terbaik untuk perjalanan Anda.</p>
                </div>

                <!-- Menggunakan grid-cols-3 langsung dari mobile sampai desktop agar tetap 1 baris berisi 3 kartu tanpa geser -->
                <div class="grid grid-cols-3 gap-2 md:gap-8 w-full">

                    <!-- Kartu 1 -->
                    <div
                        class="p-3 md:p-10 bg-white rounded-xl md:rounded-[2rem] shadow-sm border border-outline-variant/30 hover:border-accent-tan transition-all duration-500 flex flex-col items-center text-center reveal">
                        <!-- Ukuran lingkaran ikon dikecilkan di mobile (h-10 w-10) -->
                        <div
                            class="w-10 h-10 md:w-16 md:h-16 bg-primary-container/5 text-primary rounded-lg md:rounded-2xl flex items-center justify-center mb-3 md:mb-8">
                            <span class="material-symbols-outlined text-xl md:text-3xl">verified</span>
                        </div>
                        <!-- Font headline dikecilkan di mobile (text-[11px] atau text-xs) agar tidak patah baris berantakan -->
                        <h3 class="text-[11px] md:text-xl mb-1 md:mb-4 font-bold text-primary leading-tight">Premium
                            Gear Only</h3>
                        <!-- Teks deskripsi dibuat sangat kecil di mobile agar pas -->
                        <p class="text-on-surface-variant text-[9px] md:text-sm leading-tight md:leading-relaxed">
                            Menyewakan alat dengan brand Lokal dan Internasional.</p>
                    </div>

                    <!-- Kartu 2 -->
                    <div
                        class="p-3 md:p-10 bg-white rounded-xl md:rounded-[2rem] shadow-sm border border-outline-variant/30 hover:border-accent-tan transition-all duration-500 flex flex-col items-center text-center reveal reveal-delay-100">
                        <div
                            class="w-10 h-10 md:w-16 md:h-16 bg-primary-container/5 text-primary rounded-lg md:rounded-2xl flex items-center justify-center mb-3 md:mb-8">
                            <span class="material-symbols-outlined text-xl md:text-3xl">sanitizer</span>
                        </div>
                        <h3 class="text-[11px] md:text-xl mb-1 md:mb-4 font-bold text-primary leading-tight">
                            Professional Maintenance</h3>
                        <p class="text-on-surface-variant text-[9px] md:text-sm leading-tight md:leading-relaxed">Proses
                            sterilisasi & pengecekan standar teknis.</p>
                    </div>

                    <!-- Kartu 3 -->
                    <div
                        class="p-3 md:p-10 bg-white rounded-xl md:rounded-[2rem] shadow-sm border border-outline-variant/30 hover:border-accent-tan transition-all duration-500 flex flex-col items-center text-center reveal reveal-delay-200">
                        <div
                            class="w-10 h-10 md:w-16 md:h-16 bg-primary-container/5 text-primary rounded-lg md:rounded-2xl flex items-center justify-center mb-3 md:mb-8">
                            <span class="material-symbols-outlined text-xl md:text-3xl">flash_on</span>
                        </div>
                        <h3 class="text-[11px] md:text-xl mb-1 md:mb-4 font-bold text-primary leading-tight">No-Hassle
                            Booking</h3>
                        <p class="text-on-surface-variant text-[9px] md:text-sm leading-tight md:leading-relaxed">Sistem
                            reservasi transparan & cepat.</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
