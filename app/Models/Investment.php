<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    protected $fillable = [
        'user_id', 'package', 'investment_amount', 'daily_earning', 'total', 'duration',
        'product_category', 'product_name', 'description', 'status', 'start_date', 'end_date'
    ];
    
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}