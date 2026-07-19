<?php
// app/Models/TeamReward.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamReward extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'level',
        'members_count',
        'reward_amount',
        'description',
        'status',
        'credited_at',
    ];

    protected $casts = [
        'reward_amount' => 'decimal:2',
        'credited_at' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_CREDITED = 'credited';
    const STATUS_FAILED = 'failed';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeCredited($query)
    {
        return $query->where('status', self::STATUS_CREDITED);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function getFormattedAmountAttribute()
    {
        return '₦' . number_format($this->reward_amount, 2);
    }

    public function getStatusLabelAttribute()
    {
        return ucfirst($this->status);
    }

    public function getLevelLabelAttribute()
    {
        return 'Level ' . $this->level;
    }

    public function processReward()
    {
        if ($this->status !== self::STATUS_PENDING) {
            return false;
        }

        $user = $this->user;
        
        // Credit to EARNINGS, not wallet
        $user->total_earnings += $this->reward_amount;
        $user->team_bonus += $this->reward_amount;
        $user->save();

        $this->status = self::STATUS_CREDITED;
        $this->credited_at = now();
        $this->save();

        Transaction::create([
            'user_id' => $this->user_id,
            'transaction_id' => 'TEAM-' . strtoupper(uniqid()),
            'type' => 'team_bonus',
            'status' => 'completed',
            'amount' => $this->reward_amount,
            'charge' => 0,
            'net_amount' => $this->reward_amount,
            'description' => $this->description ?: $this->level_label . ' team reward',
            'completed_at' => now(),
            'metadata' => json_encode([
                'level' => $this->level,
                'members_count' => $this->members_count,
            ]),
        ]);

        Notification::create([
            'user_id' => $this->user_id,
            'title' => 'Team Reward Received! 🏆',
            'message' => 'You received ₦' . number_format($this->reward_amount, 2) . ' as ' . $this->level_label . ' team reward for having ' . $this->members_count . ' members in your team.',
            'type' => 'team_bonus',
            'is_read' => false,
            'data' => json_encode([
                'amount' => $this->reward_amount,
                'level' => $this->level,
                'members_count' => $this->members_count,
            ]),
        ]);

        return true;
    }

    public static function checkAndAwardTeamRewards($user)
    {
        // Only award if user has actual referrals (not self)
        $referralCount = $user->referrals()->count();
        
        // Don't award if user has no referrals
        if ($referralCount <= 0) {
            return [];
        }

        $rewards = [];

        $milestones = [
            2 => ['level' => 1, 'reward' => 500, 'description' => 'Invite 2 persons - Gift code reward worth ₦500'],
            5 => ['level' => 2, 'reward' => 3000, 'description' => 'Invite 5 persons - Gift code reward worth ₦3,000'],
            10 => ['level' => 3, 'reward' => 8000, 'description' => 'Invite 10 persons - Gift code reward worth ₦8,000'],
            20 => ['level' => 4, 'reward' => 20000, 'description' => 'Invite 20 persons - Gift code reward worth ₦20,000'],
        ];

        foreach ($milestones as $count => $milestone) {
            // Check if reward already exists for this level
            $exists = self::where('user_id', $user->id)
                         ->where('level', $milestone['level'])
                         ->where('status', self::STATUS_CREDITED)
                         ->exists();

            if (!$exists && $referralCount >= $count) {
                $reward = self::create([
                    'user_id' => $user->id,
                    'level' => $milestone['level'],
                    'members_count' => $count,
                    'reward_amount' => $milestone['reward'],
                    'description' => $milestone['description'],
                    'status' => self::STATUS_PENDING,
                ]);

                $reward->processReward();
                $rewards[] = $reward;
            }
        }

        return $rewards;
    }
}