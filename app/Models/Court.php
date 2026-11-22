<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Court extends Model
{
    use HasFactory;

    protected $fillable = [
        'court_type_id',
        'name',
        'code',
        'floor_type',
        'price_per_hour',
        'weekend_price_per_hour',
        'description',
        'image',
        'is_active',
    ];

    protected $casts = [
        'price_per_hour' => 'decimal:2',
        'weekend_price_per_hour' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function courtType(): BelongsTo
    {
        return $this->belongsTo(CourtType::class);
    }

    public function operatingHours(): HasMany
    {
        return $this->hasMany(OperatingHour::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getEffectivePriceForDate($dateString): float
    {
        $date = Carbon::parse($dateString);
        if ($date->isWeekend() && !empty($this->weekend_price_per_hour) && $this->weekend_price_per_hour > 0) {
            return (float) $this->weekend_price_per_hour;
        }
        return (float) $this->price_per_hour;
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path('storage/' . $this->image))) {
            return asset('storage/' . $this->image);
        }
        if ($this->image && file_exists(public_path('images/' . $this->image))) {
            return asset('images/' . $this->image);
        }
        
        $map = [
            'FTS-01' => 'images/courts/futsal-vinyl.jpg',
            'FTS-02' => 'images/courts/futsal-sintetis.jpg',
            'BDM-01' => 'images/courts/badminton-red.jpg',
            'BDM-02' => 'images/courts/badminton-green.jpg',
            'BDM-03' => 'images/courts/badminton-vip.jpg',
        ];

        if (isset($map[$this->code])) {
            return asset($map[$this->code]);
        }

        return asset('images/hero/hero-arena.jpg');
    }
}
