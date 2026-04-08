<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class AgenciaVirtuale extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'agencia_virtuales';

    public $fillable = [
        'nit',
        'password',
        'password_fel',
        'endpoint',
    ];

    protected $casts = [
        'nit' => 'string',
        'password' => 'string',
        'password_fel' => 'string',
        'endpoint' => 'string',
    ];

    public static array $rules = [
        'nit' => 'required|string|max:9',
        'password' => 'required|string|max:45',
        'password_fel' => 'required|string|max:45',
        'endpoint' => 'nullable|string|max:255',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    
}
