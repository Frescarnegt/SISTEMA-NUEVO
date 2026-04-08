<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ProductoPresentacione extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'producto_presentaciones';

    public $fillable = [
        'name',
        'abreviatura',
    ];

    protected $casts = [
        'name' => 'string',
        'abreviatura' => 'string',
    ];

    public static array $rules = [
        'name' => 'required|string|max:60',
        'abreviatura' => 'nullable|string|max:60',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function precioReglas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\PrecioRegla::class, 'producto_presentacione_id');
    }

    public function productoEmpaques(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\ProductoEmpaque::class, 'producto_presentacione_id');
    }

    public function productos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Producto::class, 'producto_presentacione_id');
    }
}
