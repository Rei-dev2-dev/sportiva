<?php

namespace Tests\Feature;

use App\Models\Court;
use App\Models\CourtType;
use App\Models\Discount;
use App\Models\Tournament;
use App\Models\User;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SportivaReservationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_homepage_is_accessible(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('SPORTIVA');
        $response->assertSee('LAPANGAN MINISO');
    }

    public function test_court_catalog_is_accessible(): void
    {
        $response = $this->get('/courts');
        $response->assertStatus(200);
        $response->assertSee('Katalog Lapangan Olahraga');
    }

    public function test_tournament_catalog_is_accessible(): void
    {
        $response = $this->get('/tournaments');
        $response->assertStatus(200);
        $response->assertSee('Turnamen Olahraga Arena Miniso');
    }

    public function test_login_and_role_redirection(): void
    {
        $admin = User::where('email', 'admin@sportiva.com')->first();
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Statistik & Ringkasan Pengelola');

        $cashier = User::where('email', 'kasir@sportiva.com')->first();
        $response = $this->actingAs($cashier)->get('/cashier/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Operasional Kasir');

        $member = User::where('email', 'reza@gmail.com')->first();
        $response = $this->actingAs($member)->get('/member/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Member Tetap VIP');
    }

    public function test_double_booking_prevention_logic(): void
    {
        $service = app(BookingService::class);
        $member = User::where('email', 'budi@gmail.com')->first();
        $court = Court::first();
        $date = Carbon::tomorrow()->toDateString();

        // Booking 1: Jam 10:00 - 12:00
        $b1 = $service->createBooking($member, [
            'court_id' => $court->id,
            'booking_date' => $date,
            'start_time' => '10:00:00',
            'duration_hours' => 2,
            'payment_type' => 'full',
            'payment_method' => 'qris',
        ]);

        $this->assertNotNull($b1);
        $this->assertEquals('pending', $b1->status);

        // Booking 2: Coba booking slot bertabrakan (Jam 11:00 - 13:00)
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Mohon maaf, slot lapangan pada tanggal dan jam tersebut sudah dipesan atau sedang dalam proses pembayaran oleh penyewa lain.');

        $service->createBooking($member, [
            'court_id' => $court->id,
            'booking_date' => $date,
            'start_time' => '11:00:00',
            'duration_hours' => 2,
            'payment_type' => 'full',
            'payment_method' => 'cash',
        ]);
    }
}
