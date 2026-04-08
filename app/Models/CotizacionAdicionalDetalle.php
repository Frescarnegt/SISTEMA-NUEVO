<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class CotizacionAdicionalDetalle extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'cotizacion_adicional_detalles';

    public $fillable = [
        'cotizacione_id',
        'adicional_producto_id',
        'cantidad',
        'precio'
    ];

    protected $casts = [
        'precio' => 'decimal:2'
    ];

    public static array $rules = [
        'cotizacione_id' => 'required',
        'adicional_producto_id' => 'required',
        'cantidad' => 'required',
        'precio' => 'required|numeric',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function adicionalProducto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\AdicionalProducto::class, 'adicional_producto_id');
    }

    public function cotizacione(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Cotizacione::class, 'cotizacione_id');
    }
}
