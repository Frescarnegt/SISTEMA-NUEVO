<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class LimpiarLogsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'limpiar:logs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Elimina todos los archivos de logs en storage/logs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $logsPath = storage_path('logs');

        // Verificar que la carpeta de logs existe
        if (!File::exists($logsPath)) {
            $this->error("La carpeta de logs no existe: {$logsPath}");
            return 1;
        }

        // Obtener todos los archivos de logs
        $logFiles = File::files($logsPath);

        if (empty($logFiles)) {
            $this->info('No hay archivos de logs para eliminar.');
            return 0;
        }

        // Mostrar información de los archivos que se van a eliminar
        $this->info('Archivos de logs encontrados:');
        foreach ($logFiles as $file) {
            $this->line("- {$file->getFilename()}");
        }

        // Pedir confirmación al usuario (solo si no está en modo no-interaction)
        if (!$this->option('no-interaction')) {
            if (!$this->confirm('¿Estás seguro de que quieres eliminar todos estos archivos de logs?')) {
                $this->info('Operación cancelada.');
                return 0;
            }
        } else {
            $this->warn('Ejecutando en modo automático: se eliminarán todos los archivos de logs sin confirmación adicional.');
        }

        $eliminados = 0;
        $errores = 0;

        // Eliminar cada archivo de log
        foreach ($logFiles as $file) {
            try {
                File::delete($file->getPathname());
                $this->line("✓ {$file->getFilename()} eliminado correctamente");
                $eliminados++;
            } catch (\Exception $e) {
                $this->error("✗ Error al eliminar {$file->getFilename()}: {$e->getMessage()}");
                $errores++;
            }
        }

        // Mostrar resumen de la operación
        $this->newLine();
        $this->info("Operación completada:");
        $this->line("Archivos eliminados: {$eliminados}");

        if ($errores > 0) {
            $this->error("Errores encontrados: {$errores}");
            return 1;
        }

        $this->info('Todos los archivos de logs han sido eliminados exitosamente.');
        return 0;
    }
}
