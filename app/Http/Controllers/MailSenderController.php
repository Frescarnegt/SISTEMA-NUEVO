<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Notification;
use App\Notifications\DatabaseBackupNotification;

class MailSenderController extends Controller
{
    public function backup($filename){
        Notification::route('mail', [
            'galtamirano@solucionesaltamirano.com',
        ])->notify(new DatabaseBackupNotification($filename));
    }

    public function download($filename){
        $path = storage_path("app/backups/{$filename}");
        if (file_exists($path)) {
            return response()->download($path);
        }
        abort(404);
    }
}
