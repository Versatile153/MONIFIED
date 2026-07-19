<?php
// app/Console/Commands/UpdateDailyEarnings.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserInvestment;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateDailyEarnings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'earnings:update {--force : Force update even if not due}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update daily earnings for all active investments';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('🔄 Starting daily earnings update...');
        $this->info('📅 Started at: ' . Carbon::now()->format('Y-m-d H:i:s'));

        $force = $this->option('force');
        $processed = 0;
        $totalEarned = 0;
        $errors = [];

        try {
            // Get all active investments that are due for earning
            $investments = UserInvestment::where('status', 'active')
                ->where('days_elapsed', '<', DB::raw('duration_days'))
                ->where(function($query) {
                    $query->whereNull('last_earning_date')
                          ->orWhere('last_earning_date', '<=', Carbon::now()->subHours(24));
                })
                ->get();

            $this->info('📊 Found ' . $investments->count() . ' investments due for earnings');

            foreach ($investments as $investment) {
                try {
                    $user = $investment->user;
                    
                    if (!$user) {
                        $this->warn('⚠️ User not found for investment #' . $investment->id);
                        continue;
                    }

                    // Check if investment is still active
                    if (!$investment->isActive()) {
                        $investment->status = 'completed';
                        $investment->save();
                        $this->info('📌 Investment #' . $investment->id . ' marked as completed');
                        continue;
                    }

                    $dailyAmount = $investment->daily_return;

                    DB::beginTransaction();

                    // Credit user's wallet and earnings
                    $user->wallet_balance += $dailyAmount;
                    $user->investment_earnings += $dailyAmount;
                    $user->total_earnings += $dailyAmount;
                    $user->save();

                    // Update investment
                    $investment->total_earned += $dailyAmount;
                    $investment->days_elapsed += 1;
                    $investment->last_earning_date = Carbon::now();
                    $investment->save();

                    // Create transaction record
                    Transaction::create([
                        'user_id' => $user->id,
                        'transaction_id' => 'DAILY-' . strtoupper(uniqid()),
                        'type' => 'daily_earning',
                        'status' => 'completed',
                        'amount' => $dailyAmount,
                        'charge' => 0,
                        'net_amount' => $dailyAmount,
                        'description' => 'Daily earning from ' . ($investment->package->name ?? 'Investment #' . $investment->id),
                        'completed_at' => Carbon::now(),
                        'metadata' => json_encode([
                            'investment_id' => $investment->id,
                            'day' => $investment->days_elapsed,
                        ]),
                    ]);

                    $processed++;
                    $totalEarned += $dailyAmount;

                    $this->info('✅ Processed earning for user #' . $user->id . ' - ₦' . number_format($dailyAmount, 2));

                    // Check if investment is completed
                    if ($investment->days_elapsed >= $investment->duration_days) {
                        $investment->status = 'completed';
                        $investment->save();

                        Notification::create([
                            'user_id' => $user->id,
                            'title' => 'Investment Completed! 🎉',
                            'message' => 'Your ' . ($investment->package->name ?? 'Investment') . ' investment has been completed. Total earnings: ₦' . number_format($investment->total_earned, 2),
                            'type' => 'investment_completed',
                            'is_read' => false,
                            'data' => json_encode(['investment_id' => $investment->id]),
                        ]);

                        $this->info('🎯 Investment #' . $investment->id . ' completed!');
                    }

                    DB::commit();

                } catch (\Exception $e) {
                    DB::rollBack();
                    $errorMsg = 'Error processing investment #' . $investment->id . ': ' . $e->getMessage();
                    $this->error('❌ ' . $errorMsg);
                    $errors[] = $errorMsg;
                    Log::error($errorMsg);
                }
            }

            $this->info('📊 Summary:');
            $this->info('   ✅ Processed: ' . $processed . ' investments');
            $this->info('   💰 Total Earned: ₦' . number_format($totalEarned, 2));

            if (!empty($errors)) {
                $this->warn('⚠️ Errors encountered: ' . count($errors));
                foreach ($errors as $error) {
                    $this->warn('   - ' . $error);
                }
            }

            $this->info('📅 Completed at: ' . Carbon::now()->format('Y-m-d H:i:s'));
            $this->info('✅ Daily earnings update completed successfully!');

            return 0;

        } catch (\Exception $e) {
            $this->error('❌ Fatal error: ' . $e->getMessage());
            Log::error('Daily earnings update failed: ' . $e->getMessage());
            return 1;
        }
    }
}