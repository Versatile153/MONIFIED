<?php
// app/Console/Commands/ProcessInvestments.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\InvestmentController;
use Carbon\Carbon;

class ProcessInvestments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'investments:process {--force : Force process all investments regardless of due date}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process daily earnings for all active investments (runs every minute)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('🔄 Processing daily earnings...');
        $this->info('📅 Started at: ' . Carbon::now()->format('Y-m-d H:i:s'));
        
        try {
            $controller = app()->make(InvestmentController::class);
            $result = $controller->processDailyEarnings();
            
            $data = $result->getData();
            
            if ($data->success) {
                $this->info('✅ Processing completed successfully!');
                $this->info('📊 Processed: ' . ($data->processed ?? 0) . ' investments');
                $this->info('💰 Total Earned: ₦' . number_format($data->total_earned ?? 0, 2));
                
                if (!empty($data->errors)) {
                    $this->warn('⚠️ Errors encountered:');
                    foreach ($data->errors as $error) {
                        $this->warn('  - ' . $error);
                    }
                }
            } else {
                $this->error('❌ Processing failed: ' . ($data->message ?? 'Unknown error'));
            }
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
        }
        
        $this->info('📅 Completed at: ' . Carbon::now()->format('Y-m-d H:i:s'));
        
        return 0;
    }
}