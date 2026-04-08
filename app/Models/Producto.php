<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Producto extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'productos';

    public $fillable = [
        'corte_id',
        'producto_empaque_id',
        'producto_presentacione_id',
    ];

    protected $casts = [
        
    ];

    public static array $rules = [
        'corte_id' => 'required',
        'producto_empaque_id' => 'required',
        'producto_presentacione_id' => 'required',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function corte(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Corte::class, 'corte_id')->withTrashed();
    }

    public function productoEmpaque(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\ProductoEmpaque::class, 'producto_empaque_id');
    }

    public function productoPresentacione(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\ProductoPresentacione::class, 'producto_presentacione_id');
    }

    public function cotizacionDetalles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\CotizacionDetalle::class, 'producto_id');
    }

    public function productoPrecios(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\ProductoPrecio::class, 'producto_id');
    }

    public function productoProducciones(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\ProductoProduccione::class, 'producto_id');
    }

    public function ventaDetalles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\VentaDetalle::class, 'producto_id');
    }
}
