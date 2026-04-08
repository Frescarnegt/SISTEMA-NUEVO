<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SedeTraslado extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'sede_traslados';

    public $fillable = [
        'sede_envia_id',
        'sede_recibe_id',
        'user_envia_id',
        'user_recibe_id',
        'user_repartidor_id',
        'user_completa_id',
        'fecha',
        'fecha_completado',
        'fecha_enviado',
        'fecha_recibido',
        'status',
        'comentario_envia',
        'comentario_recibe',
        'comentario_repartidor',
    ];

    protected $casts = [
        'sede_envia_id' => 'integer',
        'sede_recibe_id' => 'integer',
        'user_envia_id' => 'integer',
        'user_recibe_id' => 'integer',
        'user_repartidor_id' => 'integer',
        'user_completa_id' => 'integer',
        'fecha' => 'datetime',
        'fecha_completado' => 'datetime',
        'fecha_enviado' => 'datetime',
        'fecha_recibido' => 'datetime',
        'status' => 'string',
        'comentario_envia' => 'string',
        'comentario_recibe' => 'string',
        'comentario_repartidor' => 'string',
    ];

    public static array $rules = [
        'sede_envia_id' => 'required|integer',
        'sede_recibe_id' => 'required|integer',
        'user_envia_id' => 'required|integer',
        'user_recibe_id' => 'nullable|integer',
        'user_repartidor_id' => 'nullable|integer',
        'user_completa_id' => 'nullable|integer',
        'fecha' => 'required|datetime',
        'fecha_completado' => 'nullable|datetime',
        'fecha_enviado' => 'nullable|datetime',
        'fecha_recibido' => 'nullable|datetime',
        'status' => 'required|string|max:45',
        'comentario_envia' => 'nullable|string|max:500',
        'comentario_recibe' => 'nullable|string|max:500',
        'comentario_repartidor' => 'nullable|string|max:500',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable',
    ];

    public function sedeEnvia(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Sede::class, 'sede_envia_id');
    }

    public function sedeRecibe(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Sede::class, 'sede_recibe_id');
    }

    public function userEnvia(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_envia_id');
    }

    public function userRecibe(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_recibe_id');
    }

    public function userRepartidor(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_repartidor_id');
    }

    public function userCompleta(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_completa_id');
    }

    public function sedeTrasladoDetalles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\SedeTrasladoDetalle::class, 'sede_traslado_id');
    }
    
}
