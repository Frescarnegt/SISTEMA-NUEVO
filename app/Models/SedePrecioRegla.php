<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SedePrecioRegla extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'sede_precio_reglas';

    public $fillable = [
        'sede_id',
        'precio_regla_id',
        'desde_libras',
        'hasta_libras'
    ];

    protected $casts = [
        'sede_id' => 'integer',
        'desde_libras' => 'decimal:2',
        'hasta_libras' => 'decimal:2'
    ];

    public static array $rules = [
        'sede_id' => 'required|integer',
        'precio_regla_id' => 'required',
        'desde_libras' => 'nullable|numeric',
        'hasta_libras' => 'nullable|numeric',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function precioRegla(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\PrecioRegla::class, 'precio_regla_id');
    }

    public function sede(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Sede::class, 'sede_id');
    }
}
