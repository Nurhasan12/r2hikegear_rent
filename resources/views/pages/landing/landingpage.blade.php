<!-- PANDUAN: Pastikan kamu sudah memanggil font Alfa Slab One di head HTML kamu: -->
<!-- <link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&display=swap" rel="stylesheet"> -->

<header class="relative h-screen w-full flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 hero-gradient z-10"></div>
        <!-- Diganti ke Unsplash HD agar tidak buram di layar manapun -->
        <div class="w-full h-full bg-cover bg-center"
            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBk44CzUfc1Z-UGL2i-Ybvc003hb0qIv4XQj9FPnHjfGNXJVzyaYdkQyDfDLARtNEbL7tFy4X2Z_kZmEMM0VqgdCq8Hvs1Nbh7Tf4EHkoSa9ulcPLuqfR47QWQedhIXCo1j9DS5GxdLq_leCKA2AeKweMclU2uncvzsQf0nJ2MngJnA08LqJt1FstAnGDAA1w4VQl8BZOnBa6WNOFbLJWHWmYgTIm7_L0tfEs2wG-K1HbesG_33Uu0C=s0')">
        </div>
    </div>
    <div class="relative z-20 w-full px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <div class="max-w-3xl">
            <!-- Teks: Adventure Begins With R2HikeGear -->
            <span
                class="inline-block font-label-caps text-accent-tan mb-4 md:mb-6 tracking-[0.2em] md:tracking-[0.3em] uppercase opacity-90 text-xs md:text-sm">
                Adventure Begins With <span style="font-family: 'Alfa Slab One', cursive;"
                    class="tracking-normal text-white">R2</span>HikeGear
            </span>

            <!-- Headline Utama (Ukuran mobile disesuaikan agar tidak pecah/berantakan) -->
            <h1 class="text-white mb-6 md:mb-8 leading-none text-5xl md:text-7xl">
                <span style="font-family: 'Alfa Slab One', cursive;" class="text-accent-tan">R2</span>HikeGear
            </h1>

            <!-- Paragraf Pertama (Utuh) -->
            <p class="text-sm md:text-base font-body-lg text-white/70 mb-6 max-w-xl leading-relaxed">
                R2HikeGear hadir sebagai solusi rental perlengkapan outdoor yang fokus pada kualitas, kebersihan, dan
                perawatan unit terbaik. Dengan harga yang ramah di kantong pelajar, mahasiswa, dan komunitas, kami
                berkomitmen membuat petualangan dan pendakian jadi lebih mudah diakses oleh siapa saja.
            </p>

            <!-- Paragraf Kedua & List Cabang (Utuh, diatur rapi untuk mobile) -->
            <div class="mb-8 md:mb-12 text-white/80">
                <p class="text-xs md:text-sm font-body-md mb-3 text-accent-tan font-semibold">Kini kami hadir di 2 titik
                    strategis untuk melayani Anda:</p>
                <ul class="space-y-2 text-sm md:text-base font-body-lg">
                    <li class="flex items-center gap-2">
                        <span>• 📍</span> <span>Cabang Panji - Situbondo</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span>• 📍</span> <span>Cabang Prajekan - Bondowoso</span>
                    </li>
                </ul>
            </div>

            <!-- Tombol Aksi Bawaan Layout (Responsif: Vertikal di mobile, horizontal di desktop) -->
            <div class="flex flex-col sm:flex-row gap-4 md:gap-6">
                <button
                    class="bg-primary text-white px-8 md:px-12 py-4 md:py-5 rounded-full font-button text-sm md:text-base hover:bg-primary-container transition-all shadow-2xl w-full sm:w-auto">
                    Jelajahi Katalog
                </button>
                <button
                    class="bg-white/5 backdrop-blur-sm border border-white/20 text-white px-8 md:px-12 py-4 md:py-5 rounded-full font-button text-sm md:text-base hover:bg-white hover:text-primary transition-all w-full sm:w-auto">
                    Konsultasi Gratis
                </button>
            </div>
        </div>
    </div>
    <div class="absolute bottom-10 right-margin-desktop z-20 hidden md:block">
        <div class="flex flex-col items-center gap-4">
            <div class="w-[1px] h-24 bg-gradient-to-t from-accent-tan to-transparent"></div>
            <span
                class="font-label-caps text-accent-tan text-[10px] [writing-mode:vertical-lr] tracking-widest uppercase opacity-60">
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
                <div class="mb-12 md:mb-20 max-w-3xl mx-auto">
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
                        class="p-3 md:p-10 bg-white rounded-xl md:rounded-[2rem] shadow-sm border border-outline-variant/30 hover:border-accent-tan transition-all duration-500 flex flex-col items-center text-center">
                        <!-- Ukuran lingkaran ikon dikecilkan di mobile (h-10 w-10) -->
                        <div
                            class="w-10 h-10 md:w-16 md:h-16 bg-primary-container/5 text-primary rounded-lg md:rounded-2xl flex items-center justify-center mb-3 md:mb-8">
                            <span class="material-symbols-outlined text-xl md:text-3xl">verified</span>
                        </div>
                        <!-- Font headline dikecilkan di mobile (text-[11px] atau text-xs) agar tidak patah baris berantakan -->
                        <h3 class="text-[11px] md:text-xl mb-1 md:mb-4 font-bold text-primary leading-tight">Premium
                            Gear Only</h3>
                        <!-- Teks deskripsi dibuat sangat kecil di mobile agar pas -->
                        <p class="text-on-surface-variant text-[9px] md:text-sm leading-tight md:leading-relaxed">Hanya
                            menyewakan brand internasional ternama.</p>
                    </div>

                    <!-- Kartu 2 -->
                    <div
                        class="p-3 md:p-10 bg-white rounded-xl md:rounded-[2rem] shadow-sm border border-outline-variant/30 hover:border-accent-tan transition-all duration-500 flex flex-col items-center text-center">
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
                        class="p-3 md:p-10 bg-white rounded-xl md:rounded-[2rem] shadow-sm border border-outline-variant/30 hover:border-accent-tan transition-all duration-500 flex flex-col items-center text-center">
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
