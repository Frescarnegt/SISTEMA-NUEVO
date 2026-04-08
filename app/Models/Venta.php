<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Venta extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'ventas';

    public $fillable = [
        'sede_id',
        'user_id',
        'cotizacione_id',
        'venta_tipo_id',
        'cliente_id',
        'venta_statu_id',
        'total',
        'cometarios',
        'facturar',
        'confirmacion_neolink',
        'confirmacion_transferencia',
        'direccion_entrega',
        'dias_credito'

    ];

    protected $casts = [
        'sede_id' => 'integer',
        'user_id' => 'integer',
        'cotizacione_id' => 'integer',
        'venta_tipo_id' => 'integer',
        'cliente_id' => 'integer',
        'venta_statu_id' => 'integer',
        'total' => 'decimal:2',
        'cometarios' => 'string',
        'facturar' => 'string',
        'confirmacion_neolink' => 'integer',
        'confirmacion_transferencia' => 'integer',
        'direccion_entrega' => 'string',
        'dias_credito' => 'integer'
    ];

    public static array $rules = [
        'sede_id' => 'required|integer',
        'user_id' => 'required',
        'cotizacione_id' => 'nullable',
        'venta_tipo_id' => 'required',
        'cliente_id' => 'nullable',
        'venta_statu_id' => 'required',
        'total' => 'required|numeric',
        'cometarios' => 'nullable|string|max:600',
        'facturar' => 'required|string|max:2',
        'confirmacion_neolink' => 'nullable|integer',
        'confirmacion_transferencia' => 'nullable|integer',
        'direccion_entrega' => 'required|string|max:250',
        'dias_credito' => 'required|integer',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function cliente(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Cliente::class, 'cliente_id');
    }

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

    public function ventaStatu(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\VentaStatu::class, 'venta_statu_id');
    }

    public function ventaTipo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\VentaTipo::class, 'venta_tipo_id');
    }

    public function asignarCarniceroVentas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\AsignarCarniceroVenta::class, 'venta_id');
    }

    public function asignarPilotoEnvios(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\AsignarPilotoEnvio::class, 'venta_id');
    }

    public function facturas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Factura::class, 'venta_id');
    }

    public function pagos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Pago::class, 'venta_id');
    }

    public function ventaDetalles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\VentaDetalle::class, 'venta_id');
    }
}
