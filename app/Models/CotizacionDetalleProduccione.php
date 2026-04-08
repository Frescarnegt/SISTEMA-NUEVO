<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class CotizacionDetalleProduccione extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'cotizacion_detalle_producciones';

    public $fillable = [
        'cotizacione_id',
        'cotizacion_detalle_id',
        'producto_produccione_id',
        'peso',
        'precio',
        'subtotal'
    ];

    protected $casts = [
        'peso' => 'decimal:2',
        'precio' => 'decimal:2',
        'subtotal' => 'decimal:2'
    ];

    public static array $rules = [
        'cotizacione_id' => 'required',
        'cotizacion_detalle_id' => 'required',
        'producto_produccione_id' => 'required',
        'peso' => 'required|numeric',
        'precio' => 'required|numeric',
        'subtotal' => 'required|numeric',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function cotizacione(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Cotizacione::class, 'cotizacione_id');
    }

    public function cotizacionDetalle(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\CotizacionDetalle::class, 'cotizacion_detalle_id');
    }

    public function productoProduccione(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\ProductoProduccione::class, 'producto_produccione_id');
    }
}
