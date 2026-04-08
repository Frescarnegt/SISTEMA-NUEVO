<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Pago extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'pagos';

    public $fillable = [
        'user_id',
        'cliente_id',
        'pago_tipo_id',
        'venta_id',
        'cotizacione_id',
        'valor',
        'is_legacy',
        'confirmacion_neolink',
        'confirmacion_transferencia',
        'numero_cheque',
        'nombre_banco',
        'numero_retencion'
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'is_legacy' => 'string',
        'confirmacion_neolink' => 'integer',
        'confirmacion_transferencia' => 'integer',
        'numero_cheque' => 'integer',
        'nombre_banco' => 'string',
        'numero_retencion' => 'integer',
    ];

    public static array $rules = [
        'user_id' => 'required',
        'cliente_id' => 'required',
        'pago_tipo_id' => 'required',
        'venta_id' => 'nullable',
        'cotizacione_id' => 'nullable',
        'valor' => 'required|numeric',
        'is_legacy' => 'nullable|string|max:2',
        'confirmacion_neolink' => 'nullable|integer',
        'confirmacion_transferencia' => 'nullable|integer',
        'numero_cheque' => 'nullable|integer',
        'nombre_banco' => 'nullable|string',
        'numero_retencion' => 'nullable|integer',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function cliente(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Cliente::class, 'cliente_id');
    }

    public function cotizacion(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Cotizacione::class, 'cotizacione_id');
    }

    public function pagoTipo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\PagoTipo::class, 'pago_tipo_id');
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function venta(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Venta::class, 'venta_id');
    }
}
