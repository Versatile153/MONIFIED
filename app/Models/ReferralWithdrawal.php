<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReferralWithdrawal extends Model
{
    protected $table = 'referral_withdrawals'; // Good practice

    protected $fillable = [
        'referrer_id',
        'referred_user_id',
        'deposit_id',
        'deposit_amount',
        'commission_amount',
        'withdrawn',              // Important for deduction
        'withdrawn_amount',       // How much was actually deducted
        'withdrawal_request_id',  // Link to the withdrawal request
        'processed_at',
    ];

    protected $casts = [
        'processed_at'       => 'datetime',
        'withdrawn'          => 'boolean',
        'commission_amount'  => 'decimal:2',
        'deposit_amount'     => 'decimal:2',
        'withdrawn_amount'   => 'decimal:2',
    ];

    /**
     * Default values
     */
    protected $attributes = [
        'withdrawn' => false,
    ];

    // Relationships
    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    public function referredUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_user_id');
    }

    public function deposit(): BelongsTo
    {
        return $this->belongsTo(Investment::class, 'deposit_id'); // or whatever your deposit model is
    }

    public function withdrawalRequest(): BelongsTo
    {
        return $this->belongsTo(ReferralWithdrawalRequest::class, 'withdrawal_request_id');
    }
}