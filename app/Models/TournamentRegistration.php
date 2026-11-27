<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TournamentRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_code',
        'tournament_id',
        'user_id',
        'team_name',
        'manager_name',
        'manager_phone',
        'manager_email',
        'total_fee',
        'payment_status',
        'proof_image',
        'status',
        'notes',
    ];

    protected $casts = [
        'total_fee' => 'decimal:2',
    ];

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function team(): HasOne
    {
        return $this->hasOne(TournamentTeam::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'registered' => '<span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi</span>',
            'approved' => '<span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Diterima</span>',
            'rejected' => '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Ditolak</span>',
            default => '<span class="badge bg-secondary">-</span>',
        };
    }

    public function getPaymentStatusBadgeAttribute(): string
    {
        return match ($this->payment_status) {
            'pending' => '<span class="badge bg-warning text-dark">Pending</span>',
            'paid' => '<span class="badge bg-success">Lunas</span>',
            'rejected' => '<span class="badge bg-danger">Ditolak</span>',
            default => '<span class="badge bg-secondary">-</span>',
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
