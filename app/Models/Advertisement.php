<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    use HasFactory;

    // Define the fields that are mass assignable
    protected $fillable = [
        'business_name',
        'ad_type',
        'location',
        'phone_contact',
    ];
}
