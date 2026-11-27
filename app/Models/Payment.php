<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_code',
        'booking_id',
        'user_id',
        'amount',
        'payment_phase',
        'payment_method',
        'proof_image',
        'status',
        'verified_by',
        'verified_at',
        'rejection_reason',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => '<span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Menunggu Verifikasi</span>',
            'approved' => '<span class="badge bg-success"><i class="bi bi-check-lg me-1"></i>Disetujui</span>',
            'rejected' => '<span class="badge bg-danger"><i class="bi bi-x-lg me-1"></i>Ditolak</span>',
            default => '<span class="badge bg-secondary">-</span>',
        };
    }

    public function getMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'transfer_bca' => 'Transfer Bank BCA',
            'transfer_mandiri' => 'Transfer Bank Mandiri',
            'qris' => 'QRIS (Semua Bank / E-Wallet)',
            'cash' => 'Tunai / Kasir',
            default => ucfirst($this->payment_method),
        };
    }

    public function getProofUrlAttribute(): ?string
    {
        if (!$this->proof_image) {
            return null;
        }

        if (file_exists(public_path('storage/' . $this->proof_image))) {
            return asset('storage/' . $this->proof_image);
        }

        if (file_exists(storage_path('app/public/' . $this->proof_image))) {
            return asset('storage/' . $this->proof_image);
        }

        if (file_exists(public_path('images/' . $this->proof_image))) {
            return asset('images/' . $this->proof_image);
        }

        return asset('storage/' . $this->proof_image);
    }
}
