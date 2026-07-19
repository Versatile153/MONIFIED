<?php
// app/Models/ReferralEarning.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ReferralEarning extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'referred_user_id',
        'investment_id',
        'level',
        'percentage',
        'amount',
        'status',
        'credited_at',
    ];

    protected $casts = [
        'percentage' => 'decimal:2',
        'amount' => 'decimal:2',
        'credited_at' => 'datetime',
    ];

    // Levels - Updated with Level 3
    const LEVEL_1 = 'level1'; // 20%
    const LEVEL_2 = 'level2'; // 2%
    const LEVEL_3 = 'level3'; // 1% (NEW)

    // Statuses
    const STATUS_PENDING = 'pending';
    const STATUS_CREDITED = 'credited';
    const STATUS_FAILED = 'failed';

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function referredUser()
    {
        return $this->belongsTo(User::class, 'referred_user_id');
    }

    public function investment()
    {
        return $this->belongsTo(UserInvestment::class, 'investment_id');
    }

    // Scopes
    public function scopeLevel1($query)
    {
        return $query->where('level', self::LEVEL_1);
    }

    public function scopeLevel2($query)
    {
        return $query->where('level', self::LEVEL_2);
    }

    public function scopeLevel3($query)
    {
        return $query->where('level', self::LEVEL_3);
    }

    public function scopeCredited($query)
    {
        return $query->where('status', self::STATUS_CREDITED);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    // Accessors
    public function getLevelLabelAttribute()
    {
        $labels = [
            'level1' => 'Level 1 (20%)',
            'level2' => 'Level 2 (2%)',
            'level3' => 'Level 3 (1%)',
        ];
        return $labels[$this->level] ?? ucfirst(str_replace('level', 'Level ', $this->level));
    }

    public function getFormattedAmountAttribute()
    {
        return '₦' . number_format($this->amount, 2);
    }

    public function getStatusLabelAttribute()
    {
        return ucfirst($this->status);
    }

    // Process referral earning
    public function processEarning()
    {
        if ($this->status !== self::STATUS_PENDING) {
            return false;
        }

        // Credit the referrer
        $referrer = $this->user;
        $referrer->wallet_balance += $this->amount;
        $referrer->referral_earnings += $this->amount;
        $referrer->total_earnings += $this->amount;
        $referrer->save();

        // Update status
        $this->status = self::STATUS_CREDITED;
        $this->credited_at = now();
        $this->save();

        // Create transaction
        Transaction::create([
            'user_id' => $this->user_id,
            'transaction_id' => 'REF-' . strtoupper(Str::random(10)),
            'type' => 'referral_bonus',
            'status' => 'completed',
            'amount' => $this->amount,
            'charge' => 0,
            'net_amount' => $this->amount,
            'description' => $this->level_label . ' referral bonus from ' . $this->referredUser->name,
            'completed_at' => now(),
            'metadata' => json_encode([
                'referred_user_id' => $this->referred_user_id,
                'level' => $this->level,
                'investment_id' => $this->investment_id,
            ]),
        ]);

        // Create notification
        Notification::create([
            'user_id' => $this->user_id,
            'title' => 'Referral Bonus Received! 🎉',
            'message' => 'You received ₦' . number_format($this->amount, 2) . ' as ' . $this->level_label . ' referral bonus from ' . $this->referredUser->name,
            'type' => 'referral_bonus',
            'data' => json_encode([
                'amount' => $this->amount,
                'referred_user' => $this->referredUser->name,
                'level' => $this->level,
            ]),
        ]);

        return true;
    }
}