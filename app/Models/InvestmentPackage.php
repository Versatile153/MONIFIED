<?php
// app/Models/InvestmentPackage.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'daily_return',
        'duration_days',
        'total_return',
        'min_deposit',
        'min_withdrawal',
        'withdrawal_charge',
        'welcome_bonus',
        'is_active',
        'sort_order',
        'max_purchases',  // ADD THIS
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'daily_return' => 'decimal:2',
        'total_return' => 'decimal:2',
        'min_deposit' => 'decimal:2',
        'min_withdrawal' => 'decimal:2',
        'withdrawal_charge' => 'decimal:2',
        'welcome_bonus' => 'decimal:2',
        'is_active' => 'boolean',
        'max_purchases' => 'integer',  // ADD THIS
    ];

    // Relationships
    public function investments()
    {
        return $this->hasMany(UserInvestment::class, 'package_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    // Accessors
    public function getFormattedPriceAttribute()
    {
        return '₦' . number_format($this->price, 2);
    }

    public function getFormattedDailyReturnAttribute()
    {
        return '₦' . number_format($this->daily_return, 2);
    }

    public function getFormattedTotalReturnAttribute()
    {
        return '₦' . number_format($this->total_return, 2);
    }

    public function getReturnPercentageAttribute()
    {
        if ($this->price > 0) {
            return round(($this->total_return / $this->price) * 100, 2);
        }
        return 0;
    }

    // Check if package can be purchased
    public function isPurchasable()
    {
        return $this->is_active;
    }

    // Get active investments count
    public function getActiveInvestmentsCountAttribute()
    {
        return $this->investments()->where('status', 'active')->count();
    }

    // Get total invested amount
    public function getTotalInvestedAttribute()
    {
        return $this->investments()->sum('amount_invested');
    }

    // Get total earned amount
    public function getTotalEarnedAttribute()
    {
        return $this->investments()->sum('total_earned');
    }
}