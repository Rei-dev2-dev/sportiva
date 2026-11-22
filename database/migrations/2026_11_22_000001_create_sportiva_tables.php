<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Kategori / Tipe Lapangan
        Schema::create('court_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->default('bi-trophy');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Data Lapangan
        Schema::create('courts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('court_type_id')->constrained('court_types')->cascadeOnDelete();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('floor_type')->default('Vinyl');
            $table->decimal('price_per_hour', 12, 2);
            $table->decimal('weekend_price_per_hour', 12, 2)->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Jam Operasional Lapangan
        Schema::create('operating_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('court_id')->nullable()->constrained('courts')->cascadeOnDelete();
            $table->tinyInteger('day_of_week')->comment('0=Minggu, 1=Senin, ..., 6=Sabtu');
            $table->time('open_time')->default('07:00:00');
            $table->time('close_time')->default('23:00:00');
            $table->boolean('is_closed')->default(false);
            $table->timestamps();
        });

        // 4. Diskon & Promo
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable()->unique();
            $table->enum('type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('value', 12, 2);
            $table->decimal('min_order_amount', 12, 2)->default(0);
            $table->enum('applies_to', ['all', 'member_tetap', 'off_peak', 'promo_code'])->default('all');
            $table->time('off_peak_start')->nullable();
            $table->time('off_peak_end')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('max_uses')->nullable();
            $table->integer('current_uses')->default(0);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 5. Reservasi / Bookings
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('court_id')->constrained('courts')->restrictOnDelete();
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('duration_hours');
            $table->decimal('price_per_hour', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->foreignId('discount_id')->nullable()->constrained('discounts')->nullOnDelete();
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->enum('payment_type', ['full', 'dp'])->default('full');
            $table->decimal('dp_amount', 12, 2)->default(0);
            $table->decimal('remaining_amount', 12, 2)->default(0);
            $table->enum('status', ['pending', 'dp_paid', 'paid', 'completed', 'cancelled', 'expired'])->default('pending')->index();
            $table->dateTime('payment_deadline');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['court_id', 'booking_date', 'status']);
        });

        // 6. Pembayaran / Payments
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_code')->unique();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->enum('payment_phase', ['dp', 'pelunasan', 'full'])->default('full');
            $table->enum('payment_method', ['transfer_bca', 'transfer_mandiri', 'qris', 'cash'])->default('qris');
            $table->string('proof_image')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 7. Riwayat Pemakaian Diskon
        Schema::create('discount_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('discount_id')->constrained('discounts')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->decimal('discount_amount', 12, 2);
            $table->timestamp('used_at')->useCurrent();
            $table->timestamps();
        });

        // 8. Turnamen
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('court_type_id')->constrained('court_types')->restrictOnDelete();
            $table->text('description');
            $table->text('rules')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('location')->default('SPORTIVA Arena (Lapangan Miniso)');
            $table->decimal('registration_fee', 12, 2);
            $table->integer('max_participants');
            $table->integer('current_participants')->default(0);
            $table->date('registration_deadline');
            $table->enum('category', ['futsal', 'badminton_ganda', 'badminton_tunggal'])->default('futsal');
            $table->string('prize_pool')->nullable();
            $table->enum('status', ['open', 'ongoing', 'completed', 'cancelled'])->default('open')->index();
            $table->string('banner_image')->nullable();
            $table->timestamps();
        });

        // 9. Pendaftaran Turnamen
        Schema::create('tournament_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_code')->unique();
            $table->foreignId('tournament_id')->constrained('tournaments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('team_name');
            $table->string('manager_name');
            $table->string('manager_phone');
            $table->string('manager_email');
            $table->decimal('total_fee', 12, 2);
            $table->enum('payment_status', ['pending', 'paid', 'rejected'])->default('pending')->index();
            $table->string('proof_image')->nullable();
            $table->enum('status', ['registered', 'approved', 'rejected'])->default('registered')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 10. Tim Turnamen
        Schema::create('tournament_teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_registration_id')->constrained('tournament_registrations')->cascadeOnDelete();
            $table->string('team_name');
            $table->string('logo')->nullable();
            $table->timestamps();
        });

        // 11. Anggota Tim Turnamen
        Schema::create('tournament_team_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_team_id')->constrained('tournament_teams')->cascadeOnDelete();
            $table->string('player_name');
            $table->integer('jersey_number')->nullable();
            $table->string('position_or_role')->nullable();
            $table->string('id_card_number')->nullable();
            $table->timestamps();
        });

        // 12. Notifikasi Pengguna
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('message');
            $table->string('type')->default('info');
            $table->boolean('is_read')->default(false);
            $table->string('link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('tournament_team_members');
        Schema::dropIfExists('tournament_teams');
        Schema::dropIfExists('tournament_registrations');
        Schema::dropIfExists('tournaments');
        Schema::dropIfExists('discount_usages');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('discounts');
        Schema::dropIfExists('operating_hours');
        Schema::dropIfExists('courts');
        Schema::dropIfExists('court_types');
    }
};
