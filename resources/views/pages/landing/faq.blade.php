<!-- FAQ Section -->
<section class="bg-surface py-5 md:py-10">
    <div class="max-w-4xl mx-auto px-margin-mobile md:px-margin-desktop">
        <!-- Header -->
        <div class="text-center mb-4 md:mb-8 reveal">
            <span class="text-[10px] font-bold tracking-[0.2em] text-accent-tan mb-2 block uppercase">Common
                Questions</span>
            <h2 class="text-2xl md:text-3xl font-bold text-primary">Informasi Penting (FAQ)</h2>
        </div>

        <!-- Accordion Container (Menggunakan transisi CSS murni via Alpine) -->
        <div class="space-y-4" x-data="{ activeAccordion: 0 }">

            <!-- Pertanyaan 1 -->
            <div
                class="bg-white rounded-2xl border border-outline-variant/30 overflow-hidden transition-all duration-300 shadow-sm reveal">
                <button @click="activeAccordion = (activeAccordion === 1 ? 0 : 1)" type="button"
                    class="w-full p-6 text-left flex justify-between items-center group focus:outline-none select-none">
                    <span class="font-semibold text-base md:text-lg text-primary">
                        Bagaimana jika alat rusak saat pemakaian?
                    </span>
                    <div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center transition-all duration-300 shrink-0"
                        :class="activeAccordion === 1 ? 'bg-primary text-white rotate-45' :
                            'group-hover:bg-primary group-hover:text-white'">
                        <span class="material-symbols-outlined text-lg">add</span>
                    </div>
                </button>

                <!-- Wrapper Animasi Tinggi Murni Tailwind -->
                <div class="transition-all duration-300 ease-in-out overflow-hidden"
                    :class="activeAccordion === 1 ? 'max-h-[500px] opacity-100 border-t border-outline-variant/10' :
                        'max-h-0 opacity-0'">
                    <div class="p-6 text-sm text-on-surface-variant/90 leading-relaxed bg-surface-container-lowest/50">
                        Penyewa bertanggung jawab penuh atas kondisi alat selama masa sewa. Jika terjadi kerusakan
                        ringan akibat pemakaian wajar, akan dikenakan biaya servis sesuai tingkat kerusakan. Namun, jika
                        alat rusak parah (tidak bisa digunakan lagi) atau hilang, penyewa wajib mengganti dengan unit
                        yang sama atau membayar denda seharga nilai barang tersebut. Kami selalu mengecek kondisi alat
                        bersama penyewa saat pengambilan dan pengembalian.
                    </div>
                </div>
            </div>

            <!-- Pertanyaan 2 -->
            <div
                class="bg-white rounded-2xl border border-outline-variant/30 overflow-hidden transition-all duration-300 shadow-sm reveal reveal-delay-100">
                <button @click="activeAccordion = (activeAccordion === 2 ? 0 : 2)" type="button"
                    class="w-full p-6 text-left flex justify-between items-center group focus:outline-none select-none">
                    <span class="font-semibold text-base md:text-lg text-primary">
                        Apakah ada biaya denda keterlambatan?
                    </span>
                    <div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center transition-all duration-300 shrink-0"
                        :class="activeAccordion === 2 ? 'bg-primary text-white rotate-45' :
                            'group-hover:bg-primary group-hover:text-white'">
                        <span class="material-symbols-outlined text-lg">add</span>
                    </div>
                </button>

                <div class="transition-all duration-300 ease-in-out overflow-hidden"
                    :class="activeAccordion === 2 ? 'max-h-[500px] opacity-100 border-t border-outline-variant/10' :
                        'max-h-0 opacity-0'">
                    <div class="p-6 text-sm text-on-surface-variant/90 leading-relaxed bg-surface-container-lowest/50">
                        Ya, ada. Keterlambatan pengembalian akan dikenakan denda per jam. Perhitungan denda yaitu: <br>
                        <span
                            class="inline-block bg-surface-container my-2 px-3 py-1.5 rounded-lg font-mono text-xs text-primary border border-outline-variant/20">
                            Total Sewa / 24 Jam = Denda Perjam
                        </span><br>
                        Jika Anda sekiranya akan terlambat, mohon segera konfirmasi ke admin kami minimal 3 jam sebelum
                        masa sewa habis agar tidak mengganggu jadwal penyewa berikutnya yang sudah booking.
                    </div>
                </div>
            </div>

            <!-- Pertanyaan 3 -->
            <div
                class="bg-white rounded-2xl border border-outline-variant/30 overflow-hidden transition-all duration-300 shadow-sm reveal reveal-delay-200">
                <button @click="activeAccordion = (activeAccordion === 3 ? 0 : 3)" type="button"
                    class="w-full p-6 text-left flex justify-between items-center group focus:outline-none select-none">
                    <span class="font-semibold text-base md:text-lg text-primary">
                        Apa jaminan yang harus ditinggalkan?
                    </span>
                    <div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center transition-all duration-300 shrink-0"
                        :class="activeAccordion === 3 ? 'bg-primary text-white rotate-45' :
                            'group-hover:bg-primary group-hover:text-white'">
                        <span class="material-symbols-outlined text-lg">add</span>
                    </div>
                </button>

                <div class="transition-all duration-300 ease-in-out overflow-hidden"
                    :class="activeAccordion === 3 ? 'max-h-[500px] opacity-100 border-t border-outline-variant/10' :
                        'max-h-0 opacity-0'">
                    <div class="p-6 text-sm text-on-surface-variant/90 leading-relaxed bg-surface-container-lowest/50">
                        Sebagai jaminan sewa, Anda wajib meninggalkan kartu identitas asli yang masih berlaku, seperti
                        <strong class="font-semibold text-primary">KTP, SIM, atau Kartu Tanda Mahasiswa (KTM)</strong>.
                        Nama pada kartu identitas harus sesuai dengan nama penyewa yang melakukan registrasi. Jaminan
                        akan kami kembalikan utuh setelah semua perlengkapan kembali dalam kondisi baik.
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Final CTA Section -->
<section class="relative bg-primary py-20 overflow-hidden">
    <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]">
    </div>

    <div
        class="max-w-container-max mx-auto px-margin-mobile flex flex-col items-center text-center relative z-10 reveal-scale">

        <span class="text-[10px] font-medium tracking-[0.25em] text-accent-tan uppercase mb-4 opacity-90">
            Layanan Konsultasi
        </span>

        <h2 class="text-2xl md:text-4xl font-semibold text-white mb-4 max-w-xl tracking-tight leading-snug">
            Ada pertanyaan sebelum mendaki?
        </h2>

        <p class="text-xs md:text-sm text-white/70 mb-8 max-w-md leading-relaxed font-light">
            Konsultasikan kebutuhan alat, konfirmasi ketersediaan stok, atau diskusikan rencana perjalanan Anda langsung
            bersama tim kami.
        </p>

        <a href="https://wa.me/+6289682736504?text=Halo%20R2HikeGear,%20saya%20mau%20tanya%20tentang%20rental%20alat%20outdoor..."
            target="_blank" rel="noopener noreferrer"
            class="inline-flex items-center justify-center gap-2.5 bg-accent-tan text-primary px-8 py-3.5 rounded-xl font-semibold text-xs uppercase tracking-wider hover:bg-white transition-all shadow-lg active:scale-95 duration-150">
            <span class="material-symbols-outlined text-base">chat</span>
            Hubungi via WhatsApp
        </a>

    </div>
</section>
