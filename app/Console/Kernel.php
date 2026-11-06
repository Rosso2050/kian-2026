<?php

namespace App\Console;

use App\Console\Commands\AnnualRenew;
use App\Console\Commands\AutoActivate;
use App\Console\Commands\ExpirePc;
use App\Console\Commands\ExpireProductPromotions;
use App\Console\Commands\ProcessSupportAutoReplies;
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
        ExpirePc::class,
        AutoActivate::class,
        AnnualRenew::class,
        ExpireProductPromotions::class,
        ProcessSupportAutoReplies::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
         $schedule->command('ExpirePc')->daily();
         $schedule->command('AutoActivate')->everyMinute()->withoutOverlapping();
         $schedule->command('promotions:expire')->everyMinute()->withoutOverlapping();
         $schedule->command('AnnualRenew')->twiceDaily();
         $schedule->command('support:process-auto-replies')->everyMinute()->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
