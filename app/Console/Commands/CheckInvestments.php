<?php
// app/Console/Commands/CheckInvestments.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserInvestment;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckInvestments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'investments:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check all investments and perform maintenance tasks';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('🔍 Checking investments...');
        
        $this->checkExpiredInvestments();
        $this->checkExpiringInvestments();
        $this->checkStuckInvestments();
        
        $this->info('✅ Investment check completed!');
        
        return 0;
    }

    /**
     * Check and complete expired investments
     */
    private function checkExpiredInvestments()
    {
        $expired = UserInvestment::where('status', 'active')
            ->where('end_date', '<', Carbon::now())
            ->get();

        if ($expired->count() > 0) {
            $this->info('📌 Found ' . $expired->count() . ' expired investments');
            
            foreach ($expired as $investment) {
                $investment->status = 'completed';
                $investment->save();
                
                $this->info('   ✅ Completed investment #' . $investment->id);
                
                Notification::create([
                    'user_id' => $investment->user_id,
                    'title' => 'Investment Completed! 🎉',
                    'message' => 'Your investment has been automatically completed.',
                    'type' => 'investment_completed',
                    'is_read' => false,
                    'data' => json_encode(['investment_id' => $investment->id]),
                ]);
            }
        } else {
            $this->info('✅ No expired investments found');
        }
    }

    /**
     * Check and notify about expiring investments
     */
    private function checkExpiringInvestments()
    {
        $expiring = UserInvestment::where('status', 'active')
            ->where('end_date', '>', Carbon::now())
            ->where('end_date', '<=', Carbon::now()->addDays(7))
            ->get();

        if ($expiring->count() > 0) {
            $this->info('📌 Found ' . $expiring->count() . ' investments expiring soon');
            
            foreach ($expiring as $investment) {
                $daysRemaining = Carbon::now()->diffInDays($investment->end_date);
                
                Notification::create([
                    'user_id' => $investment->user_id,
                    'title' => 'Investment Expiring Soon ⏰',
                    'message' => 'Your investment will expire in ' . $daysRemaining . ' days.',
                    'type' => 'investment_expiring',
                    'is_read' => false,
                    'data' => json_encode([
                        'investment_id' => $investment->id,
                        'days_remaining' => $daysRemaining,
                    ]),
                ]);
                
                $this->info('   ⚠️ Investment #' . $investment->id . ' expires in ' . $daysRemaining . ' days');
            }
        } else {
            $this->info('✅ No investments expiring soon');
        }
    }

    /**
     * Check for stuck investments (no earnings for > 48 hours)
     */
    private function checkStuckInvestments()
    {
        $stuck = UserInvestment::where('status', 'active')
            ->where('last_earning_date', '<', Carbon::now()->subHours(48))
            ->get();

        if ($stuck->count() > 0) {
            $this->warn('⚠️ Found ' . $stuck->count() . ' potentially stuck investments');
            
            foreach ($stuck as $investment) {
                Log::warning('Investment may be stuck', [
                    'investment_id' => $investment->id,
                    'user_id' => $investment->user_id,
                    'last_earning_date' => $investment->last_earning_date,
                    'days_elapsed' => $investment->days_elapsed,
                    'duration_days' => $investment->duration_days,
                ]);
            }
        } else {
            $this->info('✅ No stuck investments found');
        }
    }
}