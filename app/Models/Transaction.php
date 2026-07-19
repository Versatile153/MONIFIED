<?php
// app/Models/Transaction.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'investment_id',
        'transactionable_id',
        'transactionable_type',
        'transaction_id',
        'type',
        'status',
        'amount',
        'charge',
        'net_amount',
        'payment_method',
        'reference',
        'description',
        'metadata',
        'completed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'charge' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'completed_at' => 'datetime',
        'metadata' => 'json',
    ];

    // ============================================
    // TRANSACTION TYPES
    // ============================================
    const TYPE_DEPOSIT = 'deposit';
    const TYPE_WITHDRAWAL = 'withdrawal';
    const TYPE_INVESTMENT = 'investment';
    const TYPE_REFERRAL_BONUS = 'referral_bonus';
    const TYPE_WELCOME_BONUS = 'welcome_bonus';
    const TYPE_TEAM_BONUS = 'team_bonus';
    const TYPE_DAILY_EARNING = 'daily_earning';
    const TYPE_INVESTMENT_COMPLETED = 'investment_completed';
    const TYPE_REFUND = 'refund';
    const TYPE_ADJUSTMENT = 'adjustment';
    const TYPE_TASK_REWARD = 'task_reward';  // ADDED

    // ============================================
    // TRANSACTION STATUSES
    // ============================================
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELLED = 'cancelled';

    // ============================================
    // RELATIONSHIPS
    // ============================================
    
    /**
     * Get the user that owns the transaction.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the investment associated with the transaction.
     */
    public function investment()
    {
        return $this->belongsTo(UserInvestment::class, 'investment_id');
    }

    /**
     * Get the parent transactionable model (polymorphic).
     */
    public function transactionable()
    {
        return $this->morphTo();
    }

    // ============================================
    // SCOPES
    // ============================================
    
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', self::STATUS_PROCESSING);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeDeposits($query)
    {
        return $query->where('type', self::TYPE_DEPOSIT);
    }

    public function scopeWithdrawals($query)
    {
        return $query->where('type', self::TYPE_WITHDRAWAL);
    }

    public function scopeInvestments($query)
    {
        return $query->where('type', self::TYPE_INVESTMENT);
    }

    public function scopeDailyEarnings($query)
    {
        return $query->where('type', self::TYPE_DAILY_EARNING);
    }

    public function scopeReferralBonuses($query)
    {
        return $query->where('type', self::TYPE_REFERRAL_BONUS);
    }

    public function scopeRefunds($query)
    {
        return $query->where('type', self::TYPE_REFUND);
    }

    public function scopeTaskRewards($query)
    {
        return $query->where('type', self::TYPE_TASK_REWARD);
    }

    public function scopeForInvestment($query, $investmentId)
    {
        return $query->where(function($q) use ($investmentId) {
            $q->where('investment_id', $investmentId)
              ->orWhere('metadata->investment_id', $investmentId)
              ->orWhere('transactionable_id', $investmentId);
        });
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
                     ->whereYear('created_at', now()->year);
    }

    // ============================================
    // ACCESSORS
    // ============================================
    
    public function getFormattedAmountAttribute()
    {
        return '₦' . number_format($this->amount, 2);
    }

    public function getFormattedNetAmountAttribute()
    {
        return '₦' . number_format($this->net_amount, 2);
    }

    public function getFormattedChargeAttribute()
    {
        return '₦' . number_format($this->charge, 2);
    }

    public function getTypeLabelAttribute()
    {
        $labels = [
            self::TYPE_DEPOSIT => 'Deposit',
            self::TYPE_WITHDRAWAL => 'Withdrawal',
            self::TYPE_INVESTMENT => 'Investment',
            self::TYPE_REFERRAL_BONUS => 'Referral Bonus',
            self::TYPE_WELCOME_BONUS => 'Welcome Bonus',
            self::TYPE_TEAM_BONUS => 'Team Bonus',
            self::TYPE_DAILY_EARNING => 'Daily Earning',
            self::TYPE_INVESTMENT_COMPLETED => 'Investment Completed',
            self::TYPE_REFUND => 'Refund',
            self::TYPE_ADJUSTMENT => 'Adjustment',
            self::TYPE_TASK_REWARD => 'Task Reward',  // ADDED
        ];
        return $labels[$this->type] ?? ucfirst(str_replace('_', ' ', $this->type));
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_FAILED => 'Failed',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
        return $labels[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            self::STATUS_COMPLETED => 'success',
            self::STATUS_PENDING => 'warning',
            self::STATUS_PROCESSING => 'info',
            self::STATUS_FAILED, self::STATUS_CANCELLED => 'danger',
            default => 'secondary',
        };
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            self::STATUS_PENDING => 'warning',
            self::STATUS_PROCESSING => 'info',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_FAILED => 'danger',
            self::STATUS_CANCELLED => 'secondary',
        ];
        return $badges[$this->status] ?? 'secondary';
    }

    public function getTypeIconAttribute()
    {
        $icons = [
            self::TYPE_DEPOSIT => 'fa-arrow-down',
            self::TYPE_WITHDRAWAL => 'fa-arrow-up',
            self::TYPE_INVESTMENT => 'fa-chart-line',
            self::TYPE_REFERRAL_BONUS => 'fa-users',
            self::TYPE_WELCOME_BONUS => 'fa-gift',
            self::TYPE_TEAM_BONUS => 'fa-users-cog',
            self::TYPE_DAILY_EARNING => 'fa-coins',
            self::TYPE_INVESTMENT_COMPLETED => 'fa-check-circle',
            self::TYPE_REFUND => 'fa-undo',
            self::TYPE_ADJUSTMENT => 'fa-sliders-h',
            self::TYPE_TASK_REWARD => 'fa-tasks',  // ADDED
        ];
        return $icons[$this->type] ?? 'fa-exchange-alt';
    }

    public function getTypeColorAttribute()
    {
        $colors = [
            self::TYPE_DEPOSIT => 'success',
            self::TYPE_WITHDRAWAL => 'danger',
            self::TYPE_INVESTMENT => 'info',
            self::TYPE_REFERRAL_BONUS => 'primary',
            self::TYPE_WELCOME_BONUS => 'warning',
            self::TYPE_TEAM_BONUS => 'primary',
            self::TYPE_DAILY_EARNING => 'success',
            self::TYPE_INVESTMENT_COMPLETED => 'info',
            self::TYPE_REFUND => 'secondary',
            self::TYPE_ADJUSTMENT => 'secondary',
            self::TYPE_TASK_REWARD => 'success',  // ADDED - green color
        ];
        return $colors[$this->type] ?? 'secondary';
    }

    public function getSignedAmountAttribute()
    {
        $sign = $this->isCredit() ? '+' : ($this->isDebit() ? '-' : '');
        return $sign . $this->formatted_amount;
    }

    public function getAmountClassAttribute()
    {
        if ($this->isCredit()) {
            return 'text-success';
        }
        if ($this->isDebit()) {
            return 'text-danger';
        }
        return 'text-muted';
    }

    public function getIsCreditAttribute()
    {
        return $this->isCredit();
    }

    public function getIsDebitAttribute()
    {
        return $this->isDebit();
    }

    // ============================================
    // HELPERS
    // ============================================
    
    /**
     * Check if transaction is a credit (adding money).
     */
    public function isCredit()
    {
        return in_array($this->type, [
            self::TYPE_DEPOSIT,
            self::TYPE_REFERRAL_BONUS,
            self::TYPE_WELCOME_BONUS,
            self::TYPE_TEAM_BONUS,
            self::TYPE_DAILY_EARNING,
            self::TYPE_REFUND,
            self::TYPE_ADJUSTMENT,
            self::TYPE_TASK_REWARD,  // ADDED
        ]);
    }

    /**
     * Check if transaction is a debit (removing money).
     */
    public function isDebit()
    {
        return in_array($this->type, [
            self::TYPE_WITHDRAWAL,
            self::TYPE_INVESTMENT,
        ]);
    }

    /**
     * Check if transaction is completed.
     */
    public function isCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Check if transaction is pending.
     */
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if transaction is processing.
     */
    public function isProcessing()
    {
        return $this->status === self::STATUS_PROCESSING;
    }

    /**
     * Check if transaction is failed.
     */
    public function isFailed()
    {
        return $this->status === self::STATUS_FAILED;
    }

    /**
     * Mark transaction as completed.
     */
    public function markAsCompleted()
    {
        $this->status = self::STATUS_COMPLETED;
        $this->completed_at = now();
        $this->save();
        return $this;
    }

    /**
     * Mark transaction as failed.
     */
    public function markAsFailed($reason = null)
    {
        $this->status = self::STATUS_FAILED;
        if ($reason) {
            $metadata = $this->metadata ?? [];
            $metadata['failure_reason'] = $reason;
            $this->metadata = $metadata;
        }
        $this->save();
        return $this;
    }

    /**
     * Mark transaction as processing.
     */
    public function markAsProcessing()
    {
        $this->status = self::STATUS_PROCESSING;
        $this->save();
        return $this;
    }

    /**
     * Generate a unique transaction ID.
     */
    public static function generateTransactionId($prefix = 'TXN')
    {
        return $prefix . '-' . strtoupper(uniqid());
    }

    /**
     * Get all transaction types as an array for dropdowns.
     */
    public static function getTypes()
    {
        return [
            self::TYPE_DEPOSIT => 'Deposit',
            self::TYPE_WITHDRAWAL => 'Withdrawal',
            self::TYPE_INVESTMENT => 'Investment',
            self::TYPE_REFERRAL_BONUS => 'Referral Bonus',
            self::TYPE_WELCOME_BONUS => 'Welcome Bonus',
            self::TYPE_TEAM_BONUS => 'Team Bonus',
            self::TYPE_DAILY_EARNING => 'Daily Earning',
            self::TYPE_INVESTMENT_COMPLETED => 'Investment Completed',
            self::TYPE_REFUND => 'Refund',
            self::TYPE_ADJUSTMENT => 'Adjustment',
            self::TYPE_TASK_REWARD => 'Task Reward',  // ADDED
        ];
    }

    /**
     * Get all transaction statuses as an array for dropdowns.
     */
    public static function getStatuses()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_FAILED => 'Failed',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }

    /**
     * Get transaction summary for a user.
     */
    public static function getUserSummary($userId)
    {
        return [
            'total_deposits' => self::where('user_id', $userId)
                ->where('type', self::TYPE_DEPOSIT)
                ->where('status', self::STATUS_COMPLETED)
                ->sum('amount'),
            'total_withdrawals' => self::where('user_id', $userId)
                ->where('type', self::TYPE_WITHDRAWAL)
                ->where('status', self::STATUS_COMPLETED)
                ->sum('amount'),
            'total_earnings' => self::where('user_id', $userId)
                ->where('type', self::TYPE_DAILY_EARNING)
                ->where('status', self::STATUS_COMPLETED)
                ->sum('amount'),
            'total_investments' => self::where('user_id', $userId)
                ->where('type', self::TYPE_INVESTMENT)
                ->count(),
            'pending_withdrawals' => self::where('user_id', $userId)
                ->where('type', self::TYPE_WITHDRAWAL)
                ->whereIn('status', [self::STATUS_PENDING, self::STATUS_PROCESSING])
                ->count(),
        ];
    }
}