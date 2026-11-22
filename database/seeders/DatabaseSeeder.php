<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CourtType;
use App\Models\Court;
use App\Models\OperatingHour;
use App\Models\Discount;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\DiscountUsage;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Models\TournamentTeam;
use App\Models\TournamentTeamMember;
use App\Models\Notification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Pengguna
        $admin = User::create([
            'name' => 'Admin Pengelola Sportiva',
            'email' => 'admin@sportiva.com',
            'phone' => '081234567890',
            'role' => 'admin',
            'is_member_tetap' => false,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $cashier = User::create([
            'name' => 'Kasir Utama Sportiva',
            'email' => 'kasir@sportiva.com',
            'phone' => '081234567891',
            'role' => 'cashier',
            'is_member_tetap' => false,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $memberTetap = User::create([
            'name' => 'Reza Pratama (Member Tetap)',
            'email' => 'reza@gmail.com',
            'phone' => '081298765432',
            'role' => 'member',
            'is_member_tetap' => true,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $memberRegular = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'phone' => '085711223344',
            'role' => 'member',
            'is_member_tetap' => false,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $memberLain = User::create([
            'name' => 'Dimas Wicaksono',
            'email' => 'dimas@gmail.com',
            'phone' => '085699887766',
            'role' => 'member',
            'is_member_tetap' => false,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // 2. Kategori Lapangan
        $futsalType = CourtType::create([
            'name' => 'Futsal',
            'slug' => 'futsal',
            'description' => 'Lapangan futsal standar nasional dengan pilihan permukaan vinyl taraflex empuk atau rumput sintetis monofilament berstandar FIFA.',
            'icon' => 'bi-futbol',
            'is_active' => true,
        ]);

        $badmintonType = CourtType::create([
            'name' => 'Badminton',
            'slug' => 'badminton',
            'description' => 'Lapangan bulu tangkis berstandar BWF dengan karpet vinyl peredam benturan sendi dan pencahayaan LED glare-free 500 lux.',
            'icon' => 'bi-trophy',
            'is_active' => true,
        ]);

        // 3. Data Lapangan
        $courtFutsal1 = Court::create([
            'court_type_id' => $futsalType->id,
            'name' => 'Futsal Arena 1 - Vinyl Pro',
            'code' => 'FTS-01',
            'floor_type' => 'Vinyl Taraflex 8mm',
            'price_per_hour' => 150000,
            'weekend_price_per_hour' => 175000,
            'description' => 'Permukaan lantai vinyl berkualitas tinggi, pantulan bola presisi, ramah sendi, dilengkapi papan skor digital dan tribun penonton.',
            'image' => 'courts/futsal-vinyl.jpg',
            'is_active' => true,
        ]);

        $courtFutsal2 = Court::create([
            'court_type_id' => $futsalType->id,
            'name' => 'Futsal Arena 2 - Sintetis Supreme',
            'code' => 'FTS-02',
            'floor_type' => 'Rumput Sintetis Monofilament 50mm',
            'price_per_hour' => 135000,
            'weekend_price_per_hour' => 160000,
            'description' => 'Rumput sintetis halus dengan butiran karet elastis berkualitas, aman dari lecet saat tackle, sirkulasi udara sejuk.',
            'image' => 'courts/futsal-sintetis.jpg',
            'is_active' => true,
        ]);

        $courtBadminton1 = Court::create([
            'court_type_id' => $badmintonType->id,
            'name' => 'Badminton Court 1 - Karpet Merah',
            'code' => 'BDM-01',
            'floor_type' => 'Karpet Vinyl BWF Standard 4.5mm',
            'price_per_hour' => 65000,
            'weekend_price_per_hour' => 75000,
            'description' => 'Karpet resmi anti-slip dengan garis tepi kontras, pencahayaan vertikal bebas silau dan tiang net kokoh standar turnamen.',
            'image' => 'courts/badminton-red.jpg',
            'is_active' => true,
        ]);

        $courtBadminton2 = Court::create([
            'court_type_id' => $badmintonType->id,
            'name' => 'Badminton Court 2 - Karpet Hijau',
            'code' => 'BDM-02',
            'floor_type' => 'Karpet Vinyl BWF Standard 4.5mm',
            'price_per_hour' => 65000,
            'weekend_price_per_hour' => 75000,
            'description' => 'Lantai karpet hijau nyaman untuk rally panjang, dekat dengan fasilitas water station dan ruang ganti.',
            'image' => 'courts/badminton-green.jpg',
            'is_active' => true,
        ]);

        $courtBadminton3 = Court::create([
            'court_type_id' => $badmintonType->id,
            'name' => 'Badminton Court 3 - VIP Center Court',
            'code' => 'BDM-03',
            'floor_type' => 'Parquet Kayu + Karpet Cushion BWF',
            'price_per_hour' => 85000,
            'weekend_price_per_hour' => 100000,
            'description' => 'Court eksklusif dengan area istirahat sofa santai, pendingin ruangan sentral di sisi tribun, dan audio ambient.',
            'image' => 'courts/badminton-vip.jpg',
            'is_active' => true,
        ]);

        // 4. Jam Operasional (Senin - Minggu: 07:00 - 23:00)
        $courts = [$courtFutsal1, $courtFutsal2, $courtBadminton1, $courtBadminton2, $courtBadminton3];
        foreach ($courts as $court) {
            for ($day = 0; $day <= 6; $day++) {
                OperatingHour::create([
                    'court_id' => $court->id,
                    'day_of_week' => $day,
                    'open_time' => '07:00:00',
                    'close_time' => '23:00:00',
                    'is_closed' => false,
                ]);
            }
        }

        // 5. Diskon & Promo
        $discMember = Discount::create([
            'name' => 'Diskon Member Tetap 15%',
            'code' => 'MEMBER15',
            'type' => 'percentage',
            'value' => 15.00,
            'min_order_amount' => 50000,
            'applies_to' => 'member_tetap',
            'is_active' => true,
            'description' => 'Apresiasi khusus bagi pelanggan setia SPORTIVA yang telah terdaftar sebagai Member Tetap.',
        ]);

        $discOffPeak = Discount::create([
            'name' => 'Diskon Jam Sepi (Off-Peak 20%)',
            'code' => 'OFFPEAK20',
            'type' => 'percentage',
            'value' => 20.00,
            'min_order_amount' => 50000,
            'applies_to' => 'off_peak',
            'off_peak_start' => '07:00:00',
            'off_peak_end' => '15:00:00',
            'is_active' => true,
            'description' => 'Hemat lebih banyak untuk main di jam santai Senin-Jumat pukul 07:00 hingga 15:00 WIB.',
        ]);

        $discPromo = Discount::create([
            'name' => 'Promo Spesial Pembukaan Miniso',
            'code' => 'MINISOSPORT',
            'type' => 'fixed',
            'value' => 25000.00,
            'min_order_amount' => 100000,
            'applies_to' => 'promo_code',
            'start_date' => Carbon::now()->subDays(10)->toDateString(),
            'end_date' => Carbon::now()->addDays(60)->toDateString(),
            'max_uses' => 200,
            'current_uses' => 12,
            'is_active' => true,
            'description' => 'Potongan langsung Rp 25.000 untuk transaksi minimal Rp 100.000.',
        ]);

        $discWeekend = Discount::create([
            'name' => 'Weekend Seru 10%',
            'code' => 'WEEKEND10',
            'type' => 'percentage',
            'value' => 10.00,
            'min_order_amount' => 120000,
            'applies_to' => 'promo_code',
            'start_date' => Carbon::now()->subDays(5)->toDateString(),
            'end_date' => Carbon::now()->addDays(45)->toDateString(),
            'max_uses' => 100,
            'current_uses' => 8,
            'is_active' => true,
            'description' => 'Voucher 10% untuk pemesanan di hari Sabtu & Minggu.',
        ]);

        // 6. Turnamen
        $tournament1 = Tournament::create([
            'title' => 'SPORTIVA Futsal Super Cup 2026',
            'slug' => 'sportiva-futsal-super-cup-2026',
            'court_type_id' => $futsalType->id,
            'description' => 'Kejuaraan futsal bergengsi se-Kota dengan sistem gugur dan babak penyisihan grup. Terbuka untuk umum dan komunitas pecinta olahraga.',
            'rules' => "1. Tim terdiri dari 5 pemain inti dan maksimal 5 pemain cadangan.\n2. Waktu tanding 2 x 20 menit kotor.\n3. Wajib memakai sepatu futsal dan pelindung tulang kering (shin guard).\n4. Keputusan wasit bersifat mutlak.",
            'start_date' => Carbon::now()->addDays(14)->toDateString(),
            'end_date' => Carbon::now()->addDays(16)->toDateString(),
            'location' => 'SPORTIVA Arena (Lapangan Miniso Lt. 2)',
            'registration_fee' => 350000,
            'max_participants' => 16,
            'current_participants' => 6,
            'registration_deadline' => Carbon::now()->addDays(10)->toDateString(),
            'category' => 'futsal',
            'prize_pool' => 'Rp 8.000.000 + Trophy & Sertifikat',
            'status' => 'open',
            'banner_image' => 'tournaments/banner-futsal.jpg',
        ]);

        $tournament2 = Tournament::create([
            'title' => 'MINISO Badminton Championship (Ganda Putra)',
            'slug' => 'miniso-badminton-championship-2026',
            'court_type_id' => $badmintonType->id,
            'description' => 'Turnamen bulu tangkis ganda putra kategori open. Uji kekompakan dan raih gelar juara di arena berstandar BWF.',
            'rules' => "1. Pasangan ganda putra bebas usia (usia minimal 17 tahun).\n2. Sistem rally point 3 x 21 poin.\n3. Shuttlecock standar turnamen disediakan panitia.\n4. Peserta wajib hadir 15 menit sebelum jadwal laga.",
            'start_date' => Carbon::now()->addDays(21)->toDateString(),
            'end_date' => Carbon::now()->addDays(22)->toDateString(),
            'location' => 'SPORTIVA Arena - Hall Badminton',
            'registration_fee' => 150000,
            'max_participants' => 32,
            'current_participants' => 12,
            'registration_deadline' => Carbon::now()->addDays(18)->toDateString(),
            'category' => 'badminton_ganda',
            'prize_pool' => 'Rp 4.500.000 + Medali & Goodie Bag Miniso',
            'status' => 'open',
            'banner_image' => 'tournaments/banner-badminton.jpg',
        ]);

        // Pendaftaran Turnamen Contoh
        $reg1 = TournamentRegistration::create([
            'registration_code' => 'REG-FTS-001',
            'tournament_id' => $tournament1->id,
            'user_id' => $memberTetap->id,
            'team_name' => 'Garuda Sport FC',
            'manager_name' => 'Reza Pratama',
            'manager_phone' => '081298765432',
            'manager_email' => 'reza@gmail.com',
            'total_fee' => 350000,
            'payment_status' => 'paid',
            'status' => 'approved',
            'notes' => 'Jersey Biru Navy',
        ]);

        $team1 = TournamentTeam::create([
            'tournament_registration_id' => $reg1->id,
            'team_name' => 'Garuda Sport FC',
        ]);

        $players1 = [
            ['Reza Pratama', 10, 'Flank / Kapten'],
            ['Andi Saputra', 1, 'Kiper'],
            ['Bima Sakti', 7, 'Anchor'],
            ['Dedi Kusnandar', 9, 'Pivot'],
            ['Eko Febrianto', 11, 'Flank'],
        ];
        foreach ($players1 as $p) {
            TournamentTeamMember::create([
                'tournament_team_id' => $team1->id,
                'player_name' => $p[0],
                'jersey_number' => $p[1],
                'position_or_role' => $p[2],
            ]);
        }

        $reg2 = TournamentRegistration::create([
            'registration_code' => 'REG-BDM-001',
            'tournament_id' => $tournament2->id,
            'user_id' => $memberRegular->id,
            'team_name' => 'Duo Smashers',
            'manager_name' => 'Budi Santoso',
            'manager_phone' => '085711223344',
            'manager_email' => 'budi@gmail.com',
            'total_fee' => 150000,
            'payment_status' => 'pending',
            'status' => 'registered',
            'notes' => 'Menunggu verifikasi transfer',
        ]);

        $team2 = TournamentTeam::create([
            'tournament_registration_id' => $reg2->id,
            'team_name' => 'Duo Smashers',
        ]);
        TournamentTeamMember::create([
            'tournament_team_id' => $team2->id,
            'player_name' => 'Budi Santoso',
            'jersey_number' => 1,
            'position_or_role' => 'Front / Netting',
        ]);
        TournamentTeamMember::create([
            'tournament_team_id' => $team2->id,
            'player_name' => 'Rian Hidayat',
            'jersey_number' => 2,
            'position_or_role' => 'Back / Smasher',
        ]);

        // 7. Data Reservasi Beragam Status
        $today = Carbon::today()->toDateString();
        $tomorrow = Carbon::tomorrow()->toDateString();
        $yesterday = Carbon::yesterday()->toDateString();

        // Booking 1: Hari ini Futsal 1 jam 16:00 - 18:00 (Paid / Lunas)
        $b1 = Booking::create([
            'booking_code' => 'SPT-' . date('Ymd') . '-0001',
            'user_id' => $memberTetap->id,
            'court_id' => $courtFutsal1->id,
            'booking_date' => $today,
            'start_time' => '16:00:00',
            'end_time' => '18:00:00',
            'duration_hours' => 2,
            'price_per_hour' => 150000,
            'subtotal' => 300000,
            'discount_id' => $discMember->id,
            'discount_amount' => 45000,
            'total_amount' => 255000,
            'payment_type' => 'full',
            'dp_amount' => 0,
            'remaining_amount' => 0,
            'status' => 'paid',
            'payment_deadline' => Carbon::now()->addHour(),
            'notes' => 'Main tim kantor PT Jaya',
        ]);
        Payment::create([
            'payment_code' => 'PAY-202611-0001',
            'booking_id' => $b1->id,
            'user_id' => $memberTetap->id,
            'amount' => 255000,
            'payment_phase' => 'full',
            'payment_method' => 'qris',
            'status' => 'approved',
            'verified_by' => $cashier->id,
            'verified_at' => Carbon::now()->subMinutes(30),
            'notes' => 'Pembayaran lunas via QRIS terverifikasi otomatis.',
        ]);

        // Booking 2: Hari ini Badminton Court 1 jam 19:00 - 21:00 (DP Paid)
        $b2 = Booking::create([
            'booking_code' => 'SPT-' . date('Ymd') . '-0002',
            'user_id' => $memberRegular->id,
            'court_id' => $courtBadminton1->id,
            'booking_date' => $today,
            'start_time' => '19:00:00',
            'end_time' => '21:00:00',
            'duration_hours' => 2,
            'price_per_hour' => 65000,
            'subtotal' => 130000,
            'discount_id' => null,
            'discount_amount' => 0,
            'total_amount' => 130000,
            'payment_type' => 'dp',
            'dp_amount' => 65000,
            'remaining_amount' => 65000,
            'status' => 'dp_paid',
            'payment_deadline' => Carbon::now()->addMinutes(45),
            'notes' => 'DP 50%, sisa dibayar di kasir nanti malam',
        ]);
        Payment::create([
            'payment_code' => 'PAY-202611-0002',
            'booking_id' => $b2->id,
            'user_id' => $memberRegular->id,
            'amount' => 65000,
            'payment_phase' => 'dp',
            'payment_method' => 'transfer_bca',
            'status' => 'approved',
            'verified_by' => $cashier->id,
            'verified_at' => Carbon::now()->subMinutes(15),
            'notes' => 'Bukti transfer BCA valid.',
        ]);

        // Booking 3: Hari ini Badminton Court 2 jam 20:00 - 22:00 (Pending verifikasi)
        $b3 = Booking::create([
            'booking_code' => 'SPT-' . date('Ymd') . '-0003',
            'user_id' => $memberLain->id,
            'court_id' => $courtBadminton2->id,
            'booking_date' => $today,
            'start_time' => '20:00:00',
            'end_time' => '22:00:00',
            'duration_hours' => 2,
            'price_per_hour' => 65000,
            'subtotal' => 130000,
            'discount_id' => null,
            'discount_amount' => 0,
            'total_amount' => 130000,
            'payment_type' => 'full',
            'dp_amount' => 0,
            'remaining_amount' => 0,
            'status' => 'pending',
            'payment_deadline' => Carbon::now()->addMinutes(40),
            'notes' => 'Upload bukti bayar sedang diverifikasi kasir',
        ]);
        Payment::create([
            'payment_code' => 'PAY-202611-0003',
            'booking_id' => $b3->id,
            'user_id' => $memberLain->id,
            'amount' => 130000,
            'payment_phase' => 'full',
            'payment_method' => 'transfer_mandiri',
            'status' => 'pending',
            'notes' => 'Menunggu verifikasi bukti transfer oleh kasir.',
        ]);

        // Booking 4: Kemarin Futsal 2 (Completed)
        $b4 = Booking::create([
            'booking_code' => 'SPT-' . Carbon::yesterday()->format('Ymd') . '-0001',
            'user_id' => $memberTetap->id,
            'court_id' => $courtFutsal2->id,
            'booking_date' => $yesterday,
            'start_time' => '18:00:00',
            'end_time' => '20:00:00',
            'duration_hours' => 2,
            'price_per_hour' => 135000,
            'subtotal' => 270000,
            'discount_id' => $discMember->id,
            'discount_amount' => 40500,
            'total_amount' => 229500,
            'payment_type' => 'full',
            'dp_amount' => 0,
            'remaining_amount' => 0,
            'status' => 'completed',
            'payment_deadline' => Carbon::yesterday()->addHours(2),
            'notes' => 'Latihan rutin mingguan',
        ]);
        Payment::create([
            'payment_code' => 'PAY-202611-0004',
            'booking_id' => $b4->id,
            'user_id' => $memberTetap->id,
            'amount' => 229500,
            'payment_phase' => 'full',
            'payment_method' => 'cash',
            'status' => 'approved',
            'verified_by' => $cashier->id,
            'verified_at' => Carbon::yesterday()->addHour(),
        ]);

        // Booking 5: Besok Futsal 1 jam 19:00 - 21:00 (Paid)
        $b5 = Booking::create([
            'booking_code' => 'SPT-' . Carbon::tomorrow()->format('Ymd') . '-0001',
            'user_id' => $memberRegular->id,
            'court_id' => $courtFutsal1->id,
            'booking_date' => $tomorrow,
            'start_time' => '19:00:00',
            'end_time' => '21:00:00',
            'duration_hours' => 2,
            'price_per_hour' => 150000,
            'subtotal' => 300000,
            'discount_id' => null,
            'discount_amount' => 0,
            'total_amount' => 300000,
            'payment_type' => 'full',
            'dp_amount' => 0,
            'remaining_amount' => 0,
            'status' => 'paid',
            'payment_deadline' => Carbon::now()->addHour(),
        ]);
        Payment::create([
            'payment_code' => 'PAY-202611-0005',
            'booking_id' => $b5->id,
            'user_id' => $memberRegular->id,
            'amount' => 300000,
            'payment_phase' => 'full',
            'payment_method' => 'qris',
            'status' => 'approved',
            'verified_by' => $admin->id,
            'verified_at' => Carbon::now()->subHours(2),
        ]);

        // Notifikasi Selamat Datang
        Notification::create([
            'user_id' => $memberTetap->id,
            'title' => 'Selamat Datang di SPORTIVA!',
            'message' => 'Status Anda adalah Member Tetap. Nikmati diskon otomatis 15% setiap kali Anda memesan lapangan.',
            'type' => 'success',
            'is_read' => false,
            'link' => '/member/bookings',
        ]);

        Notification::create([
            'user_id' => $memberRegular->id,
            'title' => 'Reservasi Berhasil!',
            'message' => 'Reservasi lapangan badminton Anda ' . $b2->booking_code . ' berhasil tercatat dengan status DP.',
            'type' => 'info',
            'is_read' => true,
            'link' => '/member/bookings',
        ]);
    }
}
