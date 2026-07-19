<?php
// app/Models/UserInvestment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserInvestment extends Model
{
    use HasFactory;

    protected $table = 'user_investments';

    protected $fillable = [
        'user_id',
        'package_id',
        'amount_invested',
        'daily_return',
        'duration_days',
        'days_elapsed',
        'total_earned',
        'expected_return',
        'start_date',
        'end_date',
        'status',
        'last_earning_date',
    ];

    protected $casts = [
        'amount_invested' => 'decimal:2',
        'daily_return' => 'decimal:2',
        'total_earned' => 'decimal:2',
        'expected_return' => 'decimal:2',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'last_earning_date' => 'datetime',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(InvestmentPackage::class, 'package_id');
    }

    /**
     * Get referral earnings for this investment.
     * FIXED: Use investment_id as foreign key instead of user_investment_id
     */
    public function referralEarnings()
    {
        return $this->hasMany(ReferralEarning::class, 'investment_id', 'id');
    }

    /**
     * Get transactions for this investment.
     */
    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'transactionable');
    }

    /**
     * Alternative: Get transactions directly from the transactions table.
     */
    public function investmentTransactions()
    {
        return $this->hasMany(Transaction::class, 'investment_id', 'id');
    }

    // ============================================
    // SCOPES
    // ============================================
    
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeExpiringSoon($query, $days = 7)
    {
        return $query->where('status', 'active')
                     ->whereDate('end_date', '<=', Carbon::now()->addDays($days));
    }

    public function scopeDueForEarning($query)
    {
        return $query->where('status', 'active')
            ->where('days_elapsed', '<', DB::raw('duration_days'))
            ->where(function($q) {
                $q->whereNull('last_earning_date')
                  ->orWhere('last_earning_date', '<=', Carbon::now()->subHours(24));
            });
    }

    // ============================================
    // ACCESSORS
    // ============================================
    
    public function getRemainingDaysAttribute()
    {
        if ($this->status === 'completed' || $this->status === 'expired') {
            return 0;
        }
        return Carbon::now()->diffInDays($this->end_date, false);
    }

    public function getProgressPercentageAttribute()
    {
        if ($this->duration_days > 0) {
            return round(($this->days_elapsed / $this->duration_days) * 100, 2);
        }
        return 0;
    }

    public function getTotalExpectedEarningsAttribute()
    {
        return $this->amount_invested + $this->expected_return;
    }

    public function getNextEarningTimeAttribute()
    {
        if ($this->status !== 'active') {
            return null;
        }
        
        $lastEarning = $this->last_earning_date 
            ? Carbon::parse($this->last_earning_date)
            : Carbon::parse($this->start_date);
            
        return $lastEarning->copy()->addHours(24);
    }

    public function getIsEarningDueAttribute()
    {
        if ($this->status !== 'active') {
            return false;
        }
        
        $nextEarning = $this->next_earning_time;
        return $nextEarning ? Carbon::now()->gte($nextEarning) : false;
    }

    public function getRemainingDaysHumanAttribute()
    {
        $remaining = $this->remaining_days;
        if ($remaining < 0) {
            return 'Completed';
        }
        if ($remaining == 0) {
            return 'Today';
        }
        return $remaining . ' days';
    }

    // ============================================
    // HELPERS
    // ============================================
    
    public function isActive()
    {
        return $this->status === 'active' && Carbon::now()->lte($this->end_date);
    }

    public function isCompleted()
    {
        return $this->status === 'completed' || Carbon::now()->gt($this->end_date);
    }

    public function isEarningDue()
    {
        if ($this->status !== 'active') {
            return false;
        }
        
        $nextEarning = $this->next_earning_time;
        return $nextEarning ? Carbon::now()->gte($nextEarning) : false;
    }

    public function calculateDailyEarning()
    {
        if ($this->isActive()) {
            return $this->daily_return;
        }
        return 0;
    }

    public function getNextEarningSeconds()
    {
        $nextEarning = $this->next_earning_time;
        return $nextEarning ? $nextEarning->timestamp : null;
    }

    /**
     * Process daily earning - CREDITS TO EARNINGS ONLY (NOT WALLET)
     */
    public function processDailyEarning()
    {
        if (!$this->isActive()) {
            Log::warning('Attempted to process earning for inactive investment', ['investment_id' => $this->id]);
            return false;
        }

        if (!$this->isEarningDue()) {
            Log::info('Earning not due yet', [
                'investment_id' => $this->id,
                'next_earning' => $this->next_earning_time
            ]);
            return false;
        }

        $dailyAmount = $this->calculateDailyEarning();
        
        if ($dailyAmount <= 0) {
            Log::warning('Daily amount is zero or negative', ['investment_id' => $this->id]);
            return false;
        }

        DB::beginTransaction();

        try {
            // CREDIT TO EARNINGS ONLY (NOT WALLET)
            $this->user->total_earnings += $dailyAmount;
            $this->user->investment_earnings += $dailyAmount;
            $this->user->save();

            // Update investment
            $this->total_earned += $dailyAmount;
            $this->days_elapsed += 1;
            $this->last_earning_date = Carbon::now();
            $this->save();

            // Create transaction
            Transaction::create([
                'user_id' => $this->user_id,
                'investment_id' => $this->id,
                'transaction_id' => 'DAILY-' . strtoupper(uniqid()),
                'type' => 'daily_earning',
                'status' => 'completed',
                'amount' => $dailyAmount,
                'charge' => 0,
                'net_amount' => $dailyAmount,
                'description' => 'Daily earning from ' . ($this->package->name ?? 'Investment #' . $this->id),
                'completed_at' => Carbon::now(),
                'metadata' => json_encode([
                    'investment_id' => $this->id,
                    'day' => $this->days_elapsed,
                ]),
            ]);

            // Check if investment is completed
            if ($this->days_elapsed >= $this->duration_days) {
                $this->status = 'completed';
                $this->save();

                Notification::create([
                    'user_id' => $this->user_id,
                    'title' => 'Investment Completed! 🎉',
                    'message' => 'Your ' . ($this->package->name ?? 'Investment') . ' investment has been completed. Total earnings: ₦' . number_format($this->total_earned, 2),
                    'type' => 'investment_completed',
                    'is_read' => false,
                    'data' => json_encode(['investment_id' => $this->id]),
                ]);

                Log::info('Investment marked as completed', ['investment_id' => $this->id]);
            }

            DB::commit();

            Log::info('Daily earning processed successfully', [
                'investment_id' => $this->id,
                'user_id' => $this->user_id,
                'amount' => $dailyAmount,
                'day' => $this->days_elapsed,
                'total_earned' => $this->total_earned
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to process daily earning: ' . $e->getMessage(), [
                'investment_id' => $this->id,
                'user_id' => $this->user_id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}