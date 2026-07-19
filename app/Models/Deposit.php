<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'email', 'amount', 'receipt', 'daily_earning', 
        'total', 'duration', 'account_number', 'bank_name', 'request', 
        'packages', 'investment_amount','status','withdrawal_amount','withdrawal_requested_at'
    ];
protected $casts = [
    'withdrawal_requested_at' => 'datetime',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
