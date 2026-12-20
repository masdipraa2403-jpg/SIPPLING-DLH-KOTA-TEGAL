# SIPPLING — Sistem Pengaduan dan Permohonan Lingkungan

Aplikasi web untuk pengaduan dan permohonan layanan lingkungan hidup pada **Dinas Lingkungan Hidup (DLH) Kota Tegal**. Dikembangkan dengan metode **Waterfall** sebagai Proyek Sistem Informasi, Program Studi Sistem Informasi, Universitas Bina Sarana Informatika Kampus Kota Tegal.

**Kelompok 17**
- Adi Prasetyo (19240175)
- Kevin Dwi Haryanto (19241811)

## Fitur Utama

- Informasi layanan lingkungan hidup, galeri, dan halaman publik untuk pengunjung.
- Registrasi dan login masyarakat (Member).
- Pengajuan pengaduan dan permohonan layanan beserta unggah berkas.
- Verifikasi pengajuan oleh Admin Bidang (setujui atau tolak disertai alasan).
- Penanganan pengajuan oleh Petugas dan pembaruan status: `diajukan`, `menunggu_penanganan`, `diproses`, `selesai`, `ditolak`.
- Dashboard untuk Super Admin, Kepala Bidang, dan Admin Bidang.
- Laporan pengajuan berdasarkan rentang tanggal, dapat diekspor ke PDF dan Excel.
- Notifikasi status pengajuan.
- Pengelolaan data pengguna, bidang, kategori layanan, dan galeri oleh Super Admin.

## Hak Akses

| Peran | Keterangan |
|---|---|
| Pengunjung | Melihat halaman publik tanpa login |
| Masyarakat (Member) | Mengajukan dan memantau pengajuan sendiri |
| Super Admin | Mengelola seluruh data dan pengguna, dapat menghapus data |
| Kepala Bidang | Memantau dashboard, daftar, dan detail pengajuan |
| Admin Bidang | Memverifikasi pengajuan pada bidangnya dan membuat laporan |
| Petugas | Menangani pengajuan yang telah disetujui Admin Bidang |

## Teknologi

- Laravel (PHP) dan Composer
- MySQL
- Bootstrap, Vite, Node.js
- XAMPP (lingkungan pengembangan)

## Instalasi

Prasyarat: PHP sesuai `composer.json`, Composer, Node.js dan npm, serta MySQL (misalnya lewat XAMPP).

```bash
# 1. Clone repository
git clone https://github.com/masdipraa2403-jpg/SIPPLING-DLH-KOTA-TEGAL.git
cd SIPPLING-DLH-KOTA-TEGAL

# 2. Pasang dependensi
composer install
npm install

# 3. Salin file konfigurasi lalu buat application key
cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama `db_sipling` di MySQL, lalu sesuaikan bagian ini pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sipling
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan dengan:

```bash
# 4. Buat tabel (dan data awal jika seeder tersedia)
php artisan migrate --seed

# 5. Tautkan folder penyimpanan agar unggahan dapat diakses
php artisan storage:link

# 6. Jalankan aplikasi
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser. Untuk pengembangan, jalankan `npm run dev` pada terminal terpisah.

## Struktur Database

Tabel utama: `users`, `profils`, `bidangs`, `kategoris`, `pengaduans`, `penanganans`, `galerys`, dan `notifications`. Skrip pembuatan tabel ada di `database/migrations`.

## Lisensi

Dibuat untuk keperluan akademik. Kerangka kerja Laravel berlisensi [MIT](https://opensource.org/licenses/MIT).
