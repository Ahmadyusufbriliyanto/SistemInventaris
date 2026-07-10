<div align="center">

# 📦 InvenTrack

### Sistem Inventaris Barang Berbasis Web — Laravel, AJAX & Public API

Kelola stok barang secara *real-time* tanpa satu kali pun *reload* halaman.

[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![License](https://img.shields.io/badge/License-MIT-brightgreen?style=for-the-badge)](#-lisensi)

</div>

---

## ✨ Tentang Proyek

**InvenTrack** adalah aplikasi manajemen inventaris barang yang dibangun di atas framework **Laravel**, dirancang untuk menggantikan alur kerja *form-submit* konvensional dengan pendekatan **penuh AJAX**. Setiap aksi — tambah, cari, ubah, hapus — dikirim lewat `fetch()` dan dipantulkan langsung ke DOM, sehingga antarmuka terasa cepat, responsif, dan tidak pernah "berkedip".

Proyek ini juga mengintegrasikan **public API pihak ketiga** ([api.qrserver.com](https://goqr.me/api/)) untuk menghasilkan kode QR unik dari setiap kode barang, siap diunduh dan ditempel sebagai label fisik.

## 🚀 Fitur Utama

| | Fitur | Deskripsi |
|---|---|---|
| 🔐 | **Role-Based Access Control** | Dua peran (`admin` & `user`) dijaga oleh custom middleware, lengkap dengan halaman `403 Forbidden` otomatis |
| ⚡ | **CRUD Full AJAX** | Tambah, ubah, dan hapus data barang tanpa reload halaman sedikit pun |
| 🔍 | **Live Search** | Pencarian instan dengan *debounce*, tabel tersaring saat mengetik |
| 🔄 | **Modul Transaksi** | Pencatatan barang masuk/keluar dengan penyesuaian stok otomatis & aman lewat DB transaction |
| 🗂️ | **Manajemen Kategori** | Pengelompokan barang yang fleksibel dan mudah diperluas |
| 📱 | **QR Code Generator** | Setiap barang bisa di-generate kode QR-nya via public API, siap diunduh |
| 📊 | **Dashboard Statistik** | Ringkasan jumlah barang, status stok, dan aktivitas transaksi terbaru |

## 🛠️ Tech Stack

- **Backend** — Laravel 12 (PHP 8.2+), Eloquent ORM
- **Database** — MySQL
- **Frontend** — Blade, Bootstrap 5.3, Vanilla JavaScript (Fetch API)
- **Ikon & Font** — Font Awesome 6, Google Fonts (Inter)
- **Autentikasi** — Laravel Auth + Custom Role Middleware
- **Integrasi Eksternal** — QR Server API (api.qrserver.com)

## 🔑 Hak Akses

```
Admin  → dashboard, CRUD barang, kategori, transaksi, QR code   (full access)
User   → lihat & cari data inventaris saja                     (read-only)
```

Percobaan mengakses halaman di luar peran akan langsung dihentikan oleh middleware dan menampilkan halaman **403 Forbidden** — tidak ada celah akses silang antar-role.

## ⚙️ Instalasi

```bash
git clone https://github.com/username/inventrack.git
cd inventrack

composer install
cp .env.example .env
php artisan key:generate

# sesuaikan kredensial database pada .env, lalu:
php artisan migrate

npm install && npm run build
php artisan serve
```

Buka `http://localhost:8000` dan aplikasi siap digunakan.

## 📸 Preview

> Tangkapan layar aplikasi dapat ditambahkan di sini (dashboard, live search, modul transaksi, QR code, dll).

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE) — bebas digunakan dan dimodifikasi untuk keperluan belajar maupun pengembangan lebih lanjut.

---

<div align="center">
Dibuat sebagai proyek praktikum Pemrograman Web
</div>
