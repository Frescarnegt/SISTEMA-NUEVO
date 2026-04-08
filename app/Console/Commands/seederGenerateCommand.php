<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class seederGenerateCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seeder:generate {table}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Genera los seeder desde la tabla de la base de datos';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // si la variable de entorno URL tiene la palabra "local" no se puede ejecutar en producción
        if(strpos(env('URL'), 'local') === false) {
            $this->error('No se puede ejecutar en producción');
            return;
        }

        Artisan::call('iseed', [
            'tables'=> $this->argument('table'),
            '--force' => true
        ]);
    }
}
