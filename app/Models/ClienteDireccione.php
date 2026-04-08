<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;

use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClienteDireccione extends Model implements HasMedia
{
    use InteractsWithMedia;
    use HasFactory;
    use SoftDeletes;


    public $table = 'cliente_direcciones';

    public $fillable = [
        'cliente_id',
        'nombre',
        'departamento',
        'municipio',
        'direccion',
        'principal',
        'lat',
        'long',
        'horarios',
    ];

    protected $casts = [
        'nombre' => 'string',
        'departamento' => 'string',
        'municipio' => 'string',
        'direccion' => 'string',
        'principal' => 'string',
        'lat' => 'decimal:4',
        'long' => 'decimal:4',
        'horarios' => 'json'
    ];

    public static array $rules = [
        'cliente_id' => 'required',
        'nombre' => 'nullable|string|max:250',
        'departamento' => 'required|string|max:100',
        'municipio' => 'required|string|max:100',
        'direccion' => 'required|string|max:100',
        'principal' => 'nullable|string|max:2',
        'lat' => 'nullable|numeric',
        'long' => 'nullable|numeric',
        'horarios' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function cliente(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Cliente::class, 'cliente_id');
    }
}
