# 👗 Sewa Dress — Dress Rental Admin Panel

> Proyek belajar Laravel + Backpack CRUD dengan studi kasus aplikasi sewa gaun/dress.

---

## 📖 Tentang Proyek

**Sewa Dress** adalah aplikasi admin panel sederhana yang dibangun untuk mempelajari ekosistem Laravel dan [Backpack for Laravel](https://backpackforlaravel.com/). Studi kasus yang diambil adalah manajemen penyewaan gaun/dress, mulai dari pengelolaan produk, data pelanggan, hingga transaksi sewa lengkap dengan logika stok otomatis.

### Tech Stack

| Teknologi            | Versi                 |
| -------------------- | --------------------- |
| PHP                  | 8.3                   |
| Laravel              | 13                    |
| Backpack for Laravel | 6                     |
| Database             | MySQL (development)   |
| CSS Framework        | Tabler (via Backpack) |

---

## ✨ Fitur Utama

- **Dashboard** — Ringkasan statistik transaksi aktif, total pendapatan, dan rental yang overdue.
- **Categories** — Kelola kategori gaun (kebaya, gaun pengantin, jas pria, dll).
- **Dresses** — Kelola produk gaun beserta kode, ukuran, harga sewa harian, stok, dan foto.
- **Customers** — Kelola data pelanggan (nama, nomor HP, alamat).
- **Rentals** — Kelola transaksi sewa dengan multi-item per transaksi dan manajemen stok otomatis.

---

## 🔄 Alur Transaksi Rental

### 1. Membuat Rental Baru

Admin membuat transaksi sewa dengan memilih:

- **Pelanggan** yang menyewa
- **Satu atau lebih gaun** yang disewa beserta harganya
- **Tanggal sewa** dan **tanggal kembali**
- **Status** (default: `ongoing`)

Jika status yang dipilih saat pembuatan adalah `pending` atau `ongoing`, **stok setiap gaun yang disewa akan otomatis dikurangi**.

### 2. Update Status Rental

Admin dapat mengubah status rental menjadi salah satu dari:

| Status      | Keterangan                      |
| ----------- | ------------------------------- |
| `pending`   | Pesanan diterima, belum diambil |
| `ongoing`   | Gaun sedang disewa              |
| `returned`  | Gaun telah dikembalikan         |
| `cancelled` | Transaksi dibatalkan            |

#### Logika Stok Otomatis (via `RentalObserver`)

| Perubahan Status                             | Efek pada Stok                             |
| -------------------------------------------- | ------------------------------------------ |
| `pending`/`ongoing` → `returned`/`cancelled` | Stok **bertambah** (gaun kembali tersedia) |
| `returned`/`cancelled` → `pending`/`ongoing` | Stok **berkurang** (gaun kembali disewa)   |

Logika ini ditangani oleh `App\Observers\RentalObserver` yang terdaftar langsung di model `Rental` menggunakan PHP 8 attribute `#[ObservedBy]`.

---

## 🚀 Getting Started

### Pre-requisites

- PHP 8.3+
- Composer
- [Laravel Herd](https://herd.laravel.com/) (direkomendasikan) atau server lokal lainnya
- Node.js & npm

### Instalasi

**1. Clone repositori**

```bash
git clone <repository-url>
cd sewa-dress
```

**2. Install dependensi PHP**

```bash
composer install
```

**3. Install dependensi JavaScript**

```bash
npm install && npm run build
```

**4. Salin file environment**

```bash
cp .env.example .env
php artisan key:generate
```

**5. Konfigurasi database**

Edit `.env` dan sesuaikan koneksi database. Secara default proyek menggunakan SQLite:

```env
DB_CONNECTION=sqlite
```

**6. Jalankan migrasi dan seeder**

```bash
php artisan migrate:fresh --seed
```

Seeder akan secara otomatis:

- Menyalin foto gaun contoh dari `database/seeders/images/` ke storage
- Membuat 5 kategori, 5 gaun, 5 pelanggan, dan 4 transaksi rental contoh

**7. Buat symlink storage**

```bash
php artisan storage:link
```

**8. Akses aplikasi**

Jika menggunakan Laravel Herd, aplikasi tersedia di:

```
http://sewa-dress.test/admin
```

### Kredensial Admin Default

| Field    | Value                   |
| -------- | ----------------------- |
| Email    | `admin@sewa-dress.test` |
| Password | `password`              |

---

## 🗂️ Struktur Kode Penting

```
app/
├── Enums/
│   ├── DressSize.php          # Enum ukuran gaun (S, M, L, XL, XXL)
│   └── RentalStatus.php       # Enum status rental (pending, ongoing, returned, cancelled)
├── Models/
│   ├── Dress.php              # Model gaun dengan relasi kategori
│   ├── Customer.php           # Model pelanggan
│   ├── Rental.php             # Model transaksi sewa (header)
│   └── RentalDetail.php       # Model detail item per transaksi
├── Observers/
│   └── RentalObserver.php     # Logika stok otomatis saat status berubah
└── Http/Controllers/Admin/
    └── RentalCrudController.php  # Custom CRUD dengan form multi-item & override store/update

resources/views/vendor/backpack/crud/
├── rental_form.blade.php      # Custom form create/edit rental (multi-dress)
└── show_rental.blade.php      # Halaman preview/invoice rental

database/
├── seeders/
│   ├── images/                # Foto gaun contoh untuk seeder
│   ├── CategorySeeder.php
│   ├── DressSeeder.php
│   ├── CustomerSeeder.php
│   └── RentalSeeder.php
└── migrations/
```

---

## 🧪 Menjalankan Tests

```bash
php artisan test --compact
```

Test yang tersedia mencakup:

- Akses halaman create rental (auth guard)
- Penyimpanan transaksi rental baru ke database
- Logika pengurangan & penambahan stok gaun saat detail ditambah/dihapus
- Pengembalian stok saat status diubah ke `returned`
