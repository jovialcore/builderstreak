<?php

namespace App\Console;

use App\Jobs\ProcessFetchingTweetsJob;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;


class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {

            
        if (config('app.env') === 'prod') {

            $schedule->command('queue:restart')
            ->everyMinute()

            ->withoutOverlapping();

            $schedule->command('queue:work --stop-when-empty')
                ->everyMinute()

                ->withoutOverlapping();



        }


    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
