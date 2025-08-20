<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
        // $schedule->command('backup:database')->everyThreeMinutes();
        $schedule->command('backup:database')->dailyAt('02:00');
        // $schedule->command('backup:database')->dailyAt('00:30');
        $schedule->command('renewal:notify')->dailyAt('01:00'); // Runs every day at 8 AM

        // $schedule->command('queue:work:daemon')->everyThirtyMinutes()->withoutOverlapping();

    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
