<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Mail\BackupMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DatabaseBackupNotification;

class DatabaseBackUp extends Command
{
    protected $signature = 'database:backup';
    protected $description = 'Backup Data Base Daily';

    public function handle()
    {
        $filename = $this->createBackup();
        if($filename === self::FAILURE){
            return self::FAILURE;
        }
        $this->sendEmail($filename);
        return self::SUCCESS;
    }

    private function eliminarBackup(){
        $path = storage_path("app/backups/");
        $files = File::files($path);
        foreach ($files as $file) {
            File::delete($file);
        }
        $this->info("Backups eliminados.");
    }

    private function createBackup(){
        // Lee la conexión por defecto y sus credenciales desde config/.env
        $connection = config('database.default', 'mysql');
        $cfg = config("database.connections.$connection");

        $host     = $cfg['host']        ?? '127.0.0.1';
        $port     = (string)($cfg['port'] ?? 3306);
        $database = $cfg['database']    ?? '';
        $username = $cfg['username']    ?? '';
        $password = $cfg['password']    ?? '';
        $socket   = $cfg['unix_socket'] ?? null;

        if (empty($database) || empty($username)) {
            $this->error('Faltan variables de DB en .env (DB_DATABASE/DB_USERNAME).');
            return self::FAILURE;
        }

        // Ruta del binario mysqldump (opcional en .env). Si no, usa el que esté en el PATH
        $mysqldump = env('MYSQLDUMP_PATH', 'mysqldump');

        // Carpeta de destino dentro de storage (cámbiala a storage_path("app/public/backups")
        // si quieres que quede accesible por el symlink public/storage)
        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir);

        // Si no existe la carpeta la crea
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $appSlug  = preg_replace('/[^a-z0-9_]+/i', '_', config('app.name', 'laravel'));
        $filename = strtolower($appSlug) . '_' . Carbon::now()->format('Ymd_His') . '.sql';
        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;

        $this->eliminarBackup();

        // Construye el comando: si DB_PASSWORD está vacío NO agrega --password
        $parts = [
            escapeshellcmd($mysqldump),
            '--single-transaction',
            '--quick',
            '--routines',
            '--events',
            '--default-character-set=utf8mb4',
            '--skip-comments',
            '--hex-blob',
            '--quote-names',
            '--set-gtid-purged=OFF',
            '--no-tablespaces',     // útil para compatibilidad MariaDB/MySQL
            '-h' . escapeshellarg($host),
            '-P' . escapeshellarg($port),
            '-u' . escapeshellarg($username),
        ];

        if (!empty($socket)) {
            $parts[] = '--socket=' . escapeshellarg($socket);
        }
        if (!empty($password)) {
            // Importante: si hay contraseña la pasamos, si no, NO se agrega la opción
            $parts[] = '--password=' . escapeshellarg($password);
        }

        $parts[] = escapeshellarg($database);

        // Redirección a archivo (usar fromShellCommandline para soportar ">")
        $command = implode(' ', $parts) . ' > ' . escapeshellarg($fullPath);

        $this->info('Ejecutando backup...');
        $process = Process::fromShellCommandline($command);
        $process->setTimeout(600); // 10 min
        $process->run();

        if (!$process->isSuccessful()) {
            $this->error("mysqldump falló:\n" . $process->getErrorOutput());
            return self::FAILURE;
        }

        $this->info("Backup creado: $fullPath");

        return $filename;
    }

    private function sendEmail($filename){
        $this->info('Enviando email...');

        Notification::route('mail', [
            'galtamirano@solucionesaltamirano.com',
        ])->notify(new DatabaseBackupNotification($filename));
    }

}
