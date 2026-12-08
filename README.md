# TransLoka — Sistem Informasi Pengelolaan Transportasi Lokal

**TransLoka** adalah aplikasi web dinamis dan interaktif berbasis **Laravel 13 (PHP 8.4)** dan **MySQL 8.4** untuk pengelolaan transportasi lokal perkotaan (Angkot, Bentor Listrik, Mikrobus, dan Shuttle). Aplikasi ini dikembangkan sebagai proyek Tugas Besar Mata Kuliah Pemrograman Web Berbasis Framework.

## Fitur Utama

### Portal Penumpang & Publik
- **Beranda Operasional & Skema Koridor Interaktif (`/`)**: Menampilkan statistik langsung dari MySQL, peta skematik koridor SVG interaktif yang dapat diklik, daftar keberangkatan terdekat, direktori rute, serta kisi armada bertugas.
- **Pencarian Jadwal Dinamis (`/jadwal`)**: Penyaringan jadwal keberangkatan berdasarkan terminal asal, tujuan, kategori armada, tanggal, dan kata kunci secara dinamis melalui AJAX JSON.
- **Direktori Rute & Kalkulator Tarif (`/rute`)**: Daftar koridor lengkap dengan titik singgah, jarak tempuh, durasi perjalanan, daftar halte, dan kalkulator estimasi tarif penumpang.
- **Pemesanan Kursi & E-Tiket QR (`/pesan/{schedule}`, `/tiket/{bookingCode}`)**: Pemesanan kursi transaksional menggunakan `DB::transaction` dan `lockForUpdate()`, pemilihan metode pembayaran (`Tunai di Terminal`, `QRIS Loket Digital`, `Transfer Bank Lokal`), konfirmasi pembayaran digital, pembatalan tiket, serta kode QR yang dapat dicetak.
- **Laporan Kondisi Layanan (`/laporan-layanan`)**: Pengiriman keluhan/masukan penumpang dan pelacakan status tindak lanjut berdasarkan nomor tiket laporan (`LPR-...`).
- **Akun Penumpang (`/login`, `/register`, `/tiket-saya`, `/profil`)**: Riwayat pemesanan tiket pribadi serta pembaruan profil dan kata sandi.

### Panel Pengelola & Operator (`/admin`)
- **Ringkasan Operasional (`/admin`)**: Statistik pendapatan lunas, okupansi per koridor, verifikasi cepat check-in tiket, jadwal mendatang, dan antrean laporan terbaru.
- **Master Terminal & Halte (`/admin/terminals`)**: CRUD lengkap dengan validasi relasi rute.
- **Master Rute & Tarif (`/admin/routes`)**: CRUD koridor, daftar halte singgah JSON, jarak, durasi, warna koridor, dan tarif.
- **Master Armada (`/admin/vehicles`)** & **Master Pengemudi (`/admin/drivers`)**: CRUD kendaraan, kapasitas kursi, status kelaikan (`Beroperasi`, `Perawatan`, `Nonaktif`), dan penugasan pengemudi.
- **Manajemen Jadwal Keberangkatan (`/admin/schedules`)**: CRUD jadwal dengan penyaringan, pembaruan status cepat, serta deteksi bentrok jadwal armada dan pengemudi pada rentang jam yang sama.
- **Manajemen Pemesanan & Check-in (`/admin/bookings`)**: Verifikasi kode tiket, konfirmasi pembayaran tunai/digital, check-in penumpang, dan pembatalan kursi.
- **Tindak Lanjut Laporan (`/admin/reports`)**: Pembaruan status laporan (`Baru`, `Diproses`, `Selesai`) beserta catatan operator.
- **Rekap Operasional & Ekspor CSV (`/admin/rekap`, `/admin/rekap/export-csv`)**: Laporan periodik per koridor dan kategori armada yang dapat dicetak maupun diunduh dalam format CSV UTF-8.
- **Manajemen Pengguna Sistem (`/admin/users`)**: Pengelolaan akun `admin`, `operator`, dan `passenger` khusus administrator utama.

## Struktur Basis Data MySQL (`transloka_db`)
1. `users` — Akun pengguna (`admin`, `operator`, `passenger`)
2. `terminals` — Titik terminal, halte, pelabuhan, dan kawasan kampus
3. `transit_routes` — Trayek koridor, daftar halte singgah, jarak, durasi, dan tarif
4. `drivers` — Data pengemudi dan nomor SIM
5. `vehicles` — Data unit armada, nomor polisi, kategori, dan kapasitas kursi
6. `schedules` — Jadwal keberangkatan per rute, armada, pengemudi, dan sisa kursi
7. `bookings` — Pemesanan tiket, metode pembayaran, referensi bayar, status lunas, dan check-in
8. `service_reports` — Laporan layanan masyarakat dan catatan tindak lanjut operator

## Cara Menjalankan Proyek Secara Lokal
1. Pastikan PHP 8.4, Composer, Node.js, dan MySQL sudah terpasang, lalu buat database `transloka_db` di MySQL.
2. Salin konfigurasi `.env` dan sesuaikan koneksi MySQL (`DB_DATABASE=transloka_db`).
3. Jalankan instalasi dan migrasi:
   ```powershell
   composer install
   npm install
   npm run build
   php artisan migrate:fresh --seed
   php artisan serve
   ```
4. Buka `http://127.0.0.1:8000` di peramban web.

## Akun Pengujian Bawaan
| Peran | Email | Kata Sandi |
| :--- | :--- | :--- |
| Administrator Dinas | `admin@transloka.id` | `password123` |
| Operator Loket | `operator@transloka.id` | `password123` |
| Penumpang | `penumpang@transloka.id` | `password123` |

## Pengujian Otomatis
Jalankan seluruh rangkaian uji fitur PHPUnit:
```powershell
php artisan test
```

Dokumentasi sistem terstruktur untuk bahan laporan Tugas Besar tersedia di [docs/LAPORAN_SISTEM.md](docs/LAPORAN_SISTEM.md).
