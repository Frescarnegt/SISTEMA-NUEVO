<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Sede extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'sedes';

    public $fillable = [
        'name',
        'name_comercial',
        'numero_de_establecimiento_sat',
        'departamento',
        'municipio',
        'direccion',
        'lat',
        'lon',
        'usersSelected',
    ];

    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'name_comercial' => 'string',
        'numero_de_establecimiento_sat' => 'integer',
        'departamento' => 'string',
        'municipio' => 'string',
        'direccion' => 'string',
        'lat' => 'decimal:4',
        'lon' => 'decimal:4',
    ];

    public static array $rules = [
        'name' => 'required|string|max:70',
        'name_comercial' => 'nullable|string|max:70',
        'numero_de_establecimiento_sat' => 'nullable|integer',
        'departamento' => 'nullable|string|max:200',
        'municipio' => 'nullable|string|max:200',
        'direccion' => 'nullable|string|max:200',
        'lat' => 'nullable|numeric',
        'lon' => 'nullable|numeric',
        'usersSelected' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function cotizaciones(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Cotizacione::class, 'sede_id');
    }

    public function facturas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Factura::class, 'sede_id');
    }

    public function productoProducciones(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\ProductoProduccione::class, 'sede_id');
    }

    public function sedePrecioReglas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\SedePrecioRegla::class, 'sede_id');
    }

    public function sedeTraslados(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\SedeTraslado::class, 'sede_envia_id');
    }

    public function sedeTraslado1s(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\SedeTraslado::class, 'sede_recibe_id');
    }

    public function users(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\SedeUser::class, 'sede_id');
    }

    public function ventas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Venta::class, 'sede_id');
    }
}
