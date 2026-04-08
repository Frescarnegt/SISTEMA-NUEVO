<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class LimpiarCookiesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'limpiar:cookies';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Elimina las cookies de la SAT para evitar conflictos';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cachePath = base_path('app/Fel/Cache');

        if (!File::exists($cachePath)) {
            $this->warn("La ruta no existe: {$cachePath}");
            return self::SUCCESS;
        }

        // Borrar CARPETAS
        $dirs = File::directories($cachePath);
        if (empty($dirs)) {
            $this->line('No hay carpetas que borrar dentro de app/Fel/Cache.');
        } else {
            foreach ($dirs as $dir) {
                File::deleteDirectory($dir);
            }
        }
    }
}
