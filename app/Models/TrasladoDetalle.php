<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class TrasladoDetalle extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'traslado_detalles';

    public $fillable = [
        'sede_traslado_id',
        'user_id',
        'producto_produccione_id',
        'comentario',
        'recibido'
    ];

    protected $casts = [
        'comentario' => 'string',
        'recibido' => 'datetime'
    ];

    public static array $rules = [
        'sede_traslado_id' => 'required',
        'user_id' => 'nullable',
        'producto_produccione_id' => 'required',
        'comentario' => 'nullable|string|max:250',
        'recibido' => 'required',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function productoProduccione(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\ProductoProduccione::class, 'producto_produccione_id');
    }

    public function sedeTraslado(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\SedeTraslado::class, 'sede_traslado_id');
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
