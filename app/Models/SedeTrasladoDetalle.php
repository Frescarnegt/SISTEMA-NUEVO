<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SedeTrasladoDetalle extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'sede_traslado_detalles';

    public $fillable = [
        'sede_traslado_id',
        'producto_id',
        'peso',
        'peso_real',
        'peso_recibido',
        'fecha',
        'fecha_completado',
        'fecha_enviado',
        'fecha_recibido',
    ];

    protected $casts = [
        'peso' => 'decimal:2',
        'peso_real' => 'decimal:2',
        'peso_recibido' => 'decimal:2',
        'fecha' => 'datetime',
        'fecha_completado' => 'datetime',
        'fecha_enviado' => 'datetime',
        'fecha_recibido' => 'datetime'
    ];

    public static array $rules = [
        'sede_traslado_id' => 'required',
        'producto_id' => 'required',
        'peso' => 'required|numeric',
        'peso_real' => 'nullable|numeric',
        'peso_recibido' => 'nullable|numeric',
        'fecha' => 'required',
        'fecha_completado' => 'nullable',
        'fecha_enviado' => 'nullable',
        'fecha_recibido' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function producto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Producto::class, 'producto_id');
    }

    public function sedeTraslado(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\SedeTraslado::class, 'sede_traslado_id');
    }
}
