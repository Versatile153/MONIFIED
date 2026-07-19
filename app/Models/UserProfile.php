<?php
// app/Models/UserProfile.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bank_name',
        'account_number',
        'account_name',
        'bank_code',
        'nin',
        'bvn',
        'address',
        'city',
        'state',
        'country',
        'avatar',
    ];

    protected $casts = [
        'nin' => 'string',
        'bvn' => 'string',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessors
    public function getFullBankDetailsAttribute()
    {
        return $this->bank_name . ' - ' . $this->account_number . ' (' . $this->account_name . ')';
    }

    public function getLocationAttribute()
    {
        return $this->city . ', ' . $this->state . ', ' . $this->country;
    }

    // Check if profile is complete
    public function isComplete()
    {
        return $this->bank_name && 
               $this->account_number && 
               $this->account_name && 
               $this->nin && 
               $this->bvn;
    }
}