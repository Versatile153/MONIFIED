<?php
// app/Models/WithdrawalRequest.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawalRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'charge',
        'net_amount',
        'bank_name',
        'account_number',
        'account_name',
        'status',
        'admin_notes',
        'processed_at',
        'completed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'charge' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Statuses - Updated with new statuses
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_DISBURSED = 'disbursed';
    const STATUS_DELAYED = 'delayed';
    const STATUS_FAILED = 'failed';

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', self::STATUS_PROCESSING);
    }

    public function scopeDisbursed($query)
    {
        return $query->where('status', self::STATUS_DISBURSED);
    }

    public function scopeDelayed($query)
    {
        return $query->where('status', self::STATUS_DELAYED);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    // Accessors
    public function getFormattedAmountAttribute()
    {
        return '₦' . number_format($this->amount, 2);
    }

    public function getFormattedNetAmountAttribute()
    {
        return '₦' . number_format($this->net_amount, 2);
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_DISBURSED => 'Disbursed',
            self::STATUS_DELAYED => 'Delayed',
            self::STATUS_FAILED => 'Failed',
        ];
        return $labels[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            self::STATUS_DISBURSED => 'success',
            self::STATUS_PENDING => 'warning',
            self::STATUS_PROCESSING => 'info',
            self::STATUS_DELAYED => 'danger',
            self::STATUS_FAILED => 'danger',
            default => 'secondary',
        };
    }

    public function getStatusBadgeAttribute()
    {
        $colors = [
            'pending' => 'warning',
            'processing' => 'info',
            'disbursed' => 'success',
            'delayed' => 'danger',
            'failed' => 'danger',
        ];
        return $colors[$this->status] ?? 'secondary';
    }

    // Process withdrawal
    public function processWithdrawal()
    {
        if ($this->status !== self::STATUS_PENDING) {
            return false;
        }

        $this->status = self::STATUS_PROCESSING;
        $this->processed_at = now();
        $this->save();

        Transaction::create([
            'user_id' => $this->user_id,
            'transaction_id' => 'WITHDRAW-' . strtoupper(uniqid()),
            'type' => 'withdrawal',
            'status' => 'processing',
            'amount' => $this->amount,
            'charge' => $this->charge,
            'net_amount' => $this->net_amount,
            'description' => 'Withdrawal request to ' . $this->bank_name,
            'metadata' => json_encode([
                'bank_name' => $this->bank_name,
                'account_number' => $this->account_number,
                'account_name' => $this->account_name,
                'request_id' => $this->id,
            ]),
        ]);

        return true;
    }

    // Disburse withdrawal
    public function disburseWithdrawal()
    {
        if ($this->status !== self::STATUS_PROCESSING) {
            return false;
        }

        $this->status = self::STATUS_DISBURSED;
        $this->completed_at = now();
        $this->save();

        $transaction = Transaction::where('metadata->request_id', $this->id)
                                 ->where('type', 'withdrawal')
                                 ->first();
        if ($transaction) {
            $transaction->status = 'completed';
            $transaction->completed_at = now();
            $transaction->save();
        }

        Notification::create([
            'user_id' => $this->user_id,
            'title' => 'Withdrawal Disbursed! 💰',
            'message' => 'Your withdrawal of ₦' . number_format($this->net_amount, 2) . ' has been sent to your ' . $this->bank_name . ' account.',
            'type' => 'withdrawal_completed',
            'is_read' => false,
            'data' => json_encode([
                'amount' => $this->net_amount,
                'bank' => $this->bank_name,
                'account' => $this->account_number,
            ]),
        ]);

        return true;
    }

    // Delay withdrawal
    public function delayWithdrawal($reason = null)
    {
        if ($this->status !== self::STATUS_PROCESSING) {
            return false;
        }

        $this->status = self::STATUS_DELAYED;
        $this->admin_notes = $reason ?: 'Withdrawal delayed due to network issues';
        $this->save();

        Notification::create([
            'user_id' => $this->user_id,
            'title' => 'Withdrawal Delayed ⏳',
            'message' => 'Your withdrawal request of ₦' . number_format($this->amount, 2) . ' is delayed. Reason: ' . $this->admin_notes,
            'type' => 'withdrawal_delayed',
            'is_read' => false,
            'data' => json_encode([
                'amount' => $this->amount,
                'reason' => $this->admin_notes,
            ]),
        ]);

        return true;
    }

    // Fail withdrawal
    public function failWithdrawal($reason = null)
    {
        if ($this->status !== self::STATUS_PROCESSING && $this->status !== self::STATUS_DELAYED) {
            return false;
        }

        $this->status = self::STATUS_FAILED;
        $this->admin_notes = $reason ?: 'Withdrawal failed';
        $this->save();

        // Refund user's earnings
        $user = $this->user;
        $user->total_earnings += $this->amount;
        $user->save();

        $transaction = Transaction::where('metadata->request_id', $this->id)
                                 ->where('type', 'withdrawal')
                                 ->first();
        if ($transaction) {
            $transaction->status = 'failed';
            $transaction->save();
        }

        Notification::create([
            'user_id' => $this->user_id,
            'title' => 'Withdrawal Failed ❌',
            'message' => 'Your withdrawal request of ₦' . number_format($this->amount, 2) . ' was unsuccessful. Funds have been returned to your earnings.',
            'type' => 'withdrawal_failed',
            'is_read' => false,
            'data' => json_encode([
                'amount' => $this->amount,
                'reason' => $this->admin_notes,
            ]),
        ]);

        return true;
    }

    // Retry delayed withdrawal
    public function retryWithdrawal()
    {
        if ($this->status !== self::STATUS_DELAYED) {
            return false;
        }

        $this->status = self::STATUS_PROCESSING;
        $this->admin_notes = null;
        $this->save();

        Notification::create([
            'user_id' => $this->user_id,
            'title' => 'Withdrawal Retrying 🔄',
            'message' => 'Your withdrawal request of ₦' . number_format($this->amount, 2) . ' is being retried.',
            'type' => 'withdrawal_retry',
            'is_read' => false,
            'data' => json_encode([
                'amount' => $this->amount,
            ]),
        ]);

        return true;
    }
}