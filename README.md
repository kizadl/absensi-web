# E-Presensi — Web Admin (Panel Dosen)

Panel admin berbasis **Laravel** untuk sistem presensi mahasiswa berbasis **geofence** (lokasi).
Dosen/admin mengelola mahasiswa, mata kuliah, titik kampus, dan melihat rekap presensi.
Aplikasi mahasiswanya ada di repo terpisah: **[absensi-mobile](https://github.com/kizadl/absensi-mobile)** (Flutter).

> Backend ini menyediakan REST API (Sanctum token) yang dipakai oleh aplikasi mobile, **sekaligus** panel web admin (Blade).

---

## ✨ Fitur

- Login admin (dosen) + autentikasi token (Sanctum) untuk mobile
- CRUD **Mahasiswa** (+ reset password)
- CRUD **Mata Kuliah** — tiap matkul punya jam masuk / batas terlambat / jam pulang sendiri
- **Pengaturan geofence**: titik kampus (cari lewat peta) + radius (meter)
- Rekap **Presensi** per matkul + export
- Validasi jarak presensi dihitung ulang di server (haversine) terhadap titik kampus

---

## 🧰 Prasyarat (yang harus terpasang di laptop)

| Kebutuhan | Versi minimal | Catatan |
|-----------|---------------|---------|
| **PHP** | 8.2+ (dikembangkan di 8.3) | dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`/`zip` |
| **Composer** | 2.x | manajer paket PHP |
| **MySQL / MariaDB** | MySQL 8 / MariaDB 10.4+ | atau pakai bundel **Laragon / XAMPP** |
| **Node.js + npm** | Node 18+ | untuk build aset (Vite + Tailwind) |
| **Git** | — | untuk clone repo |

> 💡 **Paling gampang di Windows: pakai [Laragon](https://laragon.org/)** — sudah sepaket PHP + MySQL + Composer. Tinggal taruh project di `C:\laragon\www\`.

---

## 🚀 Cara Setup

```bash
# 1. Clone
git clone https://github.com/kizadl/absensi-web.git
cd absensi-web

# 2. Install dependency PHP & JS
composer install
npm install

# 3. Siapkan file environment
cp .env.example .env        # Windows (CMD/PowerShell): copy .env.example .env
php artisan key:generate
```

### 4. Atur koneksi database di `.env`

Buka file `.env`, **ganti bagian database** menjadi MySQL (defaultnya masih sqlite):

```env
APP_NAME=E-Presensi
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=epresensi
DB_USERNAME=root
DB_PASSWORD=          # Laragon/XAMPP biasanya kosong; isi kalau MySQL-mu pakai password
```

Lalu **buat database kosong** bernama `epresensi` (lewat phpMyAdmin / HeidiSQL / Adminer, atau CLI):

```sql
CREATE DATABASE epresensi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Migrasi + isi data awal (seeder)

```bash
php artisan migrate --seed
```

### 6. Build aset frontend + jalankan server

```bash
npm run build          # build sekali (produksi). Untuk live-reload saat ngoprek: npm run dev
php artisan serve
```

Buka **http://127.0.0.1:8000** 🎉

---

## 🔑 Akun default (hasil seeder)

| Peran | Login | Password | Dipakai di |
|-------|-------|----------|-----------|
| **Admin / Dosen** | `admin@kampus.ac.id` | `password` | Web (panel ini) |
| **Mahasiswa** | `adit` | `password` | Aplikasi **mobile** |

---

## 📍 Penting: atur lokasi kampus dulu

Geofence default seed berada di **Jember**. Sebelum tes presensi dari HP:

1. Login admin → menu **Pengaturan**
2. Cari lokasi kampus/rumahmu di kolom **Cari Lokasi** (atau klik/geser pin di peta)
3. Atur **radius** (mis. 100 m), lalu **Simpan**

Mahasiswa hanya bisa presensi kalau berada dalam radius ini dari titik kampus.

---

## 🔗 Menghubungkan aplikasi mobile

Aplikasi mobile perlu tahu alamat API backend ini. Defaultnya `http://127.0.0.1:8000/api`.
Cara mengarahkannya tergantung HP/emulator — **baca [README absensi-mobile](https://github.com/kizadl/absensi-mobile)** bagian *Konfigurasi Backend URL*.

Kalau backend mau diakses dari HP fisik di **WiFi yang sama**, jalankan server dengan:

```bash
php artisan serve --host=0.0.0.0
```

lalu app mobile pakai `http://<IP-LAN-laptop>:8000/api` (cek IP dengan `ipconfig`).

---

## 🛠️ Perintah berguna

```bash
php artisan test                 # jalankan test suite (Pest)
php artisan migrate:fresh --seed # reset DB + isi ulang data awal
npm run dev                      # Vite dev server (hot reload aset)
./vendor/bin/pint                # format kode PHP
```

---

## 🧯 Troubleshooting

- **Halaman blank / error aset** → jalankan `npm run build` (atau `npm run dev`).
- **`could not find driver`** → ekstensi `pdo_mysql` belum aktif di `php.ini`.
- **`SQLSTATE... Access denied`** → cek `DB_USERNAME` / `DB_PASSWORD` di `.env`.
- **`APP_KEY` error** → jalankan `php artisan key:generate`.
- **Mau cepat tanpa MySQL?** Biarkan `DB_CONNECTION=sqlite`, jalankan
  `php artisan migrate --seed` (file `database/database.sqlite` dibuat otomatis). Untuk tugas ini disarankan tetap MySQL.

---

## 📦 Tech stack

Laravel 12 · Sanctum · Breeze (Blade) · Tailwind CSS · Vite · Leaflet/OpenStreetMap · Chart.js · Pest · MySQL
