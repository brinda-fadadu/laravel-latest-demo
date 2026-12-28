<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\SyncShopProductCategories;
use App\Console\Commands\UpdateShopProductCategoryCount;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        SyncShopProductCategories::class,
        UpdateShopProductCategoryCount::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('queue:work --stop-when-empty --queue=emails,default')
            ->everyMinute()
            ->withoutOverlapping();
        $schedule->command('shippo:delivery-services')->weekly()->sundays()->at('00:00');
        $schedule->command('order:send-shipping-label-notifications')
            ->everyFifteenMinutes();
        $schedule->command('seller:balance-payment')
            ->weekly()
            ->timezone('America/Chicago');

        $schedule->command('seller:refresh-token')
            ->weekly()
            ->mondays()
            ->timezone('America/Chicago');

        $schedule->command('generate-site-map')
            ->twiceDaily(1, 13)
            ->timezone('America/Chicago');

        $schedule->command('seller:email-invoice')
            ->weekly()
            ->saturdays()
            ->timezone('America/Chicago');

        $schedule->command('activitylog:clean --force')
            ->daily()
            ->timezone('America/Chicago');

        $schedule->command('order-status-notification');
        $schedule->command('unread-messages')
            ->daily()
            ->timezone('America/Chicago');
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
