<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'court_id',
        'booking_date',
        'start_time',
        'end_time',
        'duration_hours',
        'price_per_hour',
        'subtotal',
        'discount_id',
        'discount_amount',
        'total_amount',
        'payment_type',
        'dp_amount',
        'remaining_amount',
        'status',
        'payment_deadline',
        'notes',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'duration_hours' => 'integer',
        'price_per_hour' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'dp_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'payment_deadline' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderBy('created_at', 'desc');
    }

    public function discountUsage(): HasOne
    {
        return $this->hasOne(DiscountUsage::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isDpPaid(): bool
    {
        return $this->status === 'dp_paid';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired' || ($this->status === 'pending' && Carbon::now()->gt($this->payment_deadline));
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => '<span class="badge bg-warning text-dark"><i class="bi bi-clock-history me-1"></i>Menunggu Pembayaran</span>',
            'dp_paid' => '<span class="badge bg-info text-white"><i class="bi bi-cash-stack me-1"></i>DP Terbayar</span>',
            'paid' => '<span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Lunas</span>',
            'completed' => '<span class="badge bg-primary"><i class="bi bi-flag-fill me-1"></i>Selesai</span>',
            'cancelled' => '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Dibatalkan</span>',
            'expired' => '<span class="badge bg-secondary"><i class="bi bi-hourglass-bottom me-1"></i>Kedaluwarsa</span>',
            default => '<span class="badge bg-secondary">-</span>',
        };
    }
}
