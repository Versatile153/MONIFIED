<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralWithdrawalRequest extends Model
{
    use HasFactory;

    // Table name (optional if following convention)
    protected $table = 'referral_withdrawal_requests';

    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'amount',
        'account_name',
        'account_number',
        'bank',
        'status', // default 'pending'
    ];

    // Optional: default attribute values
    protected $attributes = [
        'status' => 'pending',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}