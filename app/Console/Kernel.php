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
        // $schedule->command('verificar:nit-clientes')->dailyAt('20:00');
        $schedule->command('verificar:nit-clientes')->hourly();
        $schedule->command('limpiar:cookies')->hourly();
        $schedule->command('database:backup')->dailyAt('23:00');
        // $schedule->command('limpiar:logs --no-interaction')->dailyAt('06:00');
    }

    protected $commands = [
        'App\Console\Commands\DatabaseBackUp',
    ];

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
