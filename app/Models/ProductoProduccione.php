<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ProductoProduccione extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'producto_producciones';

    public $fillable = [
        'producto_id',
        'sede_id',
        'codigo_barra',
        'plu',
        'fecha',
        'secuencial',
        'peso',
        'usuario_empacador',
        'vendido',
        'reservado'
    ];

    protected $casts = [
        'sede_id' => 'integer',
        'codigo_barra' => 'string',
        'plu' => 'string',
        'fecha' => 'string',
        'secuencial' => 'string',
        'peso' => 'string',
        'usuario_empacador' => 'string',
        'vendido' => 'datetime',
        'reservado' => 'datetime'
    ];

    public static array $rules = [
        'producto_id' => 'required',
        'sede_id' => 'required|boolean',
        'codigo_barra' => 'required|string|max:18',
        'plu' => 'required|string|max:3',
        'fecha' => 'required|string|max:6',
        'secuencial' => 'required|string|max:4',
        'peso' => 'required|string|max:4',
        'usuario_empacador' => 'required|string|max:1',
        'vendido' => 'nullable',
        'reservado' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function producto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Producto::class, 'producto_id');
    }

    public function sede(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Sede::class, 'sede_id');
    }

    public function cotizacionDetalleProducciones(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\CotizacionDetalleProduccione::class, 'producto_produccione_id');
    }

    public function cotizacionDetalles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\CotizacionDetalle::class, 'producto_produccione_id');
    }

    public function trasladoDetalles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\TrasladoDetalle::class, 'producto_produccione_id');
    }

    public function ventaDetalles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\VentaDetalle::class, 'producto_produccione_id');
    }
}
