<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class AdicionalProducto extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'adicional_productos';

    public $fillable = [
        'name',
        'precio'
    ];

    protected $casts = [
        'name' => 'string',
        'precio' => 'string'
    ];

    public static array $rules = [
        'name' => 'required|string|max:45',
        'precio' => 'required|string|max:45',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function cotizacionAdicionalDetalles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\CotizacionAdicionalDetalle::class, 'adicional_producto_id');
    }
}
