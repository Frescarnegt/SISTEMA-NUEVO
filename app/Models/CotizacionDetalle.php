<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class CotizacionDetalle extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'cotizacion_detalles';

    public $fillable = [
        'cotizacione_id',
        'producto_id',
        'precio',
        'peso_solicitado',
        'peso_real',
        'subtotal_solicitado',
        'discount'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'peso_solicitado' => 'decimal:2',
        'peso_real' => 'decimal:2',
        'subtotal_solicitado' => 'decimal:2',
        'discount' => 'decimal:2',
    ];

    public static array $rules = [
        'cotizacione_id' => 'required',
        'producto_id' => 'required',
        'precio' => 'required|numeric',
        'peso_solicitado' => 'required|numeric',
        'peso_real' => 'nullable|numeric',
        'subtotal_solicitado' => 'required|numeric',
        'discount' => 'nullable|decimal:2',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function cotizacione(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Cotizacione::class, 'cotizacione_id');
    }

    public function producto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Producto::class, 'producto_id')->withTrashed();
    }

    public function cotizacionDetalleProducciones(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\CotizacionDetalleProduccione::class, 'cotizacion_detalle_id');
    }
}
