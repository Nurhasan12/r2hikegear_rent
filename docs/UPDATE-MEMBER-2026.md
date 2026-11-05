# Update Rental R2HikeGear — program member

Implementasi PRD 3 November 2026 pada aplikasi Laravel yang sudah ada. Transaksi tetap memakai `sewas` dan `sewa_items`; produk, cabang, WhatsApp, cuci H+1, dan panel admin lama tetap dipakai.

## Fitur dan halaman

| Fitur | Lokasi / penggunaan |
| --- | --- |
| Diskon produk | Admin → Katalog Produk → Tambah/Edit Alat. Persentase 0–100 dengan dua desimal, centang Diskon aktif. Harga normal, label diskon, dan harga akhir tampil di katalog dan `/produk/{id}`. |
| Reservasi dan barang keluar | Admin → Reservasi & Barang Keluar. Lihat alokasi tanggal tertentu, barang belum kembali, dan konflik kapasitas. Klik kode transaksi untuk rincian jadwal harian serta log fisik. |
| Akun member | `/member/register`, `/member/login`, `/member`. Nomor HP + kata sandi, profil, transaksi pribadi, poin, dan voucher. Email wajib untuk pemulihan kata sandi melalui konfigurasi email proyek. |
| Poin | Penghasilan setelah selesai **dan** lunas. Member mengajukan penukaran dari transaksi pada dashboard; admin menyetujui dari detail member/transaksi. |
| Manajemen member | Admin → Member. Pencarian nomor HP, detail akun, riwayat transaksi/poin/voucher, status aktif/nonaktif, koreksi poin beralasan. Admin memeriksa data dari panel sendiri; tidak ada login sebagai member/impersonation. |
| Voucher | Admin → Voucher Member. Kode, nominal/persentase, batas potongan, minimum, periode, kuota, batas per member, penerima, aktif/nonaktif. Member memasukkan kode pada pengajuan sewa. |
| Leaderboard | Admin → Leaderboard Member. Filter 7/30 hari atau rentang tanggal; urutkan jumlah transaksi selesai dan lunas atau total nilai sewa bersih. |
| Tren harian | Dashboard admin. Dua grafik berbeda satuan, angka saat titik dipilih, tabel harian, ringkasan, loading/error/empty state. Seluruh data berasal dari database. |

Klik nama penyewa pada daftar Permintaan Sewa/Penyewa untuk membuka halaman detail transaksi. Di sana admin dapat mengonfirmasi, menyerahkan barang, memeriksa pengembalian per produk, mencatat pelunasan, dan melakukan refund. Pembayaran dan status barang merupakan dua hal terpisah.

## Menjalankan update

Gunakan PHP dan dependensi yang sudah dikonfigurasi proyek. Tidak ada layanan SMS/OTP, dependensi frontend baru, atau payment gateway baru.

```sh
php artisan migrate
npm run build
php artisan view:clear
```

Migrasi baru: `2026_11_03_000001_add_membership_and_rental_controls.php`. Jalankan pada koneksi database lingkungan yang memang hendak diperbarui. Migrasi hanya menambah kolom/tabel dan mempertahankan baris bisnis lama. Perubahan data awal yang disengaja:

- Akun yang sudah ada diberi role `admin`, mempertahankan hak akses sebelum pemisahan role. Pendaftaran publik baru hanya membuat role `member`; field role dari request diabaikan. Pendaftaran Fortify generik dinonaktifkan untuk menggantinya dengan alur member bernomor HP.
- Produk lama berstatus `Perbaikan` tetapi jumlah perbaikan masih nol diberi jumlah perbaikan sebesar total stok, agar flag lama tidak membuat barang rusak menjadi siap sewa.
- Transaksi lama tidak ditautkan ke member berdasarkan nomor HP, tidak dianggap otomatis lunas, dan tidak memperoleh poin historis otomatis. Harga item lama tetap dipertahankan.

Jangan memakai `migrate:fresh` untuk database bisnis. Setelah program dipakai, utamakan migrasi perbaikan ke depan; rollback menghapus struktur program member beserta data program di dalamnya.

Admin lama tetap masuk melalui `/login`. Pembuatan/promosi admin tambahan harus dilakukan melalui operator tepercaya, bukan form pendaftaran publik. Konfigurasi email pemulihan tetap menggunakan `MAIL_*` proyek; tidak ada pengiriman OTP maupun penyedia OTP yang dipasang.

## Aturan implementasi dan asumsi sementara

### Harga dan promo

- Semua uang adalah rupiah integer. Diskon produk disimpan dalam basis point: `2500` = 25%. Pembulatan setengah ke atas dilakukan pada harga per unit sebelum jumlah × durasi.
- Harga pengajuan masih sementara; saat konfirmasi baru, server membaca promo yang berlaku lalu menyimpan harga normal, persentase, harga akhir, dan aturan pengumpulan poin. Booking lama sebelum update mempertahankan harga item yang sudah tersimpan.
- Perubahan katalog tidak mengubah transaksi terkonfirmasi. Edit transaksi menggunakan harga item tersimpan untuk produk yang sama. Produk baru dalam edit memakai harga saat penambahan.
- Diskon produk boleh digabung dengan voucher **atau** poin. Voucher dan poin tidak boleh dipakai bersamaan. Voucher diperiksa lagi dan kuotanya dialokasikan saat konfirmasi, dalam transaksi database yang sama.
- Perubahan nilai transaksi setelah voucher dipakai dikunci agar syarat minimum dan kuota tidak berubah diam-diam. Transaksi lunas/selesai/batal juga dikunci dari edit keuangan; refund/koreksi menggunakan catatan terpisah.
- Satu transaksi dibatasi Rp2 miliar. Voucher persentase berupa bilangan bulat 1–100; diskon produk mendukung dua angka desimal.

### Stok dan waktu

- Definisi durasi lama dipertahankan: selisih tanggal, minimal satu hari. Batas alokasi tanggal inklusif; dua penyewaan yang berbagi tanggal pengembalian/pengambilan berbagi kapasitas pada hari itu. Pencatatan jam dan tenggat efektif 24 jam × durasi dari pengambilan aktual tetap tersedia.
- Status `pending` dan `booking` mengalokasikan stok; pending tidak memiliki kedaluwarsa otomatis. Admin perlu menolak/membatalkan permintaan yang tidak jadi.
- Perhitungan memakai puncak alokasi simultan dalam periode, bukan menjumlahkan reservasi yang saling terpisah. Sewa multi hari tetap satu transaksi, tanpa pengurangan stok berulang, pendapatan, atau poin ganda.
- Sewa aktif yang belum melewati tenggat memakai jadwal kembali efektif. Setelah lewat tenggat tetapi belum kembali, barang menahan kapasitas periode berikutnya sampai admin memproses pengembalian; halaman stok menampilkan konflik yang diakibatkannya.
- Pembatalan saat barang sudah keluar tidak membebaskan barang fisik. Status tetap batal, tetapi stok tertahan sampai pengembaliannya dicatat dari detail transaksi.
- Pengembalian mencatat jumlah rusak, menunggu pemeriksaan, dan catatan kondisi per jenis produk. Sisanya dinyatakan baik oleh admin. Barang baik mengikuti cuci H+1 atau langsung siap sesuai pilihan. Barang rusak masuk `stock_perbaikan`; barang belum diperiksa masuk `stock_inspection`. Keduanya tetap tertahan sampai admin memperbarui inventaris setelah perbaikan/pemeriksaan.
- Pencucian otomatis H+1 tidak memerlukan scheduler: ketersediaan dihitung dari tanggal selesai cuci. Sinkronisasi tampilan dilakukan saat akses dashboard dan perubahan sewa.
- Pergerakan fisik keluar/kembali disimpan terpisah di `stock_movements`, satu catatan per produk dan jenis per transaksi. Riwayat lama tetap terbaca dari tanggal aktual sebelumnya, tanpa membuat log fisik palsu.

### Poin dan koreksi

- Poin disimpan sebagai **integer berskala empat desimal**, bukan floating point: `275000` unit = 27,5000 poin. Ledger menyimpan delta dan saldo sebelum/sesudah dalam skala yang sama. Tampilan memakai koma desimal; input angka menerima titik, misalnya `7.5`.
- Aturan awal: Rp10.000 = 1 poin; minimum dan kelipatan 20 poin = Rp5.000. Rasio yang menghasilkan lebih dari empat desimal dipotong ke empat desimal; rasio awal menghasilkan nilai tepat. Dasar penghasilan adalah nilai sewa setelah semua potongan dan refund; tidak ada deposit/denda/pengiriman dalam dasar tersebut.
- Aturan baru mempunyai tanggal berlaku dan tidak menimpa versi lama. Transaksi terkonfirmasi menyimpan snapshot aturan. Permintaan penukaran juga menyimpan aturan dan nilai potongan yang digunakan.
- Poin diproses satu kali setelah status selesai dan lunas; kunci unik ledger dan penanda pemrosesan mencegah pemberian ulang. Member yang nonaktif saat memenuhi kedua syarat dilewati dan tidak mendapat pemberian susulan ketika diaktifkan lagi.
- Permintaan penukaran belum mengurangi saldo atau tagihan. Persetujuan admin memeriksa saldo terbaru, memotong poin, dan mengubah tagihan secara atomik. Saldo yang sudah dipakai tidak dapat dipakai ulang. Penukaran harus dapat digunakan penuh dan tidak menghasilkan kembalian.
- Penolakan menutup permintaan pada transaksi tersebut. Bila perlu pengajuan baru, admin dan member menyelesaikan pembatalan/pengajuan transaksi baru; tidak ada perubahan diam-diam atas permintaan yang telah diputuskan.
- Koreksi manual wajib beralasan; request key mencegah klik ganda. Koreksi/pembalikan menambah ledger baru, tidak menghapus riwayat. Poin tidak mempunyai tanggal kedaluwarsa.
- Pembatalan mengembalikan poin yang digunakan tepat sekali. Pembatalan transaksi lunas/selesai ditolak; gunakan refund.
- **Kebijakan refund sementara:** nominal yang dikirim adalah total refund kumulatif. Refund sebagian menarik penghasilan poin proporsional. Refund penuh juga mengembalikan poin yang dipakai dan melepaskan penggunaan voucher tepat sekali. Jika penarikan poin akan membuat saldo negatif karena poin sudah dipakai, seluruh refund ditolak tanpa perubahan parsial. Admin harus menyelesaikan saldo melalui koreksi beralasan sebelum mengulangi refund. Tidak ada penghapusan selisih atau saldo negatif otomatis.
- Akun dan produk dengan riwayat bisnis tidak dapat dihapus; gunakan status nonaktif member atau inventaris yang sesuai agar riwayat tetap utuh.

### Pengakuan laporan

- Hanya `completed` + lunas yang belum direfund penuh dihitung. Transaksi bernilai nol karena promo/poin tetap dihitung sampai ada catatan refund penuh. Waktu pengakuan pertama = waktu yang lebih akhir antara status selesai dan pelunasan; request berulang tidak memindahkan hari pengakuan.
- Timestamp mengikuti timezone aplikasi, kemudian dikelompokkan menurut Asia/Jakarta. Filter tanggal inklusif mencakup awal sampai akhir hari lokal. Rentang laporan dibatasi maksimal 367 hari.
- Refund mengurangi hari pengakuan asal. Refund penuh dikecualikan dari jumlah dan rata-rata; refund sebagian tetap satu transaksi dengan nilai bersih tersisa. Hari kosong bernilai nol; ringkasan dan grafik memakai himpunan data yang sama.
- Untuk sewa lama yang sudah selesai dan kemudian ditandai lunas oleh admin, tanggal selesai menggunakan waktu kembali aktual atau waktu update lama sebagai fallback. Tidak ada pemberian poin historis otomatis.
- Kartu pendapatan/kas lama tetap memakai definisi operasional sebelumnya (`active`/`completed` + pemasukan manual, berdasarkan tanggal mulai sewa). Grafik baru adalah nilai penyewaan selesai dan lunas, **bukan** arus kas. Karena sumber/definisinya berbeda, angka kartu lama dan grafik tidak selalu sama.

## Konsistensi dan konkurensi

`BusinessTransaction` menulis satu baris mutex database **sebelum membaca** keadaan bisnis. Checkout, konfirmasi/edit/status sewa, perubahan inventaris, voucher, aturan, dan saldo memakai mekanisme yang sama. MySQL/InnoDB memperoleh row lock; SQLite memperoleh write lock. Operasi diserialkan untuk volume rental saat ini, dengan retry transaksi Laravel. Constraint unik melindungi identitas HP/kode voucher, ledger idempoten, penggunaan voucher, penukaran per sewa, dan pergerakan fisik.

Semua endpoint admin memakai middleware role di server. Endpoint member mengambil akun dari sesi dan memeriksa kepemilikan transaksi, tidak memakai `member_id` dari request sebagai otoritas. OTP tidak dipakai; autentikasi member dengan kata sandi juga menghormati two-factor bila diaktifkan lewat pengaturan keamanan proyek.

## Pemeriksaan

```sh
vendor/bin/pest
vendor/bin/pint --test
composer types:check
npm run build
php artisan view:cache
```

Untuk lingkungan sandbox yang membatasi worker/socket PHPStan, pemeriksaan setara tanpa worker dapat dijalankan dengan:

```sh
php -d memory_limit=1G vendor/bin/phpstan analyse --debug --no-progress
```

`tests/Feature/RentalProgramTest.php` mencakup autentikasi/isolasi akun, harga dan pembulatan, stok, poin proporsional/idempoten, saldo/kelipatan/persetujuan, versi aturan, voucher, refund, leaderboard, dan batas tengah malam lokal. `tests/Integration/ProgramConcurrencyTest.php` menjalankan dua proses PHP dengan database SQLite file terpisah untuk checkout, konfirmasi, dan persetujuan poin, serta menguji upgrade data lama. Database bisnis tidak dipakai untuk test tersebut.

Pemeriksaan MySQL produksi dan deployment terpisah dari pemeriksaan lokal ini. Kebijakan/asumsi sementara di atas tetap perlu ditinjau pemilik program sebelum digunakan di produksi.

## Hasil verifikasi lokal

- 76 test lulus, 331 assertion, tanpa test dilewati; termasuk dua proses bersamaan dan upgrade struktur lama.
- `vendor/bin/pint --test` lulus; beberapa berkas lama hanya dirapikan formatnya agar pemeriksaan proyek konsisten.
- PHPStan lulus tanpa error dalam mode satu proses (`--debug`, batas memori 1 GB). Izin menjalankan ulang worker standar di luar sandbox ditolak; pemeriksaan akhir memakai mode satu proses.
- `npm run build`, kompilasi Blade, dan `git diff --check` lulus.
- UI login/dashboard member, chart admin, leaderboard, dan detail member diperiksa melalui browser dengan database uji terpisah.
- Migrasi telah diterapkan pada MySQL **lokal** yang dikonfigurasi proyek. Lima migrasi Agustus yang belum tercatat dibuat aman untuk struktur yang sudah ada; tabel/kolom lama dilewati, lalu status migrasi dicatat.
- Jumlah data sebelum/sesudah tetap sama: 4 akun lama, 59 produk, 182 sewa, 531 detail sewa, 62 transaksi keuangan, dan 1 konfigurasi libur. Tidak ada pengaitan member atau pemberian poin historis otomatis.
- Server preview sementara dihentikan setelah QA. Situs lokal yang sudah berjalan menggunakan database bisnis dan fitur hasil migrasi; contoh akun/data preview tidak dimasukkan ke sana.

## Berkas perubahan

`prd.md` tetap milik pengguna dan tidak diubah. Berkas utama implementasi meliputi migrasi November, layanan `RentalService`, `InventoryService`, `LoyaltyService`, `RentalReportService`, middleware role, controller/halaman member dan admin, route, serta pengujian program dan konkurensi. Perubahan model/controller lama juga melengkapi tipe untuk PHPStan. Berkas test lama selain registrasi dan seeder/provider lama hanya dirapikan formatnya bila tidak memerlukan perubahan fungsi.

<details>
<summary>Daftar lengkap berkas baru dan berubah untuk update ini</summary>

```text
README.md
app/Http/Controllers/AdminMemberController.php
app/Http/Controllers/DashboardController.php
app/Http/Controllers/KatalogController.php
app/Http/Controllers/KeuanganController.php
app/Http/Controllers/LandingController.php
app/Http/Controllers/MemberAuthController.php
app/Http/Controllers/MemberController.php
app/Http/Controllers/PenyewaController.php
app/Http/Controllers/ProductController.php
app/Http/Controllers/RentalControlController.php
app/Http/Controllers/RequestController.php
app/Http/Controllers/VoucherController.php
app/Http/Middleware/RequireAdmin.php
app/Http/Middleware/RequireMember.php
app/Models/Katalog.php
app/Models/PointLedger.php
app/Models/PointRedemption.php
app/Models/PointRule.php
app/Models/Product.php
app/Models/Sewa.php
app/Models/SewaItem.php
app/Models/StockMovement.php
app/Models/StoreHoliday.php
app/Models/TransaksiKeuangan.php
app/Models/User.php
app/Models/Voucher.php
app/Models/VoucherUse.php
app/Providers/AppServiceProvider.php
app/Providers/FortifyServiceProvider.php
app/Services/BusinessTransaction.php
app/Services/InventoryService.php
app/Services/LoyaltyService.php
app/Services/RentalReportService.php
app/Services/RentalService.php
app/Support/PhoneNumber.php
app/Support/PointAmount.php
bootstrap/app.php
composer.json
config/fortify.php
database/factories/UserFactory.php
database/migrations/2026_08_06_190000_create_transaksi_keuangans_table.php
database/migrations/2026_08_06_200000_add_jam_columns_to_sewas_table.php
database/migrations/2026_08_06_210000_add_cuci_columns_to_sewas_table.php
database/migrations/2026_08_06_220000_add_cuci_perbaikan_stock_to_products_table.php
database/migrations/2026_08_06_230000_create_store_holidays_table.php
database/migrations/2026_11_03_000001_add_membership_and_rental_controls.php
database/seeders/DatabaseSeeder.php
docs/UPDATE-MEMBER-2026.md
phpunit.xml
resources/views/components/rental-price.blade.php
resources/views/layouts/admin.blade.php
resources/views/layouts/admin/sidebar.blade.php
resources/views/layouts/auth/simple.blade.php
resources/views/layouts/landing.blade.php
resources/views/layouts/landing/navbar.blade.php
resources/views/pages/admin/dashboard.blade.php
resources/views/pages/admin/katalog/product.blade.php
resources/views/pages/admin/members/index.blade.php
resources/views/pages/admin/members/leaderboard.blade.php
resources/views/pages/admin/members/rules.blade.php
resources/views/pages/admin/members/show.blade.php
resources/views/pages/admin/penyewa/index.blade.php
resources/views/pages/admin/penyewa/partials/modal-return.blade.php
resources/views/pages/admin/rental-detail.blade.php
resources/views/pages/admin/reports/stock.blade.php
resources/views/pages/admin/request/index.blade.php
resources/views/pages/admin/vouchers/index.blade.php
resources/views/pages/landing/formpesan.blade.php
resources/views/pages/landing/katalog.blade.php
resources/views/pages/landing/kataloglengkap.blade.php
resources/views/pages/landing/product-detail.blade.php
resources/views/pages/member/auth.blade.php
resources/views/pages/member/dashboard.blade.php
resources/views/partials/daily-trend.blade.php
resources/views/partials/point-ledger.blade.php
resources/views/partials/program-feedback.blade.php
resources/views/partials/program-style.blade.php
resources/views/partials/report-period.blade.php
routes/web.php
tests/Feature/Auth/AuthenticationTest.php
tests/Feature/Auth/EmailVerificationTest.php
tests/Feature/Auth/PasswordConfirmationTest.php
tests/Feature/Auth/PasswordResetTest.php
tests/Feature/Auth/RegistrationTest.php
tests/Feature/Auth/TwoFactorChallengeTest.php
tests/Feature/DashboardTest.php
tests/Feature/ExampleTest.php
tests/Feature/PenyewaEditTest.php
tests/Feature/PenyewaSearchTest.php
tests/Feature/RentalProgramTest.php
tests/Feature/ReturnStockScenarioTest.php
tests/Feature/Settings/ProfileUpdateTest.php
tests/Feature/Settings/SecurityTest.php
tests/Integration/ProgramConcurrencyTest.php
tests/Support/program-worker.php
tests/Unit/ExampleTest.php
```

</details>

## Panel diskon dashboard — 4 November 2026

- Dashboard menampilkan produk berdiskon, persentase, harga normal/promo per hari, periode, serta status Aktif/Terjadwal/Berakhir. Produk tanpa jadwal diberi label Tanpa batas tanggal.
- Atur persentase, aktivasi, dan pasangan tanggal mulai/selesai melalui Katalog Produk → Edit Alat. Input diskon dan pemeriksaan stok yang sebelumnya berada di form kategori dipindahkan ke form produk.
- Jadwal inklusif mengikuti tanggal Asia/Jakarta pada pemesanan/konfirmasi, bukan tanggal perjalanan. Harga normal kembali berlaku di luar jadwal. Harga dan diskon transaksi terkonfirmasi tetap memakai snapshot yang tersimpan.
- Migrasi tambahan: `2026_11_04_000001_add_product_discount_period.php`, menambah dua kolom tanggal nullable. Diskon lama tanpa tanggal tetap berlaku selama diaktifkan. Untuk lingkungan lain, jalankan `php artisan migrate` sebelum memakai form jadwal.
- Tidak ada test atau build dijalankan untuk perubahan ini sesuai instruksi pengguna.

## Keuangan, rekening koran, dan buku bulanan — 4 November 2026

- Filter periode mendukung bulan pilihan, bulan ini/lalu, 7/30 hari terakhir, serta tanggal awal–akhir inklusif (maksimal 367 hari). Ringkasan, grafik, catatan kas, rekening koran, dan ekspor memakai rentang yang sama. Filter jenis/kata kunci hanya menyaring pengelolaan catatan kas.
- `FinancialReportService` memakai integer sen untuk seluruh penjumlahan dan saldo. Nilai sewa aktif/selesai setelah potongan/refund diakui pada tanggal mulai sewa; kas manual berdasarkan tanggal pencatatan. Laporan adalah buku operasional usaha, bukan mutasi rekening bank atau bukti pelunasan. Refund mengoreksi tanggal sewa asal, sesuai rekap dinamis.
- Rekening koran menggabungkan satu entri per sewa dan satu per catatan kas. Saldo awal mencakup seluruh transaksi sebelum rentang; saldo berjalan dihitung sebelum paginasi. Urutan pada tanggal yang sama: sewa dahulu, lalu kas manual, masing-masing berdasarkan ID.
- Kolom `affects_profit` membedakan pendapatan/biaya dari modal, pinjaman, atau penarikan dana. Transaksi non-laba tetap mengubah saldo. Catatan lama default masuk laba untuk kompatibilitas; admin dapat mengoreksinya melalui Edit Transaksi. Laba tercatat = pendapatan yang memengaruhi laba − biaya yang memengaruhi laba; biaya yang belum dicatat tidak termasuk.
- Buka/tutup buku berupa **rekap otomatis dinamis**, bukan snapshot final atau penguncian transaksi. Setiap baris mencakup bulan penuh yang bersinggungan dengan rentang. Saldo akhir dibawa ke bulan berikutnya, termasuk bulan tanpa transaksi. Koreksi transaksi memperbarui buku terdahulu dan saldo berikutnya. Tidak membutuhkan scheduler atau membuat saldo pembuka duplikat.
- Catatan evaluasi akhir/awal bulan disimpan pada `financial_book_notes` beserta admin terakhir dan waktu pembaruan. Catatan tidak mengubah angka laporan.
- Ekspor rekening koran dan buku bulanan tersedia sebagai Excel `.xlsx` berformat ringkas: identitas/periode, saldo awal/akhir, pemasukan/pengeluaran, mutasi dan saldo berjalan. Sel angka memakai format uang, header dibekukan, filter tabel aktif, dan halaman cetak A4 lanskap. Data teks disimpan sebagai inline string agar tidak menjadi formula. Kolom klasifikasi laba internal tidak ditampilkan pada ekspor. Cetak aplikasi menampilkan halaman yang dipilih; unduh Excel untuk seluruh entri.
- Migrasi tambahan: `2026_11_04_000002_add_financial_books.php`. Semua endpoint tetap di bawah middleware admin yang sudah ada. Tidak ada test/build dijalankan sesuai instruksi pengguna.

Penyempurnaan tampilan: enam kartu keuangan dipadatkan menjadi satu baris pada layar lebar. Buku bulanan memiliki laporan bulan pilihan, grafik harian, perbandingan bulan sebelumnya, alur saldo, sumber pendapatan, rincian biaya dan evaluasi admin. Nilai perbandingan berasal dari transaksi bulan sebelumnya; tidak ada data contoh. Ekspor dibuat oleh `FinanceWorkbookExporter` memakai ekstensi PHP `zip`, tanpa dependensi baru. Tidak ada test/build dijalankan.

## Ekspor penyewaan produk — 5 November 2026

Katalog Produk → Ekspor Excel menyediakan bulan atau rentang inklusif maksimal 367 hari, kategori, dan pilihan semua produk/hanya produk disewa. Laporan memuat transaksi unik per produk, unit disewa, total durasi transaksi, unit-hari, dan pendapatan bersih. Hanya sewa aktif/selesai yang tanggal mulainya berada dalam rentang; transaksi lintas bulan dihitung sekali pada tanggal mulai.

Pendapatan memakai harga item transaksi tersimpan dan alokasi proporsional nilai bersih sewa setelah voucher/poin/refund. Pembagian dibulatkan ke rupiah dengan metode sisa terbesar sehingga jumlah alokasi sama dengan nilai bersih transaksi. Alokasi dilakukan sebelum filter kategori. Durasi dihitung sekali per produk per transaksi; dua unit selama tiga hari menghasilkan satu transaksi, tiga hari durasi, dan enam unit-hari. Ringkasan jumlah transaksi dihitung unik lintas produk dan tidak menjumlahkan kolom frekuensi produk.

File `.xlsx` memakai format ekspor aplikasi yang sama, dengan ringkasan, total, header tetap, filter tabel, format uang dan tata cetak. Endpoint berada di middleware admin. Tidak ada migrasi tambahan atau test/build dijalankan.

## Manajemen member & masuk sebagai member — 5 November 2026

Halaman daftar/detail Member memakai gaya admin cokelat–krem, ringkasan status, pencarian nama/nomor lokal 08/+62, riwayat penyewaan/poin, voucher dan persetujuan penukaran. Fungsi status dan koreksi poin tetap menggunakan layanan program yang sama.

Tombol **Masuk sebagai member** tersedia pada daftar dan detail member, melalui POST ber-CSRF di bawah middleware admin/verified. Target harus role member. Identitas admin asal disimpan dalam session server; identitas aktif kemudian menjadi member. Tidak ada perubahan password atau token remember member. Cookie remember perangkat dibersihkan dan ID session/token CSRF diregenerasi pada kedua perpindahan. Sesi konfirmasi password tidak diwariskan. Semua endpoint admin ditolak selama mode ini, termasuk percobaan masuk akun kedua.

Penanda mode admin dan tombol **Kembali ke admin** tampil pada layout publik/member. Pemulihan memakai POST autentikasi, memeriksa identitas member aktif, role admin asal, batas waktu sesuai masa session, dan HMAC kredensial admin agar perubahan password mencabut hak kembali dari sesi lama. Konteks tidak valid/expired meminta login admin ulang. Masuk/keluar dicatat di log aplikasi dengan ID admin/member dan IP. Logout biasa mengakhiri sesi; mode bantuan tidak memberi hak persetujuan poin kepada member.

Fitur ini memakai otorisasi admin yang sudah login. Login publik member tetap memakai nomor HP + kata sandi/2FA yang ada; rencana login HP tanpa password belum diterapkan. Tidak ada test/build dijalankan sesuai instruksi pengguna.

## Leaderboard dengan podium — 5 November 2026

Halaman leaderboard memakai podium tiga besar (urutan visual 2–1–3), daftar peringkat, dan panel statistik dalam palet cokelat–krem. Avatar memakai inisial member. Panel samping menampilkan nilai sewa bersih, jumlah member/transaksi, rata-rata transaksi, kontribusi tiga besar, dan lima besar komunitas; tidak membuat program hadiah fiktif.

Filter khusus leaderboard mendukung bulanan (default), semua waktu, 7/30 hari, dan rentang tanggal. Definisi agregasi `RentalReportService::rentals` dipertahankan: selesai, lunas, memiliki tanggal pengakuan, dengan refund penuh/pembatalan dikecualikan. Pengurutan transaksi memakai nilai sewa sebagai pembanding kedua, dan sebaliknya; nama/ID menentukan urutan yang stabil bila keduanya sama. Pencarian nama/HP menyaring tampilan setelah peringkat ditentukan, sehingga posisi asli tidak berubah. Podium dan statistik tetap memakai keseluruhan periode, bukan hasil pencarian/paginasi. Data kosong tidak diganti data contoh. Tidak ada test/build dijalankan.

## Tampilan Voucher Member — 5 November 2026

Halaman voucher memakai ringkasan kuota/status, kartu tiket cokelat–krem, kode yang dapat disalin, penerima member aktual, periode dan indikator sisa kuota. Form modal pembuatan dipisah menjadi potongan, periode/penerima dan kuota, dengan pratinjau dan pemulihan input saat validasi gagal.

Filter kode/nama penerima, jenis potongan, sasaran penerima dan status dilakukan sebelum paginasi. Status ketersediaan membedakan aktif, terjadwal, berakhir, kuota habis dan nonaktif; pemakaian hanya menghitung `voucher_uses` yang belum dilepas. Aturan store/toggle/konfirmasi voucher tidak diubah. Tidak ada migrasi atau test/build dijalankan.

## Tampilan Aturan Poin — 5 November 2026

Halaman Aturan Poin menampilkan aturan aktif, jadwal terdekat dan riwayat versi dengan nama admin. Form aturan baru diawali nilai aturan aktif, lalu dibagi menjadi pengumpulan, penukaran dan waktu berlaku. Simulasi lokal memperlihatkan poin proporsional, potongan berdasarkan saldo, poin dipakai dan sisa saldo; tidak menulis saldo atau transaksi. Perhitungan pratinjau memakai unit poin berskala empat desimal, dengan BigInt untuk nilai potongan. Validasi, penyimpanan versi dan snapshot transaksi tetap memakai backend yang sudah ada. Tidak ada migrasi atau test/build dijalankan.

## Tampilan Reservasi & Barang Keluar — 5 November 2026

Halaman memakai palet admin cokelat–krem dengan ringkasan alokasi/unit keluar/keterlambatan/konflik, penjelasan alur reservasi–serah terima–pengembalian, tab terpisah, pencarian dan filter cabang lokal, serta prioritas pengembalian. Filter tanggal hanya berlaku untuk alokasi reservasi; barang belum kembali dan konflik tetap berdasarkan kondisi terkini, sesuai query sebelumnya. Detail transaksi dan pengelolaan pengembalian tetap memakai halaman yang sudah ada. Tidak ada perubahan aturan stok, migrasi, atau test/build dijalankan.
