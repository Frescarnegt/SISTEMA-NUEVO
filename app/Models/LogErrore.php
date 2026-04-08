<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class LogErrore extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'log_errores';

    public $fillable = [
        'sede_id',
        'punto_venta_id',
        'user_id',
        'description',
        'modelo'
    ];

    protected $casts = [
        'sede_id' => 'integer',
        'punto_venta_id' => 'integer',
        'description' => 'string',
        'modelo' => 'string'
    ];

    public static array $rules = [
        'sede_id' => 'nullable|integer',
        'punto_venta_id' => 'nullable|integer',
        'user_id' => 'required',
        'description' => 'required|string|max:1500',
        'modelo' => 'required|string|max:100',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
