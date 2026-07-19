<?php
// app/Console/Kernel.php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\UpdateDailyEarnings::class,
        \App\Console\Commands\ProcessInvestments::class,
        \App\Console\Commands\CheckInvestments::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Process daily earnings every minute (for real-time earning distribution)
        $schedule->command('investments:process')
            ->everyMinute()
            ->withoutOverlapping()
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/investments-cron.log'));

        // Update daily earnings summary (once per day at midnight)
        $schedule->command('earnings:update')
            ->dailyAt('00:00')
            ->appendOutputTo(storage_path('logs/earnings-update.log'));

        // Check and clean up investments (once per hour)
        $schedule->command('investments:check')
            ->hourly()
            ->appendOutputTo(storage_path('logs/investments-check.log'));

        // Clean up old notifications (weekly)
        $schedule->call(function () {
            \App\Models\Notification::where('created_at', '<', now()->subDays(30))->delete();
            \App\Models\Notification::where('created_at', '<', now()->subDays(7))->where('is_read', true)->delete();
        })->weekly()->appendOutputTo(storage_path('logs/cleanup.log'));

        // Clean up old logs (daily)
        $schedule->call(function () {
            $logPath = storage_path('logs/laravel.log');
            if (file_exists($logPath) && filesize($logPath) > 10485760) { // 10MB
                file_put_contents($logPath, '');
            }
        })->daily();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}