# 🏕️ R2 Hike Gear - Sistem Informasi & Manajemen Rental Alat Outdoor

Aplikasi berbasis web untuk memfasilitasi pemesanan (booking) dan pengelolaan inventaris persewaan alat-alat outdoor/camping untuk **R2 Hike Gear** (Cabang Situbondo & Bondowoso).

Aplikasi ini dikembangkan dengan berfokus pada kemudahan pelanggan dalam memeriksa ketersediaan stok secara real-time berdasarkan tanggal sewa, serta mempermudah admin dalam memantau siklus transaksi sewa, serah-terima barang, dan statistik pendapatan.

> Update implementasi 3 November 2026: lihat [panduan member, poin, voucher, stok, leaderboard, dan chart](docs/UPDATE-MEMBER-2026.md) untuk migrasi, alur admin/member, asumsi, dan pengujian.

---

## 🚀 Fitur Utama

### 🧑‍💻 Antarmuka Pelanggan (Frontend)
- **Halaman Utama (Landing Page)**: Informasi cabang, testimoni, FAQ, dan daftar produk unggulan.
- **Katalog Lengkap & Pencarian**: Filter ketersediaan barang secara dinamis berdasarkan input tanggal mulai sewa (`start_date`) dan tanggal selesai sewa (`end_date`).
- **Sistem Keranjang Sewa**: Pelanggan dapat memasukkan beberapa jenis produk dengan kuantitas yang diinginkan.
- **Formulir Pemesanan**: Mengisi data penyewa (nama, alamat, no. WA, jaminan seperti KTP/SIM, pilihan cabang pengambilan, dan tanggal sewa).
- **Integrasi WhatsApp**: Setelah checkout, pelanggan akan diarahkan ke link WhatsApp admin dengan format pesan detail transaksi otomatis untuk mempermudah konfirmasi manual.

### 💼 Panel Admin (Backend Dashboard)
- **Dashboard Overview**:
  - Ringkasan statistik pendapatan bulanan (hanya dari transaksi berstatus `active` dan `completed`).
  - Jumlah penyewaan aktif saat ini.
  - Jumlah total unit barang yang sedang disewa pada tanggal tertentu.
  - Statistik stok inventaris berdasarkan kategori.
  - **Alarm Stok Kritis**: Menampilkan peringatan apabila ada barang yang stok tersedianya $\le 2$ unit pada tanggal terpilih.
- **Manajemen Katalog & Produk**:
  - CRUD Kategori/Katalog.
  - CRUD Produk (nama, deskripsi, stok total, harga sewa, gambar, dan status perbaikan).
- **Manajemen Request (Permintaan Booking Baru)**:
  - Melihat daftar pesanan masuk dari pelanggan (status `pending`).
  - Tombol **Confirm** (mengubah status transaksi menjadi `booking`).
  - Tombol **Reject** (mengubah status transaksi menjadi `cancelled`).
- **Manajemen Penyewa & Log Transaksi**:
  - Filter transaksi berdasarkan status (`booking`, `active`, `completed`, `cancelled`) dan Cabang.
  - Pencarian berdasarkan nama penyewa, kode sewa, atau nama produk.
  - **Serah Terima Barang (Activate)**: Mengubah status transaksi dari `booking` menjadi `active` dengan mencatat tanggal serah terima aktual dan nama pengambil.
  - **Pengembalian Barang (Return)**: Mengubah status transaksi dari `active` menjadi `completed` dengan mencatat tanggal pengembalian aktual.
  - **Pembatalan Sewa**: Pembatalan sewa sebelum atau saat aktif.

---

## 🛠️ Stack Teknologi

- **Framework**: Laravel 13 (PHP 8.3+)
- **Frontend Core**: Livewire v4 (dengan Livewire Blaze & Livewire Flux untuk UI Components)
- **CSS Styling**: Tailwind CSS v4 & Vanilla CSS
- **Asset Bundler**: Vite
- **Autentikasi**: Laravel Fortify + WebAuthn/Passkeys (`laravel/chisel` & `laravel/boost`)
- **Database**: MySQL (produksi)

---

## 📊 Skema Basis Data (Database Schema)

Berikut adalah visualisasi hubungan antar tabel (Entity Relationship Diagram) dalam database:

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email
        string password
        timestamp email_verified_at
        string remember_token
        timestamps timestamps
    }

    katalogs {
        bigint id PK
        string nama
        timestamps timestamps
    }

    products {
        bigint id PK
        string nama
        text deskripsi
        bigint katalog_id FK
        integer stock
        integer stock_tersedia
        integer harga_sewa
        string status
        text image
        timestamps timestamps
    }

    sewas {
        bigint id PK
        string kode_sewa UK
        string nama_penyewa
        text alamat
        string no_wa
        string instagram
        string jaminan
        date tgl_sewa
        date tgl_kembali
        integer durasi_sewa
        string cabang
        integer total_harga
        string status
        date tgl_diambil
        string nama_pengambil
        date tgl_dikembalikan
        timestamps timestamps
    }

    sewa_items {
        bigint id PK
        bigint sewa_id FK
        bigint product_id FK
        integer qty
        integer harga_unit
        timestamps timestamps
    }

    katalogs ||--o{ products : "has many"
    sewas ||--o{ sewa_items : "has many"
    products ||--o{ sewa_items : "has many"
```

---

## 🧠 Logika Bisnis Krusial (Core Business Logic)

### 1. Perhitungan Ketersediaan Stok Real-Time
Aplikasi ini tidak melarang penyewaan barang yang sama di tanggal yang berbeda. Oleh karena itu, ketersediaan stok barang bersifat **dinamis** tergantung pada rentang tanggal sewa yang dipilih oleh user.

Stok tersedia dihitung dengan formula:
$$\text{Stok Tersedia} = \text{Stok Total} - \sum (\text{Qty barang sejenis dalam transaksi aktif pada rentang tanggal tersebut})$$

Kueri pencarian transaksi yang saling tumpang tindih (overlap) di implementasikan pada [LandingController.php](file:///Users/nurhasan/Documents/Project/Jasa/Rony/r2hikegear/app/Http/Controllers/LandingController.php):

```php
$rentedQty = SewaItem::where('product_id', $product->id)
    ->whereHas('sewa', function ($q) use ($startDate, $endDate) {
        $q->whereIn('status', ['pending', 'booking', 'active'])
          ->where('tgl_sewa', '<=', $endDate)
          ->where('tgl_kembali', '>=', $startDate);
    })
    ->sum('qty');

$product->stock_tersedia = max(0, $product->stock - $rentedQty);
```

### 2. Siklus Status Pemesanan (Rental Status Lifecycle)

Alur perubahan status penyewaan dikontrol melalui sistem berikut:

```mermaid
graph TD
    A[Pelanggan Submit Form] -->|Status: pending| B(Request Masuk / Admin Panel)
    B -->|Admin Confirm| C[Status: booking]
    B -->|Admin Reject| D[Status: cancelled]
    C -->|Barang Diambil & Diaktivasi| E[Status: active]
    C -->|Dibatalkan| D
    E -->|Barang Dikembalikan| F[Status: completed]
    E -->|Dibatalkan| D
```

- **`pending`**: Transaksi baru dibuat oleh pelanggan di frontend. Menunggu konfirmasi admin. Stok terhitung dipotong secara virtual pada rentang tanggal sewa tersebut agar tidak terjadi double booking (overbook).
- **`booking`**: Transaksi disetujui oleh admin. Pelanggan telah membayar uang muka/DP atau melakukan pemesanan terjadwal.
- **`active`**: Barang telah diambil secara fisik oleh penyewa. Admin wajib mencatat tanggal ambil aktual dan nama pengambil.
- **`completed`**: Barang telah dikembalikan dengan lengkap. Stok barang langsung dibebaskan kembali dari perhitungan aktif.
- **`cancelled`**: Transaksi dibatalkan (baik ditolak admin di awal maupun dibatalkan di tengah jalan). Stok barang langsung dibebaskan.

### 3. Sinkronisasi Otomatis (`syncStockTersediaForToday`)
Metode `Product::syncStockTersediaForToday()` dipanggil secara berkala saat admin mengakses dashboard atau melakukan update transaksi. Metode ini berfungsi untuk mensinkronisasi status `Tersedia` atau `Habis` di database berdasarkan tanggal hari ini untuk mempermudah visualisasi cepat di dashboard admin.

---

## 💻 Panduan Instalasi & Setup Lokal

Ikuti langkah-langkah berikut untuk menjalankan project ini di komputer lokal Anda:

### 1. Persyaratan Sistem (Prerequisites)
Pastikan Anda sudah menginstal perangkat lunak berikut:
- **PHP** $\ge$ 8.3 (dengan ekstensi `pdo`, `sqlite`, `mbstring`, `openssl`, dsb.)
- **Composer** (Dependency Manager untuk PHP)
- **Node.js** & **NPM** (untuk build tool frontend Vite & Tailwind CSS v4)
- **Web Browser** yang mendukung Passkeys (Chrome, Edge, Safari, dll.)

### 2. Langkah-Langkah Instalasi
1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd r2hikegear
   ```

2. **Salin File Environment**
   Salin file `.env.example` menjadi `.env`
   ```bash
   cp .env.example .env
   ```
   *Catatan: Secara default, project ini menggunakan SQLite. Pastikan variabel `DB_CONNECTION=sqlite` ada di file `.env`. Database SQLite akan dibuat secara otomatis di `database/database.sqlite`.*

3. **Jalankan Perintah Setup Otomatis**
   Gunakan script bawaan composer yang sudah disediakan untuk mempermudah setup:
   ```bash
   composer run setup
   ```
   Perintah ini akan melakukan langkah berikut secara berurutan:
   - `composer install` (Mengunduh semua library PHP)
   - Membuat file `.env` (jika belum ada)
   - `php artisan key:generate` (Membuat application key baru)
   - Membuat file database SQLite (jika belum ada)
   - `php artisan migrate --force` (Menjalankan semua migrasi tabel ke database)
   - `npm install` (Mengunduh semua package Javascript/CSS)
   - `npm run build` (Mengompilasi asset frontend menggunakan Vite)

4. **Seed Database (Data Uji Coba)**
   Untuk mengisi database lokal dengan kategori, produk sampel, dan satu akun admin default, jalankan perintah seeder:
   ```bash
   php artisan db:seed
   ```
   **Akun Admin Default:**
   - **Email**: `nurhasan@gmail.com.com`
   - **Password**: `11111111`

5. **Jalankan Server Lokal**
   Gunakan perintah composer berikut untuk menjalankan web server lokal Laravel dan compiler Vite secara bersamaan:
   ```bash
   composer run dev
   ```
   Akses aplikasi di browser Anda melalui alamat yang tertera di terminal (biasanya `http://localhost:8000`).

---

## 🛠️ Panduan Pemeliharaan & Perintah Artisan/Composer

Berikut adalah daftar perintah yang sering digunakan untuk proses pengembangan, pemeliharaan, dan pengujian kualitas kode:

- **Menjalankan Server Pengembangan**:
  ```bash
  composer run dev
  ```
  *(Menjalankan `php artisan dev` di latar belakang)*

- **Auto-Formatting Kode (Linting)**:
  ```bash
  composer run lint
  ```
  *(Menggunakan Laravel Pint untuk merapikan gaya penulisan kode sesuai standar PSR-12 secara otomatis)*

- **Analisis Statis Kode (Type Checking)**:
  ```bash
  composer run types:check
  ```
  *(Menggunakan PHPStan untuk mendeteksi potensi bug atau inkonsistensi tipe data)*

- **Menjalankan Pengujian Komprehensif**:
  ```bash
  composer run test
  ```
  *(Akan menjalankan Pint linter check, PHPStan analysis, dan testing unit/feature menggunakan Pest secara berurutan)*

---

## 📁 Struktur Direktori Penting

Berikut adalah peta folder penting yang sering diakses saat melakukan pemeliharaan:

```text
r2hikegear/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── DashboardController.php   # Menangani logika & metrik di dashboard admin
│   │       ├── KatalogController.php     # CRUD Kategori/Katalog
│   │       ├── LandingController.php     # Logika pencarian stok, katalog frontend & checkout
│   │       ├── PenyewaController.php     # Manajemen status rental aktif & log penyewa
│   │       ├── ProductController.php     # CRUD Produk alat sewa
│   │       └── RequestController.php     # Approval booking baru
│   └── Models/
│       ├── Katalog.php
│       ├── Product.php                   # Berisi logika sinkronisasi stok harian
│       ├── Sewa.php                      # Model transaksi dengan relasi item
│       ├── SewaItem.php                  # Relasi item produk dengan transaksi
│       └── User.php                      # Model Admin
├── database/
│   ├── migrations/                       # Skema tabel database
│   └── seeders/
│       └── DatabaseSeeder.php            # Data awal (Admin, Kategori, Produk sampel)
├── resources/
│   ├── css/
│   │   └── app.css                       # Entry point styling Tailwind CSS v4 & Flux CSS
│   ├── js/
│   │   ├── app.js
│   │   └── passkeys.js                   # Script pendukung login menggunakan Passkeys
│   └── views/
│       ├── components/                   # Komponen Blade reusable
│       ├── layouts/                      # Layout utama aplikasi
│       └── pages/
│           ├── admin/                    # Template admin panel (Dashboard, Katalog, Request, Penyewa)
│           └── landing/                  # Template frontend user (Landing, Katalog Lengkap, Form Pesan)
└── routes/
    └── web.php                           # Definisi rute web & otorisasi admin middleware
```

---

## ⚠️ Catatan Penting untuk Developer Baru

> [!IMPORTANT]
> **Autentikasi Passkey**
> Project ini menggunakan integrasi WebAuthn (Passkeys) untuk keamanan tambahan. Pastikan server lokal Anda diakses menggunakan domain yang kompatibel (biasanya `localhost` atau IP lokal `127.0.0.1`) agar browser mengizinkan registrasi kredensial biometrik.

> [!WARNING]
> **Modifikasi Durasi Sewa**
> Kolom `durasi_sewa` disimpan dalam satuan **Hari** (integer). Perubahan tanggal mulai sewa (`tgl_sewa`) atau tanggal pengembalian (`tgl_kembali`) pada form edit wajib melakukan kalkulasi ulang terhadap total harga sewa (`total_harga`) berdasarkan durasi yang baru.

> [!TIP]
> **Upload Gambar Produk**
> Gambar produk dapat diunggah melalui formulir CRUD Produk. File gambar akan disimpan ke direktori `storage/app/public/products` dan membutuhkan tautan simbolik ke folder public. Pastikan untuk menjalankan perintah berikut pada saat awal migrasi server produksi:
> ```bash
> php artisan storage:link
> ```

---

*Dokumentasi ini dibuat untuk mempermudah proses serah terima, pemeliharaan, serta pengembangan fitur lanjutan pada aplikasi R2 Hike Gear. Jika ada pertanyaan lebih lanjut, silakan merujuk pada kode program yang terdokumentasi dengan baik.*
