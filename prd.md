PRD Implementasi Update Rental R2HikeGear

1. Tugas untuk Codex
   Implementasikan pembaruan berikut pada repository website Rental R2HikeGear yang sedang dibuka. Kerjakan backend, database, frontend, dan pengujian yang diperlukan sesuai arsitektur proyek. Jangan berhenti pada rencana atau contoh UI dengan data statis.

Sebelum mengubah kode:

- Baca AGENTS.md dan dokumentasi proyek.
- Periksa stack, struktur folder, autentikasi, model produk, transaksi, stok, pembayaran, dan dashboard yang sudah ada.
- Gunakan kembali komponen, API, validasi, dan pola akses data proyek. Jangan mengasumsikan framework tertentu atau membuat sistem transaksi paralel.
- Petakan fitur yang sudah tersedia agar tidak membuat fitur atau tabel duplikat.
- Pertahankan fungsi yang sudah berjalan serta data lama. Gunakan migrasi yang tidak menghapus data bisnis.
  Dokumen ini membedakan kebutuhan wajib dan asumsi implementasi sementara. Asumsi bukan keputusan final pelanggan. Gunakan perilaku lama yang jelas dan kompatibel terlebih dahulu; catat asumsi yang diterapkan. Ajukan pertanyaan spesifik hanya jika keputusan memblokir implementasi yang aman. Fitur lain tetap dapat dikerjakan. Jangan memasang layanan berbayar, mengirim OTP sungguhan, atau melakukan deployment tanpa instruksi terpisah.

2. Tujuan dan cakupan
   Tambahkan:
1. Diskon produk di katalog dan transaksi.
1. Pencatatan barang keluar serta ketersediaan sepanjang periode sewa.
1. Login dan dashboard member.
1. Pengumpulan, penukaran, serta penyesuaian poin.
1. Pengelolaan member dan voucher oleh admin.
1. Laporan member serta chart tren harian di dashboard admin.
   Perubahan dilakukan pada aplikasi yang sudah ada. Tidak mencakup pembangunan ulang aplikasi, penggantian payment gateway, atau pemberian poin otomatis untuk seluruh transaksi historis.
1. Diskon produk
   Kebutuhan wajib

- Admin dapat mengatur persentase diskon produk, mengubahnya, dan menonaktifkannya.
- Katalog dan detail produk menampilkan harga normal dicoret, label persentase, serta harga akhir berikut satuan sewa.
- Contoh: harga normal Rp20.000, diskon 25%, harga akhir Rp15.000 per hari.
- Produk tanpa diskon aktif hanya menampilkan harga normal.
- Hitung harga di server; total dari frontend tidak boleh langsung dipercaya.
- Simpan harga normal, diskon, dan harga akhir pada detail transaksi saat konfirmasi. Perubahan katalog tidak mengubah transaksi terkonfirmasi.
  Asumsi sementara: persentase 0–100; pembulatan ke rupiah terdekat untuk harga per unit sebelum dikalikan jumlah dan durasi, kecuali proyek memiliki aturan konsisten yang berbeda. Gunakan decimal atau operasi integer yang presisi untuk nilai uang.

4. Stok dan periode sewa
   Kebutuhan wajib

- Catat barang, jumlah, jadwal pengambilan/pengembalian, waktu keluar/kembali aktual, dan kondisi barang kembali.
- Periksa ketersediaan sepanjang periode yang dipilih, bukan hanya stok saat ini.
- Cegah pemesanan melebihi kapasitas, termasuk ketika transaksi dikonfirmasi bersamaan.
- Bedakan alokasi reservasi dengan pergerakan barang fisik.
- Barang belum kembali, rusak, atau belum lolos pemeriksaan tidak langsung menjadi siap disewa.
  Asumsi sementara yang direkomendasikan: satu pemesanan beberapa hari tetap satu transaksi. Tampilkan pemakaian stok per hari melalui rincian atau laporan, tanpa menggandakan transaksi, pendapatan, dan poin.

Contoh: stok 5 tenda, 2 disewa selama 3 hari. Dua unit dialokasikan sepanjang periode; kapasitas tersisa 3 jika tidak ada reservasi lain atau barang tidak layak. Jangan mengurangi stok 2 unit lagi setiap hari.

Ikuti definisi durasi dan status reservasi proyek. Jika belum ada, tetapkan dan dokumentasikan batas waktu periode, jam pengembalian, serta status yang menahan/melepas stok. Pemeriksaan ketersediaan dan konfirmasi harus konsisten dan atomik. Untuk transaksi terlambat, tandai konflik reservasi berikutnya; jangan otomatis menandainya kembali. 5. Member dan akses akun
Kebutuhan wajib

- Nomor HP menjadi identitas pencarian dan login member.
- Normalisasi nomor lokal 08 dan +62 agar nomor sama tidak membuat akun ganda.
- Member hanya dapat mengakses profil, saldo, riwayat poin, riwayat transaksi, dan voucher miliknya.
- Dashboard member menampilkan saldo tersedia, nilai potongan yang dapat ditukar, serta ketentuan program.
- Admin dapat mengubah status member tanpa menghapus riwayat.
  Asumsi sementara: gunakan status aktif/nonaktif. Member nonaktif tidak memperoleh atau menukarkan poin; riwayat tetap tersedia. Sesuaikan jika aplikasi sudah memiliki aturan status lain.

Autentikasi: gunakan mekanisme proyek yang kompatibel. Nomor HP tanpa verifikasi bukan autentikasi yang memadai. Jika perlu memilih mekanisme baru, usulkan nomor HP dengan kata sandi atau OTP. Jangan membuat bypass login atau OTP tetap untuk produksi. Catat kebutuhan penyedia OTP jika belum tersedia. 6. Poin member
6.1 Pengumpulan
Aturan wajib

- Setiap Rp10.000 memperoleh 1 poin secara proporsional.
- Rp50.000 = 5 poin; Rp75.000 = 7,5 poin; Rp100.000 = 10 poin.
- Poin baru masuk setelah transaksi selesai dan pembayaran lunas.
- Satu transaksi hanya memperoleh poin sekali. Pengulangan request, callback, atau perubahan status tidak menggandakan poin.
- Poin tidak dapat diuangkan atau dipindahkan.
- Tidak ada kedaluwarsa selama program member aktif. Jangan membuat proses penghapusan poin berbasis waktu.
  Asumsi sementara: dasar poin adalah nilai sewa bersih setelah seluruh potongan, tidak termasuk deposit, denda, kerusakan, dan pengiriman. Simpan aturan yang digunakan pada transaksi agar perubahan konfigurasi tidak mengubah perhitungan transaksi lama.

Rumus: poin = nilai_sewa_yang_memenuhi_syarat / 10000.
Gunakan decimal presisi minimal 4 angka di belakang koma untuk aturan awal. Jangan memakai pembulatan bilangan bulat atau floating point yang mengubah saldo.
6.2 Penukaran
Aturan wajib

- 20 poin = potongan Rp5.000.
- Jumlah poin digunakan harus kelipatan 20 dan tidak melebihi saldo tersedia.
- Potongan digunakan untuk transaksi berikutnya, bukan dari poin yang belum diperoleh pada transaksi berjalan.
- Penggunaan harus disetujui admin; member tidak dapat menyetujui permintaannya sendiri.
- Poin tersisa tetap tersimpan.
- Cegah penggunaan saldo yang sama pada transaksi bersamaan.
  Contoh: saldo 27,5 poin ditukar 20 poin menjadi Rp5.000; saldo akhir 7,5 poin. Saldo 19,5 poin belum dapat ditukar.

Asumsi sementara: potongan tidak melebihi nilai sewa, tidak menghasilkan uang kembalian, dan harus dapat dipakai penuh. Permintaan belum disetujui tidak menghasilkan potongan. Persetujuan, pencatatan penggunaan, dan perubahan tagihan dilakukan secara atomik. Poin yang sudah dialokasikan tidak dapat digunakan ulang.
6.3 Riwayat dan koreksi

- Simpan ledger poin: member, jenis perubahan, jumlah, saldo sebelum/sesudah, waktu, transaksi terkait, admin, dan alasan jika relevan.
- Penambahan/pengurangan manual wajib memiliki alasan dan hanya boleh dilakukan admin berwenang.
- Perbaiki kesalahan dengan catatan koreksi/pembalikan; jangan menghilangkan jejak perubahan.
- Pembatalan transaksi mengembalikan poin yang telah digunakan tepat sekali.
- Refund menyesuaikan poin penghasilan sesuai nilai sewa yang tetap berlaku.
- Kebijakan jika poin yang harus ditarik sudah dipakai perlu ditetapkan; jangan diam-diam menghapus selisih. Dokumentasikan keputusan sebelum mengaktifkan skenario tersebut.

7. Admin, konfigurasi, dan voucher
   Kebutuhan wajib admin

- Daftar seluruh member dengan pencarian nomor HP.
- Detail member: profil, status, saldo, riwayat poin, dan seluruh riwayat transaksinya.
- Tambah/kurangi poin manual dengan alasan.
- Ubah status member dan setujui/tolak penggunaan poin.
- Atur rasio pengumpulan, minimum/kelipatan penukaran, dan nilai potongan. Catat riwayat serta tanggal berlaku perubahan.
- Buat voucher khusus member.
- Lihat peringkat member berdasarkan jumlah transaksi selesai dan lunas serta total nilai sewa bersih, dengan filter periode.
  Asumsi voucher: kode unik, nominal/persentase potongan, minimum sewa, batas maksimum potongan persentase, periode berlaku, kuota, batas per member, penerima, dan status aktif. Masa berlaku voucher tidak mengubah aturan poin tanpa kedaluwarsa.

Asumsi gabungan promo: diskon produk boleh digabung dengan voucher atau poin; voucher dan poin tidak digunakan bersamaan. Validasi kelayakan, saldo/kuota, serta batas potongan di server ketika konfirmasi. 8. Chart tren harian dashboard admin
Kebutuhan wajib

- Tampilkan tren jumlah transaksi dan nilai penyewaan per hari.
- Pisahkan grafik atau sediakan pemilih metrik agar jumlah transaksi dan rupiah tidak memakai satu skala yang membingungkan.
- Filter: 7 hari, 30 hari, dan rentang tanggal.
- Tampilkan tanggal, nilai detail saat titik dipilih/disorot, serta hari tanpa transaksi bernilai nol.
- Ringkasan sesuai filter: jumlah transaksi, total nilai sewa bersih, dan rata-rata nilai transaksi.
- Sediakan loading, error, dan empty state; tanpa data statis dalam implementasi akhir.
  Asumsi agregasi untuk ditinjau
- Hanya transaksi selesai dan lunas yang dihitung; transaksi batal dikecualikan.
- Tanggal pengakuan adalah waktu saat kedua syarat pertama kali terpenuhi: waktu yang lebih akhir antara selesai dan pelunasan.
- Kelompokkan menurut hari lokal Asia/Jakarta, kecuali zona waktu bisnis proyek berbeda dan terdokumentasi.
- Nilai sewa bersih dihitung setelah potongan, tanpa deposit dan biaya tambahan. Grafik ini bukan arus kas pembayaran harian.
- Refund mengoreksi nilai pada hari pengakuan transaksi asal; transaksi refund penuh dikecualikan dari jumlah dan rata-rata. Refund sebagian mempertahankan hitungan satu transaksi dengan nilai sewa yang tersisa.
- Rata-rata = total nilai sewa bersih / jumlah transaksi yang dihitung; hasil 0 jika jumlah 0.
- Rentang tanggal inklusif pada tampilan, diubah menjadi batas waktu yang konsisten di server. Grafik dan ringkasan memakai query serta aturan yang sama.

9. Integrasi dan data
   Sesuaikan nama entitas serta endpoint dengan proyek. Kebutuhan konseptual mencakup member, harga transaksi tersimpan, alokasi/pergerakan stok, aturan poin berversi, ledger poin, permintaan penukaran, voucher/penggunaan voucher, dan agregasi harian.

- Tambahkan hanya struktur yang belum tersedia.
- Gunakan transaksi database, constraint unik, dan kontrol konkurensi sesuai database untuk mencegah duplikasi.
- Semua operasi admin diperiksa otorisasinya di server; menyembunyikan tombol saja tidak cukup.
- Transaksi baru harus dapat dihubungkan ke member. Jangan otomatis menggabungkan akun atau membagikan transaksi lama tanpa verifikasi kepemilikan.
- Data lama tetap dapat dibuka. Tidak ada backfill poin otomatis tanpa instruksi.

10. Acceptance criteria dan pengujian
    Implementasikan pengujian yang relevan dengan infrastruktur proyek:
1. Rp20.000 dengan diskon 25% menjadi Rp15.000; harga normal dicoret dan harga transaksi terkonfirmasi tidak berubah ketika promo diedit.
1. Sewa 2 unit selama 3 hari tetap mengalokasikan 2 unit sepanjang periode, tanpa transaksi/pendapatan/poin ganda.
1. Reservasi tumpang tindih yang melampaui stok ditolak, termasuk dua konfirmasi bersamaan; barang belum kembali/rusak tidak menjadi siap sewa.
1. Member A tidak dapat membaca data atau memakai poin member B dengan memodifikasi request.
1. Nilai yang memenuhi syarat Rp75.000 menghasilkan tepat 7,5 poin, hanya setelah selesai dan lunas.
1. Request pemberian poin berulang menghasilkan satu catatan penghasilan.
1. Penukaran saldo 27,5 sebanyak 20 menghasilkan potongan Rp5.000 dan sisa 7,5; saldo kurang, kelipatan salah, serta persetujuan nonadmin ditolak.
1. Dua penukaran bersamaan tidak dapat membelanjakan saldo yang sama; penyesuaian manual tanpa alasan ditolak.
1. Pembatalan/pembalikan berulang tidak mengembalikan poin dua kali; voucher kedaluwarsa, tidak memenuhi syarat, atau habis kuota ditolak.
1. Poin tidak kedaluwarsa karena waktu. Perubahan aturan tidak menghitung ulang transaksi terkonfirmasi secara diam-diam.
1. Grafik menyediakan semua tanggal pada filter, termasuk nilai nol; total grafik sama dengan ringkasan. Uji batas tengah malam lokal, transaksi belum lunas/batal, serta refund sesuai kebijakan yang diterapkan.
1. Pencarian HP mengenali format 08 dan +62 sebagai nomor yang sama. Alur transaksi lama tetap berfungsi.
1. Urutan kerja dan hasil akhir
1. Audit repository dan jelaskan singkat pemetaan fitur yang sudah ada, rencana perubahan, serta asumsi yang berpengaruh.
1. Implementasikan migrasi, aturan bisnis, otorisasi, dan API sesuai kebutuhan.
1. Integrasikan halaman katalog, transaksi, member, admin, voucher, dan dashboard menggunakan gaya UI proyek.
1. Jalankan pengujian relevan, lint/type check/build yang tersedia; perbaiki kegagalan terkait perubahan.
1. Perbarui dokumentasi konfigurasi dan cara menjalankan migrasi.
1. Laporkan file yang berubah, fitur yang selesai, hasil pemeriksaan yang benar-benar dijalankan, asumsi yang dipakai, dan kendala tersisa. Jangan mengklaim selesai jika frontend masih memakai data contoh atau backend belum terhubung.
