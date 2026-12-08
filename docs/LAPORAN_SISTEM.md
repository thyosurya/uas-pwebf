# Laporan Sistem Informasi Pengelolaan Transportasi Lokal (TransLoka)

Dokumen ini disusun sebagai bahan pendamping laporan Tugas Besar Mata Kuliah **Pemrograman Web Berbasis Framework**.

## 1. Latar Belakang dan Tujuan
Pengelolaan transportasi lokal (seperti angkutan kota, bentor listrik, mikrobus antarkawasan, dan shuttle bandara) sering menghadapi kendala informasi jadwal yang tidak terpusat, ketidakpastian tarif resmi di lapangan, serta pencatatan penumpang dan keluhan layanan yang masih manual.

**TransLoka** dibangun menggunakan kerangka kerja **Laravel 13** (PHP 8.4) dan basis data relasional **MySQL 8.4** dengan tujuan:
1. Menyediakan portal informasi publik bagi penumpang untuk memeriksa rute, halte singgah, tarif resmi, dan jadwal keberangkatan secara dinamis.
2. Memfasilitasi pemesanan kursi secara transaksional yang mencegah kelebihan kapasitas (*overbooking*) serta menerbitkan tiket elektronik berbasis kode QR.
3. Memberikan dasbor operasional bagi petugas pengelola untuk mengelola terminal, rute, pengemudi, armada, penjadwalan tanpa bentrok, verifikasi check-in, tindak lanjut laporan layanan, hingga ekspor rekapitulasi CSV.

## 2. Arsitektur Aplikasi (Laravel MVC)
Aplikasi menerapkan pola **Model–View–Controller (MVC)**:
- **Models (`app/Models`)**: `User`, `Terminal`, `TransitRoute`, `Driver`, `Vehicle`, `Schedule`, `Booking`, `ServiceReport`. Seluruh relasi antar-entitas didefinisikan melalui Eloquent ORM (`belongsTo`, `hasMany`).
- **Controllers (`app/Http/Controllers`)**:
  - Publik & Penumpang: `PublicTransitController`, `BookingController`, `AuthController`, `ProfileController`.
  - Panel Pengelola (`Admin\`): `DashboardController`, `TerminalController`, `TransitRouteController`, `DriverController`, `VehicleController`, `ScheduleController`, `BookingManagementController`, `ServiceReportController`, `AnalyticsReportController`, `UserController`.
- **Middleware (`app/Http/Middleware/EnsureAdminOrOperator.php`)**: Membatasi akses ke seluruh rute `/admin/*` hanya bagi pengguna berstatus `admin` atau `operator`.
- **Views (`resources/views`)**: Templat Blade terstruktur dengan layout terpisah untuk publik (`layouts/public.blade.php`) dan panel pengelola (`layouts/admin.blade.php`), dipadukan dengan Tailwind CSS v4 dan bundling Vite (`resources/js/app.js`).

## 3. Diagram Relasi Entitas (ERD)

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : "membuat"
    USERS ||--o{ SERVICE_REPORTS : "melaporkan"
    TERMINALS ||--o{ TRANSIT_ROUTES : "asal_atau_tujuan"
    TRANSIT_ROUTES ||--o{ SCHEDULES : "memiliki"
    TRANSIT_ROUTES ||--o{ SERVICE_REPORTS : "terkait"
    DRIVERS ||--o{ VEHICLES : "ditugaskan_ke"
    DRIVERS ||--o{ SCHEDULES : "mengemudikan"
    VEHICLES ||--o{ SCHEDULES : "beroperasi_pada"
    VEHICLES ||--o{ SERVICE_REPORTS : "terkait"
    SCHEDULES ||--o{ BOOKINGS : "dipesan_dalam"
```

## 4. Kamus Data MySQL (`transloka_db`)

| Tabel | Kolom Utama | Fungsi |
| :--- | :--- | :--- |
| `users` | `id`, `name`, `email`, `role`, `phone`, `password` | Menyimpan akun `admin`, `operator`, dan `passenger`. |
| `terminals` | `id`, `code`, `name`, `type`, `district`, `address`, `is_active` | Data master terminal, halte, pelabuhan, dan kawasan kampus. |
| `transit_routes` | `id`, `code`, `name`, `origin_terminal_id`, `destination_terminal_id`, `stops` (JSON), `distance_km`, `estimated_minutes`, `fare`, `vehicle_category`, `corridor_color`, `is_active` | Data master trayek dan tarif resmi per koridor. |
| `drivers` | `id`, `license_number`, `name`, `phone`, `address`, `status`, `joined_at` | Data master pengemudi berlisensi. |
| `vehicles` | `id`, `unit_code`, `plate_number`, `category`, `brand_model`, `seat_capacity`, `manufacture_year`, `driver_id`, `status` | Data unit kendaraan dan kelaikan operasional. |
| `schedules` | `id`, `schedule_code`, `transit_route_id`, `vehicle_id`, `driver_id`, `departure_date`, `departure_time`, `arrival_time`, `available_seats`, `status` | Penjadwalan keberangkatan harian serta sisa kapasitas kursi. |
| `bookings` | `id`, `booking_code`, `schedule_id`, `user_id`, `passenger_name`, `passenger_phone`, `boarding_stop`, `seat_count`, `total_fare`, `payment_method`, `payment_reference`, `payment_status`, `paid_at`, `checkin_status`, `checked_in_at` | Transaksi pemesanan tiket, metode pembayaran, dan validasi check-in QR. |
| `service_reports` | `id`, `ticket_number`, `user_id`, `reporter_name`, `reporter_phone`, `transit_route_id`, `vehicle_id`, `category`, `message`, `status`, `operator_note` | Pengaduan/masukan penumpang serta tanggapan tindak lanjut operator. |

## 5. Matriks Hak Akses Pengguna

| Fitur / Modul | Tamu (Publik) | Penumpang (`passenger`) | Operator (`operator`) | Admin (`admin`) |
| :--- | :---: | :---: | :---: | :---: |
| Beranda, Rute, & Cari Jadwal AJAX | Ya | Ya | Ya | Ya |
| Pemesanan Tiket & Cetak E-Tiket QR | Ya | Ya | Ya | Ya |
| Kirim & Lacak Laporan Layanan | Ya | Ya | Ya | Ya |
| Riwayat Tiket Saya & Profil Akun | Tidak | Ya | Ya | Ya |
| CRUD Terminal, Rute, Armada, Pengemudi, Jadwal | Tidak | Tidak | Ya | Ya |
| Verifikasi Check-in Tiket & Tindak Lanjut Laporan | Tidak | Tidak | Ya | Ya |
| Rekap Operasional & Ekspor CSV | Tidak | Tidak | Ya | Ya |
| Manajemen Akun Pengguna Sistem (`/admin/users`) | Tidak | Tidak | Tidak | Ya |

## 6. Mekanisme Keamanan & Integritas Data
1. **Pencegahan Race Condition Kursi**: Proses pembuatan dan pembatalan tiket menggunakan `DB::transaction()` dengan `lockForUpdate()` pada baris jadwal sehingga pengurangan dan pengembalian `available_seats` tetap konsisten.
2. **Validasi Bentrok Penjadwalan**: `ScheduleController` menolak pembuatan atau pengubahan jadwal apabila unit armada atau pengemudi yang dipilih sudah terikat pada jadwal lain yang waktunya beririsan di tanggal yang sama.
3. **Proteksi RBAC & CSRF**: Seluruh formulir HTML dilindungi token `@csrf`, kata sandi di-hash menggunakan Bcrypt, dan rute pengelola dilindungi middleware `EnsureAdminOrOperator`.
