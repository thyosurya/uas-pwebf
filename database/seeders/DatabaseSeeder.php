<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Driver;
use App\Models\Schedule;
use App\Models\ServiceReport;
use App\Models\Terminal;
use App\Models\TransitRoute;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Rahmatullah Hasan',
            'email' => 'admin@transloka.id',
            'role' => 'admin',
            'phone' => '081244001122',
            'password' => Hash::make('password123'),
        ]);

        $operator = User::create([
            'name' => 'Siti Nurhaliza Yusuf',
            'email' => 'operator@transloka.id',
            'role' => 'operator',
            'phone' => '081244002233',
            'password' => Hash::make('password123'),
        ]);

        $passenger = User::create([
            'name' => 'Fajar Pratama Datau',
            'email' => 'penumpang@transloka.id',
            'role' => 'passenger',
            'phone' => '085240018899',
            'password' => Hash::make('password123'),
        ]);

        $terminalsData = [
            [
                'code' => 'TRM-AND',
                'name' => 'Terminal Andalas',
                'type' => 'terminal',
                'district' => 'Kota Selatan',
                'address' => 'Jl. Prof. Dr. HB Jassin, Kelurahan Limba U Dua',
                'is_active' => true,
            ],
            [
                'code' => 'HLT-UNG',
                'name' => 'Halte Kampus UNG',
                'type' => 'kampus',
                'district' => 'Kota Tengah',
                'address' => 'Jl. Jenderal Sudirman No. 6, Dulalowo Timur',
                'is_active' => true,
            ],
            [
                'code' => 'TRM-LIM',
                'name' => 'Terminal Limboto',
                'type' => 'terminal',
                'district' => 'Limboto',
                'address' => 'Jl. Ahmad A. Wahab, Kayubulan, Kabupaten Gorontalo',
                'is_active' => true,
            ],
            [
                'code' => 'PLB-GRT',
                'name' => 'Pelabuhan Gorontalo',
                'type' => 'pelabuhan',
                'district' => 'Kota Timur',
                'address' => 'Jl. Mayor Dullah, Talumolo, Kawasan Pelabuhan',
                'is_active' => true,
            ],
            [
                'code' => 'HLT-PSR',
                'name' => 'Halte Pasar Sentral',
                'type' => 'halte',
                'district' => 'Kota Tengah',
                'address' => 'Jl. Sam Ratulangi, Kawasan Pasar Sentral Kota',
                'is_active' => true,
            ],
            [
                'code' => 'HLT-OTN',
                'name' => 'Halte Kawasan Otanaha',
                'type' => 'halte',
                'district' => 'Kota Barat',
                'address' => 'Jl. Usman Isa, Kelurahan Dembe Satu',
                'is_active' => true,
            ],
            [
                'code' => 'TRM-TLA',
                'name' => 'Terminal Telaga',
                'type' => 'terminal',
                'district' => 'Telaga',
                'address' => 'Jl. Trans Sulawesi, Bulila, Kecamatan Telaga',
                'is_active' => true,
            ],
            [
                'code' => 'HLT-BND',
                'name' => 'Halte Bandara Djalaluddin',
                'type' => 'halte',
                'district' => 'Tibawa',
                'address' => 'Jl. Bandara Djalaluddin, Tolotio, Kecamatan Tibawa',
                'is_active' => true,
            ],
        ];

        $terminals = [];
        foreach ($terminalsData as $item) {
            $terminals[$item['code']] = Terminal::create($item);
        }

        $routesData = [
            [
                'code' => 'TK-01',
                'name' => 'Koridor Andalas menuju Kampus UNG',
                'origin_terminal_id' => $terminals['TRM-AND']->id,
                'destination_terminal_id' => $terminals['HLT-UNG']->id,
                'stops' => ['Terminal Andalas', 'Simpang Lima Telaga', 'Halte Pasar Sentral', 'Bundaran Saronde', 'Halte Kampus UNG'],
                'distance_km' => 6.4,
                'estimated_minutes' => 22,
                'fare' => 5000,
                'vehicle_category' => 'Angkot',
                'corridor_color' => '#0F766E',
                'description' => 'Trayek angkutan kota reguler yang menghubungkan Terminal Andalas dengan pusat perdagangan dan kawasan pendidikan Universitas Negeri Gorontalo.',
                'is_active' => true,
            ],
            [
                'code' => 'TK-02',
                'name' => 'Koridor Andalas menuju Pelabuhan Gorontalo',
                'origin_terminal_id' => $terminals['TRM-AND']->id,
                'destination_terminal_id' => $terminals['PLB-GRT']->id,
                'stops' => ['Terminal Andalas', 'Halte Pasar Sentral', 'Taman Kota', 'Simpang Talumolo', 'Pelabuhan Gorontalo'],
                'distance_km' => 8.2,
                'estimated_minutes' => 28,
                'fare' => 6000,
                'vehicle_category' => 'Angkot',
                'corridor_color' => '#1D4ED8',
                'description' => 'Layanan pengumpan penumpang kapal penyeberangan dan wisatawan menuju kawasan pesisir Pelabuhan Gorontalo.',
                'is_active' => true,
            ],
            [
                'code' => 'BL-01',
                'name' => 'Lintas Bentor Listrik Sentral ke Otanaha',
                'origin_terminal_id' => $terminals['HLT-PSR']->id,
                'destination_terminal_id' => $terminals['HLT-OTN']->id,
                'stops' => ['Halte Pasar Sentral', 'Jembatan Tamalate', 'Kampung Bugis', 'Halte Kawasan Otanaha'],
                'distance_km' => 4.8,
                'estimated_minutes' => 18,
                'fare' => 8000,
                'vehicle_category' => 'Bentor Listrik',
                'corridor_color' => '#B45309',
                'description' => 'Angkutan bentor bertenaga baterai yang melayani kawasan jalan sempit pusat kota hingga kaki benteng bersejarah Otanaha.',
                'is_active' => true,
            ],
            [
                'code' => 'MK-01',
                'name' => 'Koridor Andalas menuju Terminal Limboto',
                'origin_terminal_id' => $terminals['TRM-AND']->id,
                'destination_terminal_id' => $terminals['TRM-LIM']->id,
                'stops' => ['Terminal Andalas', 'Terminal Telaga', 'Simpang Pentadio', 'Menara Keagungan', 'Terminal Limboto'],
                'distance_km' => 16.5,
                'estimated_minutes' => 40,
                'fare' => 10000,
                'vehicle_category' => 'Mikrobus',
                'corridor_color' => '#0E7490',
                'description' => 'Trayek penghubung antarkawasan Kota Gorontalo dan pusat pemerintahan Kabupaten Gorontalo di Limboto.',
                'is_active' => true,
            ],
            [
                'code' => 'MK-02',
                'name' => 'Koridor Kampus UNG menuju Terminal Telaga',
                'origin_terminal_id' => $terminals['HLT-UNG']->id,
                'destination_terminal_id' => $terminals['TRM-TLA']->id,
                'stops' => ['Halte Kampus UNG', 'Simpang Patung Nani', 'Terminal Andalas', 'Terminal Telaga'],
                'distance_km' => 9.8,
                'estimated_minutes' => 30,
                'fare' => 7000,
                'vehicle_category' => 'Mikrobus',
                'corridor_color' => '#334155',
                'description' => 'Trayek mahasiswa dan pekerja komuter dari wilayah penyangga Telaga menuju pusat kota dan kampus.',
                'is_active' => true,
            ],
            [
                'code' => 'SH-01',
                'name' => 'Shuttle Kota menuju Bandara Djalaluddin',
                'origin_terminal_id' => $terminals['TRM-AND']->id,
                'destination_terminal_id' => $terminals['HLT-BND']->id,
                'stops' => ['Terminal Andalas', 'Terminal Telaga', 'Terminal Limboto', 'Halte Bandara Djalaluddin'],
                'distance_km' => 32.0,
                'estimated_minutes' => 55,
                'fare' => 25000,
                'vehicle_category' => 'Shuttle',
                'corridor_color' => '#1E3A8A',
                'description' => 'Layanan angkutan khusus terjadwal menuju terminal keberangkatan Bandara Djalaluddin dengan bagasi terpisah.',
                'is_active' => true,
            ],
        ];

        $routes = [];
        foreach ($routesData as $item) {
            $routes[$item['code']] = TransitRoute::create($item);
        }

        $driversData = [
            [
                'license_number' => 'SIM-B1-750101',
                'name' => 'Ridwan Gobel',
                'phone' => '081340112201',
                'address' => 'Jl. Palma No. 14, Kota Selatan',
                'status' => 'aktif',
                'joined_at' => '2022-03-15',
            ],
            [
                'license_number' => 'SIM-A-750102',
                'name' => 'Hendra Pomalingo',
                'phone' => '081340112202',
                'address' => 'Jl. Nani Wartabone, Kota Timur',
                'status' => 'aktif',
                'joined_at' => '2023-01-10',
            ],
            [
                'license_number' => 'SIM-C-750103',
                'name' => 'Yusuf Hulopi',
                'phone' => '081340112203',
                'address' => 'Kelurahan Biawu, Kota Selatan',
                'status' => 'aktif',
                'joined_at' => '2024-06-01',
            ],
            [
                'license_number' => 'SIM-B1-750104',
                'name' => 'Arifudin Monoarfa',
                'phone' => '081340112204',
                'address' => 'Desa Bulila, Kecamatan Telaga',
                'status' => 'aktif',
                'joined_at' => '2021-11-20',
            ],
            [
                'license_number' => 'SIM-B1-750105',
                'name' => 'Zulkifli Lahay',
                'phone' => '081340112205',
                'address' => 'Kelurahan Kayubulan, Limboto',
                'status' => 'aktif',
                'joined_at' => '2023-08-08',
            ],
            [
                'license_number' => 'SIM-A-750106',
                'name' => 'Imran Biki',
                'phone' => '081340112206',
                'address' => 'Kelurahan Dembe Satu, Kota Barat',
                'status' => 'cuti',
                'joined_at' => '2022-09-12',
            ],
        ];

        $drivers = [];
        foreach ($driversData as $index => $item) {
            $drivers[$index] = Driver::create($item);
        }

        $vehiclesData = [
            [
                'unit_code' => 'ARM-01',
                'plate_number' => 'DM 1042 AA',
                'category' => 'Angkot',
                'brand_model' => 'Daihatsu Gran Max',
                'seat_capacity' => 11,
                'manufacture_year' => 2023,
                'driver_id' => $drivers[0]->id,
                'status' => 'operating',
                'notes' => 'Unit rutin koridor Andalas dan Kampus UNG.',
            ],
            [
                'unit_code' => 'ARM-02',
                'plate_number' => 'DM 1185 AB',
                'category' => 'Angkot',
                'brand_model' => 'Suzuki Carry Minibus',
                'seat_capacity' => 10,
                'manufacture_year' => 2022,
                'driver_id' => $drivers[1]->id,
                'status' => 'operating',
                'notes' => 'Dilengkapi penanda trayek elektronik di kaca depan.',
            ],
            [
                'unit_code' => 'ARM-03',
                'plate_number' => 'DM 4401 EB',
                'category' => 'Bentor Listrik',
                'brand_model' => 'Viar E-Bentor Urban',
                'seat_capacity' => 3,
                'manufacture_year' => 2025,
                'driver_id' => $drivers[2]->id,
                'status' => 'operating',
                'notes' => 'Pengisian daya di stasiun Halte Pasar Sentral.',
            ],
            [
                'unit_code' => 'ARM-04',
                'plate_number' => 'DM 7019 AL',
                'category' => 'Mikrobus',
                'brand_model' => 'Isuzu Elf NLR 55',
                'seat_capacity' => 18,
                'manufacture_year' => 2023,
                'driver_id' => $drivers[3]->id,
                'status' => 'operating',
                'notes' => 'Pendingin kabin aktif dan rak barang bagian atas.',
            ],
            [
                'unit_code' => 'ARM-05',
                'plate_number' => 'DM 7088 AL',
                'category' => 'Mikrobus',
                'brand_model' => 'Mitsubishi Colt Diesel FE',
                'seat_capacity' => 16,
                'manufacture_year' => 2021,
                'driver_id' => $drivers[4]->id,
                'status' => 'operating',
                'notes' => 'Melayani jalur komuter Telaga dan Limboto.',
            ],
            [
                'unit_code' => 'ARM-06',
                'plate_number' => 'DM 8820 SH',
                'category' => 'Shuttle',
                'brand_model' => 'Toyota HiAce Commuter',
                'seat_capacity' => 14,
                'manufacture_year' => 2024,
                'driver_id' => $drivers[0]->id,
                'status' => 'operating',
                'notes' => 'Unit prioritas rute Bandara Djalaluddin.',
            ],
            [
                'unit_code' => 'ARM-07',
                'plate_number' => 'DM 1290 AC',
                'category' => 'Angkot',
                'brand_model' => 'Daihatsu Gran Max',
                'seat_capacity' => 11,
                'manufacture_year' => 2021,
                'driver_id' => $drivers[5]->id,
                'status' => 'maintenance',
                'notes' => 'Pemeriksaan sistem pengereman berkala di bengkel dinas.',
            ],
        ];

        $vehicles = [];
        foreach ($vehiclesData as $item) {
            $vehicles[$item['unit_code']] = Vehicle::create($item);
        }

        $today = Carbon::today()->toDateString();
        $tomorrow = Carbon::tomorrow()->toDateString();

        $schedulesData = [
            [
                'schedule_code' => 'JDW-0101',
                'transit_route_id' => $routes['TK-01']->id,
                'vehicle_id' => $vehicles['ARM-01']->id,
                'driver_id' => $drivers[0]->id,
                'departure_date' => $today,
                'departure_time' => '07:00:00',
                'arrival_time' => '07:22:00',
                'available_seats' => 9,
                'status' => 'arrived',
                'notes' => 'Perjalanan pagi tiba tepat waktu.',
            ],
            [
                'schedule_code' => 'JDW-0102',
                'transit_route_id' => $routes['TK-01']->id,
                'vehicle_id' => $vehicles['ARM-01']->id,
                'driver_id' => $drivers[0]->id,
                'departure_date' => $today,
                'departure_time' => '13:30:00',
                'arrival_time' => '13:52:00',
                'available_seats' => 8,
                'status' => 'scheduled',
                'notes' => 'Keberangkatan siang dari Terminal Andalas jalur A.',
            ],
            [
                'schedule_code' => 'JDW-0103',
                'transit_route_id' => $routes['TK-02']->id,
                'vehicle_id' => $vehicles['ARM-02']->id,
                'driver_id' => $drivers[1]->id,
                'departure_date' => $today,
                'departure_time' => '14:15:00',
                'arrival_time' => '14:43:00',
                'available_seats' => 10,
                'status' => 'scheduled',
                'notes' => 'Terhubung dengan kedatangan kapal feri sore.',
            ],
            [
                'schedule_code' => 'JDW-0104',
                'transit_route_id' => $routes['BL-01']->id,
                'vehicle_id' => $vehicles['ARM-03']->id,
                'driver_id' => $drivers[2]->id,
                'departure_date' => $today,
                'departure_time' => '15:00:00',
                'arrival_time' => '15:18:00',
                'available_seats' => 2,
                'status' => 'scheduled',
                'notes' => 'Kapasitas maksimum 3 penumpang dewasa.',
            ],
            [
                'schedule_code' => 'JDW-0105',
                'transit_route_id' => $routes['MK-01']->id,
                'vehicle_id' => $vehicles['ARM-04']->id,
                'driver_id' => $drivers[3]->id,
                'departure_date' => $today,
                'departure_time' => '16:00:00',
                'arrival_time' => '16:40:00',
                'available_seats' => 15,
                'status' => 'scheduled',
                'notes' => 'Berangkat dari peron 2 Terminal Andalas.',
            ],
            [
                'schedule_code' => 'JDW-0106',
                'transit_route_id' => $routes['MK-02']->id,
                'vehicle_id' => $vehicles['ARM-05']->id,
                'driver_id' => $drivers[4]->id,
                'departure_date' => $today,
                'departure_time' => '17:00:00',
                'arrival_time' => '17:30:00',
                'available_seats' => 16,
                'status' => 'scheduled',
                'notes' => 'Jadwal pulang perkuliahan Kampus UNG.',
            ],
            [
                'schedule_code' => 'JDW-0107',
                'transit_route_id' => $routes['SH-01']->id,
                'vehicle_id' => $vehicles['ARM-06']->id,
                'driver_id' => $drivers[0]->id,
                'departure_date' => $today,
                'departure_time' => '18:30:00',
                'arrival_time' => '19:25:00',
                'available_seats' => 12,
                'status' => 'scheduled',
                'notes' => 'Penumpang diharap hadir 15 menit sebelum berangkat.',
            ],
            [
                'schedule_code' => 'JDW-0201',
                'transit_route_id' => $routes['TK-01']->id,
                'vehicle_id' => $vehicles['ARM-01']->id,
                'driver_id' => $drivers[0]->id,
                'departure_date' => $tomorrow,
                'departure_time' => '07:30:00',
                'arrival_time' => '07:52:00',
                'available_seats' => 11,
                'status' => 'scheduled',
                'notes' => 'Keberangkatan pagi menuju kampus.',
            ],
            [
                'schedule_code' => 'JDW-0202',
                'transit_route_id' => $routes['MK-01']->id,
                'vehicle_id' => $vehicles['ARM-04']->id,
                'driver_id' => $drivers[3]->id,
                'departure_date' => $tomorrow,
                'departure_time' => '09:00:00',
                'arrival_time' => '09:40:00',
                'available_seats' => 18,
                'status' => 'scheduled',
                'notes' => 'Layanan reguler pagi menuju Limboto.',
            ],
            [
                'schedule_code' => 'JDW-0203',
                'transit_route_id' => $routes['SH-01']->id,
                'vehicle_id' => $vehicles['ARM-06']->id,
                'driver_id' => $drivers[4]->id,
                'departure_date' => $tomorrow,
                'departure_time' => '06:00:00',
                'arrival_time' => '06:55:00',
                'available_seats' => 14,
                'status' => 'scheduled',
                'notes' => 'Shuttle penerbangan pagi Bandara Djalaluddin.',
            ],
        ];

        $schedules = [];
        foreach ($schedulesData as $item) {
            $schedules[$item['schedule_code']] = Schedule::create($item);
        }

        Booking::create([
            'booking_code' => 'TLK-261205-1001',
            'schedule_id' => $schedules['JDW-0101']->id,
            'user_id' => $passenger->id,
            'passenger_name' => 'Fajar Pratama Datau',
            'passenger_phone' => '085240018899',
            'boarding_stop' => 'Terminal Andalas',
            'seat_count' => 2,
            'total_fare' => 10000,
            'payment_method' => 'qris',
            'payment_reference' => 'PAY-261205-A101',
            'payment_status' => 'paid',
            'paid_at' => Carbon::now()->subHours(3),
            'checkin_status' => 'checked_in',
            'checked_in_at' => Carbon::now()->subHours(2),
        ]);

        Booking::create([
            'booking_code' => 'TLK-261205-1002',
            'schedule_id' => $schedules['JDW-0102']->id,
            'user_id' => $passenger->id,
            'passenger_name' => 'Fajar Pratama Datau',
            'passenger_phone' => '085240018899',
            'boarding_stop' => 'Halte Pasar Sentral',
            'seat_count' => 3,
            'total_fare' => 15000,
            'payment_method' => 'qris',
            'payment_reference' => 'PAY-261205-A102',
            'payment_status' => 'paid',
            'paid_at' => Carbon::now()->subHour(),
            'checkin_status' => 'not_checked_in',
        ]);

        Booking::create([
            'booking_code' => 'TLK-261205-1003',
            'schedule_id' => $schedules['JDW-0104']->id,
            'user_id' => null,
            'passenger_name' => 'Nadia Kartika Mohi',
            'passenger_phone' => '082199887766',
            'boarding_stop' => 'Halte Pasar Sentral',
            'seat_count' => 1,
            'total_fare' => 8000,
            'payment_method' => 'tunai',
            'payment_reference' => 'PAY-261205-A103',
            'payment_status' => 'paid',
            'paid_at' => Carbon::now()->subMinutes(45),
            'checkin_status' => 'not_checked_in',
        ]);

        Booking::create([
            'booking_code' => 'TLK-261205-1004',
            'schedule_id' => $schedules['JDW-0105']->id,
            'user_id' => null,
            'passenger_name' => 'Budi Santoso Podungge',
            'passenger_phone' => '085399112233',
            'boarding_stop' => 'Terminal Telaga',
            'seat_count' => 3,
            'total_fare' => 30000,
            'payment_method' => 'transfer',
            'payment_reference' => 'PAY-261205-A104',
            'payment_status' => 'pending',
            'checkin_status' => 'not_checked_in',
        ]);

        Booking::create([
            'booking_code' => 'TLK-261205-1005',
            'schedule_id' => $schedules['JDW-0107']->id,
            'user_id' => null,
            'passenger_name' => 'Dewi Lestari Pakaya',
            'passenger_phone' => '081143209876',
            'boarding_stop' => 'Terminal Andalas',
            'seat_count' => 2,
            'total_fare' => 50000,
            'payment_method' => 'transfer',
            'payment_reference' => 'PAY-261205-A105',
            'payment_status' => 'paid',
            'paid_at' => Carbon::now()->subMinutes(30),
            'checkin_status' => 'not_checked_in',
        ]);

        ServiceReport::create([
            'ticket_number' => 'LPR-261205-001',
            'user_id' => $passenger->id,
            'reporter_name' => 'Fajar Pratama Datau',
            'reporter_phone' => '085240018899',
            'transit_route_id' => $routes['TK-01']->id,
            'vehicle_id' => $vehicles['ARM-01']->id,
            'category' => 'fasilitas_halte',
            'message' => 'Papan informasi jadwal di Halte Pasar Sentral perlu pencahayaan tambahan pada sore hari agar mudah terbaca penumpang.',
            'status' => 'diproses',
            'operator_note' => 'Petugas teknis dijadwalkan melakukan pemasangan lampu penerangan halte pekan ini.',
        ]);

        ServiceReport::create([
            'ticket_number' => 'LPR-261205-002',
            'user_id' => null,
            'reporter_name' => 'Rina Agustina',
            'reporter_phone' => '082233445566',
            'transit_route_id' => $routes['MK-01']->id,
            'vehicle_id' => $vehicles['ARM-04']->id,
            'category' => 'ketepatan_waktu',
            'message' => 'Mikrobus koridor Limboto berangkat tepat waktu dan kabin dalam kondisi bersih.',
            'status' => 'selesai',
            'operator_note' => 'Terima kasih atas masukan positif untuk evaluasi kinerja pengemudi.',
        ]);

        ServiceReport::create([
            'ticket_number' => 'LPR-261205-003',
            'user_id' => null,
            'reporter_name' => 'Dedi Kurniawan',
            'reporter_phone' => '081277665544',
            'transit_route_id' => $routes['TK-02']->id,
            'vehicle_id' => $vehicles['ARM-02']->id,
            'category' => 'kondisi_armada',
            'message' => 'Pintu geser sebelah kiri pada unit ARM-02 sedikit seret saat dibuka di Halte Taman Kota.',
            'status' => 'baru',
            'operator_note' => null,
        ]);
    }
}
