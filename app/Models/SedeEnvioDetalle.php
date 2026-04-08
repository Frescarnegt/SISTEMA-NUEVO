<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SedeEnvioDetalle extends Model implements HasMedia
{
    use InteractsWithMedia;
    use SoftDeletes;

    public $table = 'sede_envio_detalles';

    public $fillable = [
        'sede_traslado_id',
        'producto_id',
        'producto_produccione_id',
        'peso',
        'codigo_barra',
        'tipo_ingreso',
        'comentario',
        'recibido',
        'user_recibe_id'
    ];

    protected $casts = [
        'peso' => 'decimal:2',
        'codigo_barra' => 'string',
        'tipo_ingreso' => 'string',
        'comentario' => 'string',
        'recibido' => 'datetime'
    ];

    public static array $rules = [
        'sede_traslado_id' => 'required',
        'producto_id' => 'required',
        'producto_produccione_id' => 'nullable',
        'peso' => 'required|numeric|min:0',
        'codigo_barra' => 'nullable|string|max:50',
        'tipo_ingreso' => 'required|string|in:MANUAL,CODIGO_BARRAS',
        'comentario' => 'nullable|string',
        'recibido' => 'nullable',
        'user_recibe_id' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function sedeTraslado(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\SedeTraslado::class, 'sede_traslado_id');
    }

    public function producto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Producto::class, 'producto_id');
    }

    public function productoProduccione(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\ProductoProduccione::class, 'producto_produccione_id');
    }

    public function userRecibe(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_recibe_id');
    }
}