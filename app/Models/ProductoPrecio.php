<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ProductoPrecio extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'producto_precios';

    public $fillable = [
        'producto_id',
        'precio_regla_id',
        'precio'
    ];

    protected $casts = [
        'precio' => 'decimal:2'
    ];

    public static array $rules = [
        'producto_id' => 'required',
        'precio_regla_id' => 'required',
        'precio' => 'required|numeric',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function precioRegla(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\PrecioRegla::class, 'precio_regla_id');
    }

    public function producto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Producto::class, 'producto_id');
    }
}
