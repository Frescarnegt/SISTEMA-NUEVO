<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class VentaDetalle extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'venta_detalles';

    public $fillable = [
        'venta_id',
        'producto_id',
        'producto_produccione_id',
        'precio',
        'peso',
        'subtotal'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'peso' => 'decimal:2',
        'subtotal' => 'decimal:2'
    ];

    public static array $rules = [
        'venta_id' => 'required',
        'producto_id' => 'required',
        'producto_produccione_id' => 'required',
        'precio' => 'required|numeric',
        'peso' => 'required|numeric',
        'subtotal' => 'required|numeric',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function producto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Producto::class, 'producto_id');
    }

    public function productoProduccione(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\ProductoProduccione::class, 'producto_produccione_id');
    }

    public function venta(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Venta::class, 'venta_id');
    }
}
