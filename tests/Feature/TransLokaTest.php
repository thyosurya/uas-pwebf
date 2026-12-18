<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Driver;
use App\Models\Schedule;
use App\Models\ServiceReport;
use App\Models\Terminal;
use App\Models\TransitRoute;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransLokaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('Sistem Pengelolaan Transportasi Lokal');
        $this->get('/jadwal')->assertOk()->assertSee('Jadwal Keberangkatan Transportasi Lokal');
        $this->get('/rute')->assertOk()->assertSee('Direktori Rute, Halte, dan Tarif Resmi');
        $this->get('/tiket/cek')->assertOk()->assertSee('Periksa Tiket Elektronik');
        $this->get('/laporan-layanan')->assertOk()->assertSee('Laporan Kondisi Layanan Transportasi');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_schedule_json_filtering_works(): void
    {
        $response = $this->getJson('/jadwal?category=Bentor+Listrik');

        $response->assertOk()
            ->assertJsonStructure([
                'count',
                'schedules' => [
                    '*' => ['id', 'schedule_code', 'route_code', 'category', 'fare', 'available_seats'],
                ],
            ]);

        $this->assertGreaterThanOrEqual(1, $response->json('count'));
    }

    public function test_passenger_can_book_and_cancel_ticket_atomically(): void
    {
        $schedule = Schedule::where('status', 'scheduled')
            ->where('available_seats', '>=', 2)
            ->firstOrFail();

        $initialSeats = $schedule->available_seats;

        $response = $this->post(route('bookings.store', $schedule), [
            'passenger_name' => 'Test Penumpang',
            'passenger_phone' => '081234567890',
            'boarding_stop' => 'Terminal Andalas',
            'seat_count' => 2,
            'payment_method' => 'qris',
        ]);

        $booking = Booking::where('passenger_name', 'Test Penumpang')->firstOrFail();
        $response->assertRedirect(route('bookings.show', $booking->booking_code));
        $this->assertSame('qris', $booking->payment_method);
        $this->assertNotNull($booking->payment_reference);

        $schedule->refresh();
        $this->assertSame($initialSeats - 2, $schedule->available_seats);

        $this->get(route('bookings.show', $booking->booking_code))
            ->assertOk()
            ->assertSee($booking->booking_code);

        // Confirm digital payment
        $this->post(route('bookings.confirm-payment', $booking->booking_code), [
            'passenger_phone' => '081234567890',
        ])->assertRedirect();

        $booking->refresh();
        $this->assertSame('paid', $booking->payment_status);
        $this->assertNotNull($booking->paid_at);

        // Cancel ticket and verify seat restoration
        $this->post(route('bookings.cancel-passenger', $booking->booking_code), [
            'passenger_phone' => '081234567890',
        ])->assertRedirect();

        $booking->refresh();
        $schedule->refresh();
        $this->assertSame('cancelled', $booking->payment_status);
        $this->assertSame($initialSeats, $schedule->available_seats);
    }

    public function test_passenger_cannot_access_admin_panel(): void
    {
        $passenger = User::where('email', 'penumpang@transloka.id')->firstOrFail();

        $this->actingAs($passenger)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_manage_resources_and_verify_tickets(): void
    {
        $admin = User::where('email', 'admin@transloka.id')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan Operasional');

        // Create terminal
        $this->actingAs($admin)->post(route('admin.terminals.store'), [
            'code' => 'HLT-BARU',
            'name' => 'Halte Taman Budaya',
            'type' => 'halte',
            'district' => 'Kota Selatan',
            'address' => 'Jl. Sudirman No. 12',
            'is_active' => '1',
        ])->assertRedirect(route('admin.terminals.index'));

        $this->assertDatabaseHas('terminals', ['code' => 'HLT-BARU']);

        // Create driver
        $this->actingAs($admin)->post(route('admin.drivers.store'), [
            'license_number' => 'SIM-B1-999001',
            'name' => 'Ahmad Ismail',
            'phone' => '081200009999',
            'address' => 'Kota Tengah',
            'status' => 'aktif',
        ])->assertRedirect(route('admin.drivers.index'));

        $this->assertDatabaseHas('drivers', ['license_number' => 'SIM-B1-999001']);

        // Verify ticket code
        $pendingBooking = Booking::where('payment_status', 'pending')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.bookings.verify'), [
            'booking_code' => $pendingBooking->booking_code,
        ])->assertRedirect();

        $pendingBooking->refresh();
        $this->assertSame('paid', $pendingBooking->payment_status);
        $this->assertSame('checked_in', $pendingBooking->checkin_status);

        // Update service report
        $report = ServiceReport::firstOrFail();
        $this->actingAs($admin)->patch(route('admin.reports.update', $report), [
            'status' => 'selesai',
            'operator_note' => 'Sudah ditindaklanjuti oleh teknisi.',
        ])->assertRedirect();

        $report->refresh();
        $this->assertSame('selesai', $report->status);
    }

    public function test_public_can_submit_and_track_service_report(): void
    {
        $route = TransitRoute::firstOrFail();
        $vehicle = Vehicle::firstOrFail();

        $response = $this->post(route('reports.submit'), [
            'reporter_name' => 'Citra Wulandari',
            'reporter_phone' => '081355667788',
            'transit_route_id' => $route->id,
            'vehicle_id' => $vehicle->id,
            'category' => 'ketepatan_waktu',
            'message' => 'Keberangkatan sore berjalan tertib dan tepat waktu sesuai jadwal.',
        ]);

        $report = ServiceReport::where('reporter_name', 'Citra Wulandari')->firstOrFail();
        $response->assertRedirect(route('reports.page', ['ticket_number' => $report->ticket_number]));

        $this->get(route('reports.page', ['ticket_number' => $report->ticket_number]))
            ->assertOk()
            ->assertSee($report->ticket_number);
    }

    public function test_authenticated_user_can_update_profile_and_password(): void
    {
        $passenger = User::where('email', 'penumpang@transloka.id')->firstOrFail();

        $this->actingAs($passenger)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee($passenger->email);

        $this->actingAs($passenger)
            ->put(route('profile.update'), [
                'name' => 'Fajar Datau Updated',
                'phone' => '085240019900',
            ])
            ->assertRedirect();

        $passenger->refresh();
        $this->assertSame('Fajar Datau Updated', $passenger->name);
        $this->assertSame('085240019900', $passenger->phone);

        $this->actingAs($passenger)
            ->put(route('profile.password'), [
                'current_password' => 'password123',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ])
            ->assertRedirect();
    }

    public function test_schedule_conflict_validation_blocks_overlapping_vehicle_or_driver(): void
    {
        $admin = User::where('email', 'admin@transloka.id')->firstOrFail();
        $existing = Schedule::where('schedule_code', 'JDW-0102')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.schedules.store'), [
            'schedule_code' => 'JDW-BENTROK',
            'transit_route_id' => $existing->transit_route_id,
            'vehicle_id' => $existing->vehicle_id,
            'driver_id' => $existing->driver_id,
            'departure_date' => $existing->departure_date->toDateString(),
            'departure_time' => '13:40',
            'arrival_time' => '14:10',
            'status' => 'scheduled',
        ]);

        $response->assertSessionHasErrors('vehicle_id');
        $this->assertDatabaseMissing('schedules', ['schedule_code' => 'JDW-BENTROK']);
    }

    public function test_admin_can_manage_users_and_operator_is_forbidden(): void
    {
        $admin = User::where('email', 'admin@transloka.id')->firstOrFail();
        $operator = User::where('email', 'operator@transloka.id')->firstOrFail();

        $this->actingAs($operator)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('admin@transloka.id');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Petugas Baru',
            'email' => 'petugas@transloka.id',
            'role' => 'operator',
            'phone' => '081211112222',
            'password' => 'password123',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'petugas@transloka.id',
            'role' => 'operator',
        ]);
    }

    public function test_admin_can_view_recap_and_export_csv(): void
    {
        $admin = User::where('email', 'admin@transloka.id')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.analytics.index'))
            ->assertOk()
            ->assertSee('Rekap Pendapatan per Koridor');

        $csvResponse = $this->actingAs($admin)
            ->get(route('admin.analytics.export-csv'));

        $csvResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('Content-Type'));
    }

    public function test_admin_master_filtering_and_quick_toggles_work(): void
    {
        $admin = User::where('email', 'admin@transloka.id')->firstOrFail();

        // Terminals filter & toggle
        $this->actingAs($admin)
            ->get(route('admin.terminals.index', ['type' => 'pelabuhan', 'q' => 'Pelabuhan']))
            ->assertOk()
            ->assertSee('PLB-GRT')
            ->assertDontSee('TRM-LIM');

        $terminal = Terminal::where('code', 'PLB-GRT')->firstOrFail();
        $this->actingAs($admin)
            ->patch(route('admin.terminals.toggle', $terminal))
            ->assertRedirect();
        $this->assertFalse($terminal->fresh()->is_active);

        // Routes filter & toggle
        $this->actingAs($admin)
            ->get(route('admin.routes.index', ['category' => 'Shuttle', 'sort' => 'fare_desc']))
            ->assertOk()
            ->assertSee('SH-01')
            ->assertDontSee('BL-01');

        $route = TransitRoute::where('code', 'SH-01')->firstOrFail();
        $this->actingAs($admin)
            ->patch(route('admin.routes.toggle', $route))
            ->assertRedirect();
        $this->assertFalse($route->fresh()->is_active);

        // Drivers filter & quick status
        $this->actingAs($admin)
            ->get(route('admin.drivers.index', ['status' => 'cuti']))
            ->assertOk()
            ->assertSee('Imran Biki');

        $driver = Driver::where('status', 'cuti')->firstOrFail();
        $this->actingAs($admin)
            ->patch(route('admin.drivers.status', $driver), ['status' => 'aktif'])
            ->assertRedirect();
        $this->assertSame('aktif', $driver->fresh()->status);

        // Vehicles filter & quick status
        $this->actingAs($admin)
            ->get(route('admin.vehicles.index', ['status' => 'maintenance', 'category' => 'Angkot']))
            ->assertOk()
            ->assertSee('ARM-07');

        $vehicle = Vehicle::where('unit_code', 'ARM-07')->firstOrFail();
        $this->actingAs($admin)
            ->patch(route('admin.vehicles.status', $vehicle), ['status' => 'operating'])
            ->assertRedirect();
        $this->assertSame('operating', $vehicle->fresh()->status);
    }

    public function test_admin_schedule_filtering_and_duplicate_next_day_work(): void
    {
        $admin = User::where('email', 'admin@transloka.id')->firstOrFail();
        $schedule = Schedule::where('schedule_code', 'JDW-0104')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.schedules.index', [
                'transit_route_id' => $schedule->transit_route_id,
                'status' => 'scheduled',
            ]))
            ->assertOk()
            ->assertSee('JDW-0104');

        $beforeCount = Schedule::count();
        $this->actingAs($admin)
            ->post(route('admin.schedules.duplicate', $schedule))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame($beforeCount + 1, Schedule::count());
        $nextDate = $schedule->departure_date->copy()->addDay()->toDateString();
        $this->assertTrue(
            Schedule::where('transit_route_id', $schedule->transit_route_id)
                ->whereDate('departure_date', $nextDate)
                ->where('departure_time', $schedule->departure_time)
                ->exists()
        );

        // Duplicating the same slot a second time must be blocked by conflict validation
        $this->actingAs($admin)
            ->post(route('admin.schedules.duplicate', $schedule))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame($beforeCount + 1, Schedule::count());
    }

    public function test_admin_bookings_filtering_bulk_actions_and_csv_export_work(): void
    {
        $admin = User::where('email', 'admin@transloka.id')->firstOrFail();
        $pending = Booking::where('payment_status', 'pending')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.bookings.index', [
                'payment_method' => 'transfer',
                'payment_status' => 'pending',
                'checkin_status' => 'not_checked_in',
            ]))
            ->assertOk()
            ->assertSee($pending->booking_code);

        // Bulk mark_paid then bulk checkin
        $this->actingAs($admin)
            ->post(route('admin.bookings.bulk'), [
                'action' => 'mark_paid',
                'booking_ids' => [$pending->id],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $pending->refresh();
        $this->assertSame('paid', $pending->payment_status);
        $this->assertNotNull($pending->paid_at);

        $this->actingAs($admin)
            ->post(route('admin.bookings.bulk'), [
                'action' => 'checkin',
                'booking_ids' => [$pending->id],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $pending->refresh();
        $this->assertSame('checked_in', $pending->checkin_status);
        $this->assertNotNull($pending->checked_in_at);

        // Filtered CSV export
        $csv = $this->actingAs($admin)
            ->get(route('admin.bookings.export-csv', ['payment_status' => 'paid']));
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('Content-Type'));
    }

    public function test_admin_reports_users_and_analytics_filtering_work(): void
    {
        $admin = User::where('email', 'admin@transloka.id')->firstOrFail();

        // Reports filter & delete
        $report = ServiceReport::where('status', 'baru')->firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.reports.index', ['status' => 'baru', 'category' => $report->category]))
            ->assertOk()
            ->assertSee($report->ticket_number);

        $this->actingAs($admin)
            ->delete(route('admin.reports.destroy', $report))
            ->assertRedirect();
        $this->assertDatabaseMissing('service_reports', ['id' => $report->id]);

        // Users filter
        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => 'operator', 'q' => 'operator']))
            ->assertOk()
            ->assertSee('operator@transloka.id')
            ->assertDontSee('penumpang@transloka.id');

        // Analytics filter with payment method breakdown
        $this->actingAs($admin)
            ->get(route('admin.analytics.index', ['category' => 'Shuttle']))
            ->assertOk()
            ->assertSee('Rekap per Metode Pembayaran')
            ->assertSee('SH-01');
    }
}
