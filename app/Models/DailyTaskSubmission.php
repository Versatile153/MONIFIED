<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyTaskSubmission extends Model
{
    use HasFactory;

    // Define the table associated with the model
    protected $table = 'daily_task_submissions';

    // Fillable columns
    protected $fillable = [
        'user_id',
        'screenshot_path',
        'status',
    ];

    
    public function user() {
        return $this->belongsTo(User::class);
    }
}
