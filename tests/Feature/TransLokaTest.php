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
}
