<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable 
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'status',
        'referral_code',
        'referrer_id',
        'wallet_balance',        // ONLY deposits go here
        'referral_earnings',
        'investment_earnings',
        'team_bonus',
        'total_earnings',        // ALL earnings (welcome + referral + investment + team)
        'welcome_bonus_claimed',
        'package_purchase_counts',
        // Bank Details
        'bank_name',
        'account_number',
        'account_name',
        'bank_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'wallet_balance' => 'decimal:2',
        'referral_earnings' => 'decimal:2',
        'investment_earnings' => 'decimal:2',
        'team_bonus' => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'welcome_bonus_claimed' => 'decimal:2',
        'package_purchase_counts' => 'array',
    ];

    // ======================================== */
    // ===== RELATIONSHIPS ===== */
    // ======================================== */
    
    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    public function investments()
    {
        return $this->hasMany(UserInvestment::class);
    }

    public function activeInvestments()
    {
        return $this->hasMany(UserInvestment::class)->where('status', 'active');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'referrer_id');
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    public function referralEarnings()
    {
        return $this->hasMany(ReferralEarning::class);
    }

    public function teamRewards()
    {
        return $this->hasMany(TeamReward::class);
    }

    public function withdrawalRequests()
    {
        return $this->hasMany(WithdrawalRequest::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function userTasks()
    {
        return $this->hasMany(UserTask::class);
    }

    // ======================================== */
    // ===== BOOT METHOD ===== */
    // ======================================== */
    
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($user) {
            do {
                $user->referral_code = strtoupper(Str::random(8));
            } while (self::where('referral_code', $user->referral_code)->exists());
        });

        static::created(function ($user) {
            // Welcome bonus - goes to total_earnings ONLY, NOT wallet
            $user->total_earnings = ($user->total_earnings ?? 0) + 300;
            $user->welcome_bonus_claimed = 300;
            $user->save();

            // Create welcome bonus transaction
            Transaction::create([
                'user_id' => $user->id,
                'transaction_id' => 'WELCOME-' . strtoupper(Str::random(10)),
                'type' => 'welcome_bonus',
                'status' => 'completed',
                'amount' => 300,
                'charge' => 0,
                'net_amount' => 300,
                'description' => 'Welcome bonus for joining Monnified',
                'completed_at' => now(),
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Welcome to Monnified! 🎉',
                'message' => 'You have received ₦300 welcome bonus added to your earnings. Start investing to earn daily returns!',
                'type' => 'welcome',
                'is_read' => false,
                'data' => json_encode(['bonus_amount' => 300]),
            ]);
        });
    }

    // ======================================== */
    // ===== ACCESSORS ===== */
    // ======================================== */
    
    public function getFullNameAttribute()
    {
        return $this->name;
    }

    public function getReferralUrlAttribute()
    {
        return url('/register?ref=' . $this->referral_code);
    }

    public function getFormattedWalletBalanceAttribute()
    {
        return '₦' . number_format($this->wallet_balance, 2);
    }

    public function getFormattedTotalEarningsAttribute()
    {
        return '₦' . number_format($this->total_earnings, 2);
    }

    public function getFormattedReferralEarningsAttribute()
    {
        return '₦' . number_format($this->referral_earnings, 2);
    }

    public function getHasBankDetailsAttribute()
    {
        return !empty($this->bank_name) && !empty($this->account_number) && !empty($this->account_name);
    }

    public function getPackagePurchaseLimitAttribute()
    {
        $counts = $this->package_purchase_counts ?? [];
        return $counts;
    }

    public function getEarningsBalanceAttribute()
    {
        // Earnings balance = total_earnings (all earnings combined)
        return $this->total_earnings ?? 0;
    }

    public function getReferralDepositCountAttribute()
    {
        $count = 0;
        foreach ($this->referrals as $referred) {
            $hasDeposit = Transaction::where('user_id', $referred->id)
                                     ->where('type', 'deposit')
                                     ->where('status', 'completed')
                                     ->exists();
            if ($hasDeposit) {
                $count++;
            }
        }
        return $count;
    }

    public function getReferralDetailsAttribute()
    {
        $details = [];
        foreach ($this->referrals as $referred) {
            $depositAmount = Transaction::where('user_id', $referred->id)
                                        ->where('type', 'deposit')
                                        ->where('status', 'completed')
                                        ->sum('amount');
            $hasDeposit = $depositAmount > 0;
            
            $details[] = [
                'name' => $referred->name,
                'email' => $referred->email,
                'phone' => $referred->phone,
                'has_deposit' => $hasDeposit,
                'deposit_amount' => $depositAmount,
                'joined_at' => $referred->created_at,
            ];
        }
        return $details;
    }

    // ======================================== */
    // ===== SCOPES ===== */
    // ======================================== */
    
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'LIKE', "%{$search}%")
                     ->orWhere('email', 'LIKE', "%{$search}%")
                     ->orWhere('phone', 'LIKE', "%{$search}%");
    }

    // ======================================== */
    // ===== HELPER METHODS ===== */
    // ======================================== */
    
    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isSuspended()
    {
        return $this->status === 'suspended';
    }

    public function canWithdraw($amount)
    {
        return $this->isActive() && $this->wallet_balance >= $amount && $amount >= 1000;
    }

    public function updateTotalEarnings()
    {
        $this->total_earnings = $this->referral_earnings + 
                                $this->investment_earnings + 
                                $this->team_bonus + 
                                $this->welcome_bonus_claimed;
        $this->save();
        return $this->total_earnings;
    }

    public function getReferralCountAttribute()
    {
        return $this->referrals()->count();
    }

    public function getTotalInvestedAttribute()
    {
        return $this->investments()->sum('amount_invested');
    }

    public function getTotalInvestmentEarningsAttribute()
    {
        return $this->investments()->sum('total_earned');
    }

    public function getActiveInvestmentCountAttribute()
    {
        return $this->activeInvestments()->count();
    }

    public function hasReferralCode()
    {
        return !empty($this->referral_code);
    }

    public function getRankAttribute()
    {
        $count = $this->getReferralCountAttribute();
        
        if ($count >= 20) return 'Platinum';
        if ($count >= 10) return 'Gold';
        if ($count >= 5) return 'Silver';
        if ($count >= 2) return 'Bronze';
        return 'Member';
    }

    // ======================================== */
    // ===== BANK DETAILS METHODS ===== */
    // ======================================== */
    
    public function updateBankDetails($bankName, $accountNumber, $accountName, $bankCode = null)
    {
        $this->bank_name = $bankName;
        $this->account_number = $accountNumber;
        $this->account_name = $accountName;
        if ($bankCode) {
            $this->bank_code = $bankCode;
        }
        return $this->save();
    }

    // ======================================== */
    // ===== INVESTMENT LIMIT METHODS ===== */
    // ======================================== */
    
    public function getPurchaseCount($packageId)
    {
        $counts = $this->package_purchase_counts ?? [];
        return $counts[$packageId] ?? 0;
    }

    public function incrementPurchaseCount($packageId)
    {
        $counts = $this->package_purchase_counts ?? [];
        $counts[$packageId] = ($counts[$packageId] ?? 0) + 1;
        $this->package_purchase_counts = $counts;
        $this->save();
        return $this;
    }

   // In app/Models/User.php - Update these methods:

public function getRemainingPurchases($packageId, $price)
{
    // Get the package to check its max_purchases
    $package = \App\Models\InvestmentPackage::find($packageId);
    
    if ($package) {
        $limit = $package->max_purchases ?? 5;
    } else {
        // Fallback to old logic
        $limits = [
            3000 => 3,  // Changed from 1 to 3
            5000 => 5,
        ];
        $limit = $limits[$price] ?? 5;
    }
    
    $count = $this->getPurchaseCount($packageId);
    return max(0, $limit - $count);
}

public function canPurchasePackage($packageId, $price)
{
    return $this->getRemainingPurchases($packageId, $price) > 0;
}
}