<?php
// app/Http/Controllers/TaskController.php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\UserTask;
use App\Models\Transaction;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    public function index()
    {
        try {
            $user = Auth::user();
            $tasks = Task::active()->ordered()->get();
            
            // Get all referrals with deposit status
            $referredUsers = User::where('referrer_id', $user->id)->get();
            $allDepositingReferrals = [];
            $referralDetails = [];

            foreach ($referredUsers as $referred) {
                $hasDeposit = Transaction::where('user_id', $referred->id)
                                         ->where('type', Transaction::TYPE_DEPOSIT)
                                         ->where('status', Transaction::STATUS_COMPLETED)
                                         ->exists();
                
                $depositAmount = Transaction::where('user_id', $referred->id)
                                            ->where('type', Transaction::TYPE_DEPOSIT)
                                            ->where('status', Transaction::STATUS_COMPLETED)
                                            ->sum('amount');

                $referralDetails[] = [
                    'name' => $referred->name,
                    'email' => $referred->email,
                    'phone' => $referred->phone,
                    'has_deposit' => $hasDeposit,
                    'deposit_amount' => $depositAmount,
                    'joined_at' => $referred->created_at,
                ];

                if ($hasDeposit) {
                    $allDepositingReferrals[] = $referred->id;
                }
            }

            // Get claimed tasks to know which have been completed
            $claimedTaskIds = UserTask::where('user_id', $user->id)
                ->where('status', 'claimed')
                ->pluck('task_id')
                ->toArray();

            // Get the highest claimed task sort_order
            $highestClaimedSortOrder = 0;
            if (!empty($claimedTaskIds)) {
                $highestClaimedSortOrder = Task::whereIn('id', $claimedTaskIds)
                    ->max('sort_order') ?? 0;
            }

            $taskProgress = [];
            $totalProgressReferrals = count($allDepositingReferrals);

            foreach ($tasks as $task) {
                $isClaimed = in_array($task->id, $claimedTaskIds);
                
                // Determine the progress count for this task
                if ($isClaimed) {
                    // If already claimed, show full progress
                    $progressCount = $task->target_count;
                } else {
                    // Get the previous task in the sequence
                    $prevTask = Task::where('sort_order', '<', $task->sort_order)
                        ->where('is_active', true)
                        ->orderBy('sort_order', 'desc')
                        ->first();

                    // Check if previous task is claimed
                    $isPrevClaimed = false;
                    if ($prevTask) {
                        $isPrevClaimed = UserTask::where('user_id', $user->id)
                            ->where('task_id', $prevTask->id)
                            ->where('status', 'claimed')
                            ->exists();
                    }

                    // For the first task or if previous is claimed, use all referrals
                    // But only count referrals that haven't been used for previous claimed tasks
                    if (!$prevTask || $isPrevClaimed) {
                        // If previous task is claimed, start from 0 for this task
                        // But we need to count only new referrals since the previous claim
                        $claimedReferrals = $this->getClaimedReferralCount($user->id, $task->sort_order);
                        
                        // For tasks after the first, we count from 0
                        // But for tasks like "Invite 30 Persons" we count all referrals
                        if ($task->sort_order > 2) {
                            // For higher level tasks (sort_order > 2), count all referrals
                            $progressCount = min($totalProgressReferrals, $task->target_count);
                        } else {
                            // For sequential tasks, count only new referrals
                            // If no previous claimed task, count all
                            if ($highestClaimedSortOrder == 0) {
                                $progressCount = min($totalProgressReferrals, $task->target_count);
                            } else {
                                // Count only referrals after the last claimed task
                                $newReferrals = $this->getReferralsAfterLastClaim($user->id, $task->sort_order);
                                $progressCount = min($newReferrals, $task->target_count);
                            }
                        }
                    } else {
                        // Previous task not claimed, so this task gets 0 progress
                        $progressCount = 0;
                    }
                }

                $isCompleted = $progressCount >= $task->target_count;

                // For claimed tasks, mark as completed
                if ($isClaimed) {
                    $isCompleted = true;
                    $progressCount = $task->target_count;
                }

                $userTask = UserTask::where('user_id', $user->id)
                                   ->where('task_id', $task->id)
                                   ->first();
                
                $taskProgress[$task->id] = [
                    'task' => $task,
                    'is_completed' => $isCompleted,
                    'is_claimed' => $isClaimed,
                    'can_claim' => $isCompleted && !$isClaimed,
                    'progress' => min($progressCount, $task->target_count),
                    'target' => $task->target_count,
                    'depositing_referrals' => $totalProgressReferrals,
                    'user_task' => $userTask,
                ];
            }

            return response()->json([
                'tasks' => $taskProgress,
                'referral_count' => $totalProgressReferrals,
                'referral_details' => $referralDetails,
                'total_referred' => $referredUsers->count(),
                'highest_claimed_sort_order' => $highestClaimedSortOrder,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Task index error: ' . $e->getMessage());
            return response()->json([
                'tasks' => [],
                'referral_count' => 0,
                'referral_details' => [],
                'total_referred' => 0,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function claim(Request $request)
    {
        try {
            $request->validate([
                'task_id' => 'required|exists:tasks,id',
            ]);

            $user = Auth::user();
            $task = Task::findOrFail($request->task_id);
            
            // Get the progress count for this task
            $progressCount = $this->getTaskProgressCount($user->id, $task);

            if ($progressCount < $task->target_count) {
                return response()->json([
                    'success' => false,
                    'message' => 'You need ' . ($task->target_count - $progressCount) . ' more referrals with deposits to claim this reward.',
                ], 400);
            }

            $userTask = UserTask::where('user_id', $user->id)
                               ->where('task_id', $task->id)
                               ->first();

            if ($userTask && $userTask->status === 'claimed') {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already claimed this reward.',
                ], 400);
            }

            DB::beginTransaction();

            try {
                if (!$userTask) {
                    $userTask = UserTask::create([
                        'user_id' => $user->id,
                        'task_id' => $task->id,
                        'status' => 'pending',
                        'claimed_at' => null,
                        'progress' => $progressCount,
                    ]);
                }

                // Credit to EARNINGS
                $user->total_earnings += $task->reward_amount;
                $user->save();

                $userTask->status = 'claimed';
                $userTask->claimed_at = now();
                $userTask->save();

                // Store the claimed referrals count for this task
                $metadata = json_encode([
                    'task_id' => $task->id,
                    'claimed_referrals' => $progressCount,
                ]);

                Transaction::create([
                    'user_id' => $user->id,
                    'transaction_id' => 'TASK-' . strtoupper(Str::random(10)),
                    'type' => Transaction::TYPE_TASK_REWARD,
                    'status' => Transaction::STATUS_COMPLETED,
                    'amount' => $task->reward_amount,
                    'charge' => 0,
                    'net_amount' => $task->reward_amount,
                    'description' => 'Task reward: ' . $task->name,
                    'completed_at' => now(),
                    'metadata' => $metadata,
                ]);

                Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Task Reward Claimed! 🎉',
                    'message' => 'You claimed ₦' . number_format($task->reward_amount, 2) . ' for completing "' . $task->name . '".',
                    'type' => 'task_reward',
                    'is_read' => false,
                    'data' => json_encode([
                        'task_id' => $task->id,
                        'amount' => $task->reward_amount,
                    ]),
                ]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Reward claimed! ₦' . number_format($task->reward_amount, 2) . ' added to your earnings.',
                    'new_balance' => number_format($user->wallet_balance, 2),
                    'new_earnings' => number_format($user->total_earnings, 2),
                    'reward_amount' => number_format($task->reward_amount, 2),
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Task claim transaction failed: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Database error: ' . $e->getMessage(),
                ], 500);
            }
            
        } catch (\Exception $e) {
            Log::error('Task claim error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function claimAll()
    {
        try {
            $user = Auth::user();
            $tasks = Task::active()->ordered()->get();

            $claimed = 0;
            $totalAmount = 0;

            DB::beginTransaction();

            try {
                foreach ($tasks as $task) {
                    // Check if already claimed
                    $userTask = UserTask::where('user_id', $user->id)
                                       ->where('task_id', $task->id)
                                       ->first();

                    if ($userTask && $userTask->status === 'claimed') {
                        continue;
                    }

                    // Get progress count for this task
                    $progressCount = $this->getTaskProgressCount($user->id, $task);

                    if ($progressCount < $task->target_count) {
                        continue;
                    }

                    if (!$userTask) {
                        $userTask = UserTask::create([
                            'user_id' => $user->id,
                            'task_id' => $task->id,
                            'status' => 'pending',
                            'claimed_at' => null,
                            'progress' => $progressCount,
                        ]);
                    }

                    $user->total_earnings += $task->reward_amount;
                    $user->save();

                    $userTask->status = 'claimed';
                    $userTask->claimed_at = now();
                    $userTask->save();

                    Transaction::create([
                        'user_id' => $user->id,
                        'transaction_id' => 'TASK-' . strtoupper(Str::random(10)),
                        'type' => Transaction::TYPE_TASK_REWARD,
                        'status' => Transaction::STATUS_COMPLETED,
                        'amount' => $task->reward_amount,
                        'charge' => 0,
                        'net_amount' => $task->reward_amount,
                        'description' => 'Task reward: ' . $task->name,
                        'completed_at' => now(),
                        'metadata' => json_encode([
                            'task_id' => $task->id,
                            'claimed_referrals' => $progressCount,
                        ]),
                    ]);

                    $claimed++;
                    $totalAmount += $task->reward_amount;
                }

                if ($claimed === 0) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'No rewards available to claim.',
                    ], 400);
                }

                Notification::create([
                    'user_id' => $user->id,
                    'title' => 'All Rewards Claimed! 🎉',
                    'message' => 'You claimed ' . $claimed . ' rewards totaling ₦' . number_format($totalAmount, 2) . '.',
                    'type' => 'task_reward',
                    'is_read' => false,
                    'data' => json_encode([
                        'claimed_count' => $claimed,
                        'total_amount' => $totalAmount,
                    ]),
                ]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Claimed ' . $claimed . ' rewards totaling ₦' . number_format($totalAmount, 2) . '!',
                    'claimed_count' => $claimed,
                    'total_amount' => number_format($totalAmount, 2),
                    'new_balance' => number_format($user->wallet_balance, 2),
                    'new_earnings' => number_format($user->total_earnings, 2),
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Claim all transaction failed: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Database error: ' . $e->getMessage(),
                ], 500);
            }
            
        } catch (\Exception $e) {
            Log::error('Claim all error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get the progress count for a specific task
     */
    private function getTaskProgressCount($userId, $task)
    {
        // Get all depositing referrals
        $allDepositingReferrals = $this->getAllDepositingReferrals($userId);
        $totalReferrals = count($allDepositingReferrals);

        // Check if this task is already claimed
        $isClaimed = UserTask::where('user_id', $userId)
            ->where('task_id', $task->id)
            ->where('status', 'claimed')
            ->exists();

        if ($isClaimed) {
            return $task->target_count;
        }

        // For tasks with sort_order >= 3 (Invite 10 Persons, 30 Persons, etc.)
        // Use total referrals
        if ($task->sort_order >= 3) {
            return min($totalReferrals, $task->target_count);
        }

        // For sequential tasks (Invite 2 Persons, Invite 5 Persons)
        // Check previous task
        $prevTask = Task::where('sort_order', '<', $task->sort_order)
            ->where('is_active', true)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($prevTask) {
            $prevTaskClaimed = UserTask::where('user_id', $userId)
                ->where('task_id', $prevTask->id)
                ->where('status', 'claimed')
                ->exists();

            if (!$prevTaskClaimed) {
                // Previous task not claimed, so progress is 0
                return 0;
            }
        }

        // Count only new referrals since the last claimed task
        $claimedReferrals = $this->getClaimedReferralCount($userId, $task->sort_order);
        $newReferrals = $totalReferrals - $claimedReferrals;

        return min(max(0, $newReferrals), $task->target_count);
    }

    /**
     * Get all depositing referrals for a user
     */
    private function getAllDepositingReferrals($userId)
    {
        $referredUsers = User::where('referrer_id', $userId)->get();
        $depositingReferrals = [];

        foreach ($referredUsers as $referred) {
            $hasDeposit = Transaction::where('user_id', $referred->id)
                ->where('type', Transaction::TYPE_DEPOSIT)
                ->where('status', Transaction::STATUS_COMPLETED)
                ->exists();

            if ($hasDeposit) {
                $depositingReferrals[] = $referred->id;
            }
        }

        return $depositingReferrals;
    }

    /**
     * Get the count of referrals already used for claimed tasks
     */
    private function getClaimedReferralCount($userId, $currentSortOrder)
    {
        // Get all claimed tasks before this one
        $claimedTasks = Task::where('sort_order', '<', $currentSortOrder)
            ->where('is_active', true)
            ->pluck('id')
            ->toArray();

        if (empty($claimedTasks)) {
            return 0;
        }

        // Get all claimed user tasks
        $claimedUserTasks = UserTask::where('user_id', $userId)
            ->whereIn('task_id', $claimedTasks)
            ->where('status', 'claimed')
            ->get();

        // Sum up the progress from claimed tasks (which represents claimed referrals)
        $totalClaimed = 0;
        foreach ($claimedUserTasks as $userTask) {
            $task = Task::find($userTask->task_id);
            if ($task) {
                // For higher level tasks, we only count the target amount
                $totalClaimed += $task->target_count;
            }
        }

        return $totalClaimed;
    }

    /**
     * Get referrals after the last claimed task
     */
    private function getReferralsAfterLastClaim($userId, $currentSortOrder)
    {
        $allReferrals = $this->getAllDepositingReferrals($userId);
        $totalReferrals = count($allReferrals);
        
        $claimedReferrals = $this->getClaimedReferralCount($userId, $currentSortOrder);
        
        return max(0, $totalReferrals - $claimedReferrals);
    }

    private function getDepositingReferralsCount($userId)
    {
        try {
            $referredUsers = User::where('referrer_id', $userId)->get();
            $count = 0;
            
            foreach ($referredUsers as $referred) {
                $hasDeposit = Transaction::where('user_id', $referred->id)
                                         ->where('type', Transaction::TYPE_DEPOSIT)
                                         ->where('status', Transaction::STATUS_COMPLETED)
                                         ->exists();
                if ($hasDeposit) {
                    $count++;
                }
            }
            
            return $count;
            
        } catch (\Exception $e) {
            Log::error('getDepositingReferralsCount error: ' . $e->getMessage());
            return 0;
        }
    }
}