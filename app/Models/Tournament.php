<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Tournament extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'court_type_id',
        'description',
        'rules',
        'start_date',
        'end_date',
        'location',
        'registration_fee',
        'max_participants',
        'current_participants',
        'registration_deadline',
        'category',
        'prize_pool',
        'status',
        'banner_image',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'registration_deadline' => 'date',
        'registration_fee' => 'decimal:2',
        'max_participants' => 'integer',
        'current_participants' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($tournament) {
            if (empty($tournament->slug)) {
                $tournament->slug = Str::slug($tournament->title) . '-' . Str::random(5);
            }
        });
    }

    public function courtType(): BelongsTo
    {
        return $this->belongsTo(CourtType::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(TournamentRegistration::class);
    }

    public function approvedRegistrations(): HasMany
    {
        return $this->hasMany(TournamentRegistration::class)->where('status', 'approved');
    }

    public function isRegistrationOpen(): bool
    {
        return $this->status === 'open' && now()->startOfDay()->lte($this->registration_deadline) && $this->current_participants < $this->max_participants;
    }

    public function getBannerUrlAttribute(): string
    {
        // 1. Ambil langsung dari folder public/images/tournaments/
        if ($this->banner_image && file_exists(public_path('images/' . $this->banner_image))) {
            return asset('images/' . $this->banner_image);
        }

        if ($this->banner_image && file_exists(public_path('images/tournaments/' . basename($this->banner_image)))) {
            return asset('images/tournaments/' . basename($this->banner_image));
        }

        if (str_contains($this->slug ?? '', 'futsal') || $this->category === 'futsal') {
            if (file_exists(public_path('images/tournaments/banner-futsal.jpg'))) {
                return asset('images/tournaments/banner-futsal.jpg');
            }
        } else {
            if (file_exists(public_path('images/tournaments/banner-badminton.jpg'))) {
                return asset('images/tournaments/banner-badminton.jpg');
            }
        }

        if ($this->banner_image && file_exists(public_path('storage/' . $this->banner_image))) {
            return asset('storage/' . $this->banner_image);
        }

        if (str_contains($this->slug ?? '', 'futsal') || $this->category === 'futsal') {
            return asset('images/tournaments/banner-futsal.jpg');
        }
        return asset('images/tournaments/banner-badminton.jpg');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'open' => '<span class="badge bg-success"><i class="bi bi-door-open me-1"></i>Pendaftaran Buka</span>',
            'ongoing' => '<span class="badge bg-warning text-dark"><i class="bi bi-play-circle me-1"></i>Sedang Berlangsung</span>',
            'completed' => '<span class="badge bg-primary"><i class="bi bi-trophy-fill me-1"></i>Selesai</span>',
            'cancelled' => '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Dibatalkan</span>',
            default => '<span class="badge bg-secondary">-</span>',
        };
    }
}
