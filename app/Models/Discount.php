<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'type',
        'value',
        'min_order_amount',
        'applies_to',
        'off_peak_start',
        'off_peak_end',
        'start_date',
        'end_date',
        'max_uses',
        'current_uses',
        'is_active',
        'description',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'max_uses' => 'integer',
        'current_uses' => 'integer',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function usages(): HasMany
    {
        return $this->hasMany(DiscountUsage::class);
    }

    public function isValidNow(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $today = Carbon::today();
        if ($this->start_date && $today->lt($this->start_date)) {
            return false;
        }
        if ($this->end_date && $today->gt($this->end_date)) {
            return false;
        }

        if ($this->max_uses && $this->current_uses >= $this->max_uses) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal < (float) $this->min_order_amount) {
            return 0.0;
        }

        if ($this->type === 'percentage') {
            return round(($subtotal * (float) $this->value) / 100, 2);
        }

        return min((float) $this->value, $subtotal);
    }
}
