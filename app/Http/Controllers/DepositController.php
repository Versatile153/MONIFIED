<?php
// app/Http/Controllers/DepositController.php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Notification;
use App\Models\ReferralEarning;
use App\Models\User;
use App\Models\Task;
use App\Models\UserTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\DepositConfirmationMail;

class DepositController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'method' => 'required|in:opay,monnify,paga',
            'identifier' => 'required|string|max:255',
            'amount' => 'required|numeric|min:3600',
        ]);

        $user = Auth::user();
        $amount = (float) $request->amount;

        DB::beginTransaction();

        try {
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'transaction_id' => 'DEP-' . strtoupper(Str::random(10)),
                'type' => 'deposit',
                'status' => 'pending',
                'amount' => $amount,
                'charge' => 0,
                'net_amount' => $amount,
                'description' => 'Deposit via ' . ucfirst($request->method),
                'metadata' => json_encode([
                    'method' => $request->method,
                    'identifier' => $request->identifier,
                ]),
            ]);

            $this->processDeposit($transaction);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Deposit successful! Your wallet has been credited.',
                'transaction' => $transaction,
                'new_balance' => number_format($user->fresh()->wallet_balance, 2),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Deposit failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your deposit.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function processDeposit($transaction)
    {
        $user = $transaction->user;

        // ONLY update wallet_balance (deposits go to wallet)
        $user->wallet_balance += $transaction->amount;
        $user->save();

        $transaction->status = 'completed';
        $transaction->completed_at = now();
        $transaction->save();

        // Create in-app notification
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Deposit Successful! 💰',
            'message' => 'Your deposit of ₦' . number_format($transaction->amount, 2) . ' has been credited to your wallet.',
            'type' => 'deposit',
            'is_read' => false,
            'data' => json_encode([
                'amount' => $transaction->amount,
                'transaction_id' => $transaction->transaction_id,
            ]),
        ]);

        // Send email notification using Mailable
        $this->sendDepositEmail($user, $transaction);

        // Check referral bonus on first deposit
        $this->checkReferralBonusOnDeposit($user);
    }

    /**
     * Send deposit confirmation email using Mailable class
     */
    private function sendDepositEmail($user, $transaction)
    {
        try {
            Mail::to($user->email, $user->name)
                ->send(new DepositConfirmationMail($user, $transaction));
            
            Log::info('Deposit email sent to: ' . $user->email);
        } catch (\Exception $e) {
            Log::error('Failed to send deposit email: ' . $e->getMessage());
        }
    }

    private function checkReferralBonusOnDeposit($user)
    {
        // Check if first deposit
        $depositCount = Transaction::where('user_id', $user->id)
                                   ->where('type', 'deposit')
                                   ->where('status', 'completed')
                                   ->count();

        if ($depositCount > 1) {
            return;
        }

        if (!$user->referrer_id) {
            return;
        }

        $referrer = User::find($user->referrer_id);
        if (!$referrer) {
            return;
        }

        // Check if already given
        $existingBonus = ReferralEarning::where('referred_user_id', $user->id)
                                        ->where('level', 'level1')
                                        ->first();

        if ($existingBonus) {
            return;
        }

        // 20% of deposit, max ₦60
        $bonusAmount = min($user->wallet_balance * 0.20, 60);

        if ($bonusAmount <= 0) {
            return;
        }

        try {
            DB::beginTransaction();

            $referralEarning = ReferralEarning::create([
                'user_id' => $referrer->id,
                'referred_user_id' => $user->id,
                'investment_id' => null,
                'level' => 'level1',
                'percentage' => 20,
                'amount' => $bonusAmount,
                'status' => 'pending',
                'credited_at' => null,
            ]);

            // Credit referrer's EARNINGS (not wallet)
            $referrer->total_earnings += $bonusAmount;
            $referrer->referral_earnings += $bonusAmount;
            $referrer->save();

            $referralEarning->status = 'credited';
            $referralEarning->credited_at = now();
            $referralEarning->save();

            Transaction::create([
                'user_id' => $referrer->id,
                'transaction_id' => 'REF-' . strtoupper(Str::random(10)),
                'type' => 'referral_bonus',
                'status' => 'completed',
                'amount' => $bonusAmount,
                'charge' => 0,
                'net_amount' => $bonusAmount,
                'description' => 'Level 1 (20%) referral bonus from ' . $user->name,
                'completed_at' => now(),
                'metadata' => json_encode([
                    'referred_user_id' => $user->id,
                    'level' => 'level1',
                    'percentage' => 20,
                ]),
            ]);

            Notification::create([
                'user_id' => $referrer->id,
                'title' => 'Referral Bonus Received! 🎉',
                'message' => 'You received ₦' . number_format($bonusAmount, 2) . ' as Level 1 (20%) referral bonus from ' . $user->name . ' for their first deposit.',
                'type' => 'referral_bonus',
                'is_read' => false,
                'data' => json_encode([
                    'amount' => $bonusAmount,
                    'referred_user' => $user->name,
                    'level' => 'Level 1 (20%)',
                ]),
            ]);

            // Update referrer's tasks
            $this->updateReferrerTasks($referrer->id);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to process referral bonus: " . $e->getMessage());
        }
    }

    private function updateReferrerTasks($referrerId)
    {
        try {
            $referrer = User::find($referrerId);
            if (!$referrer) return;

            $referredUsers = User::where('referrer_id', $referrerId)->get();
            $depositingReferrals = 0;

            foreach ($referredUsers as $referred) {
                $hasDeposit = Transaction::where('user_id', $referred->id)
                                         ->where('type', 'deposit')
                                         ->where('status', 'completed')
                                         ->exists();
                if ($hasDeposit) {
                    $depositingReferrals++;
                }
            }

            $tasks = Task::active()->ordered()->get();
            foreach ($tasks as $task) {
                $userTask = UserTask::where('user_id', $referrerId)
                                    ->where('task_id', $task->id)
                                    ->first();

                if ($depositingReferrals >= $task->target_count) {
                    if (!$userTask) {
                        UserTask::create([
                            'user_id' => $referrerId,
                            'task_id' => $task->id,
                            'status' => 'pending',
                            'claimed_at' => null,
                            'progress' => $depositingReferrals,
                        ]);
                    } else if ($userTask->status !== 'claimed') {
                        $userTask->progress = $depositingReferrals;
                        $userTask->save();
                    }
                } else {
                    if ($userTask && $userTask->status !== 'claimed') {
                        $userTask->progress = $depositingReferrals;
                        $userTask->save();
                    }
                }
            }

        } catch (\Exception $e) {
            Log::error("Failed to update referrer tasks: " . $e->getMessage());
        }
    }
}