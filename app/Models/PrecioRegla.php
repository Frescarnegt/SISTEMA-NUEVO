<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class PrecioRegla extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'precio_reglas';

    public $fillable = [
        'producto_empaque_id',
        'producto_presentacione_id',
        'desde_libras',
        'hasta_libras',
        'comentarios'
    ];

    protected $casts = [
        'desde_libras' => 'decimal:2',
        'hasta_libras' => 'decimal:2',
        'comentarios' => 'string'
    ];

    public static array $rules = [
        'producto_empaque_id' => 'required',
        'producto_presentacione_id' => 'required',
        'desde_libras' => 'required|numeric',
        'hasta_libras' => 'required|numeric',
        'comentarios' => 'nullable|string|max:200',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function productoEmpaque(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\ProductoEmpaque::class, 'producto_empaque_id');
    }

    public function productoPresentacione(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\ProductoPresentacione::class, 'producto_presentacione_id');
    }

    public function productoPrecios(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\ProductoPrecio::class, 'precio_regla_id');
    }

    public function sedePrecioReglas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\SedePrecioRegla::class, 'precio_regla_id');
    }
}
