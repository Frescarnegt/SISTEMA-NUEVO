<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class FacturaElectronica extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'factura_electronicas';

    public $fillable = [
        'cotizacione_id',
        'sede_id',
        'user_id',
        'xml',
        'numero_autorizacion',
        'serie',
        'numero',
        'nit_receptor',
        'nombre_receptor',
        'fecha_emision',
        'fecha_certificacion',
        'numero_acceso',
        'fase_id',
        'uri_verificador_qr',
        'direccion_receptor',
        'url_fel',
        'total'
    ];

    protected $casts = [
        'sede_id' => 'integer',
        'xml' => 'string',
        'numero_autorizacion' => 'string',
        'serie' => 'string',
        'numero' => 'string',
        'nit_receptor' => 'string',
        'nombre_receptor' => 'string',
        'fecha_emision' => 'string',
        'fecha_certificacion' => 'string',
        'numero_acceso' => 'string',
        'fase_id' => 'string',
        'uri_verificador_qr' => 'string',
        'direccion_receptor' => 'string',
        'url_fel' => 'string',
        'total' => 'decimal:6'
    ];

    public static array $rules = [
        'cotizacione_id' => 'required',
        'sede_id' => 'required|boolean',
        'user_id' => 'required',
        'xml' => 'nullable|string',
        'numero_autorizacion' => 'nullable|string|max:200',
        'serie' => 'nullable|string|max:200',
        'numero' => 'nullable|string|max:200',
        'nit_receptor' => 'nullable|string|max:200',
        'nombre_receptor' => 'nullable|string|max:200',
        'fecha_emision' => 'nullable|string|max:200',
        'fecha_certificacion' => 'nullable|string|max:200',
        'numero_acceso' => 'nullable|string|max:200',
        'fase_id' => 'nullable|string|max:200',
        'uri_verificador_qr' => 'nullable|string|max:200',
        'direccion_receptor' => 'nullable|string|max:200',
        'url_fel' => 'nullable|string|max:200',
        'total' => 'nullable|numeric',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function cotizacione(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Cotizacione::class, 'cotizacione_id');
    }

    public function sede(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Sede::class, 'sede_id');
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
