<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Cotizacione extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'cotizaciones';

    public $fillable = [
        'sede_id',
        'user_id',
        'cliente_id',
        'venta_tipo_id',
        'venta_statu_id',
        'pago_tipo_id',
        'direccion_entrega',
        'direccion_id',
        'dias_credito',
        'total_solicitado',
        'total_real',
        'comentarios',
        'facturar',
        'nit',
        'nombre_a_facturar',
        'nombre_receptor',
        'confirmacion_neolink',
        'confirmacion_transferencia',
        'despacho_en_local',
        'url_fel',
        'manual',
        'is_legacy',
        'day_delivery_at',
        'day_delivery',
        'hour_delivery',
        'completed_at',
        'delivered_at',
        'invoiced_at',
        'created_invoiced_at',
        'confirmated_at',
        'discount'
    ];

    protected $casts = [
        'sede_id' => 'integer',
        'direccion_entrega' => 'string',
        'direccion_id' => 'integer',
        'user_id' => 'integer',
        'dias_credito' => 'integer',
        'total_solicitado' => 'decimal:2',
        'total_real' => 'decimal:2',
        'comentarios' => 'string',
        'facturar' => 'string',
        'nit' => 'string',
        'nombre_a_facturar' => 'string',
        'nombre_receptor' => 'string',
        'url_fel' => 'string',
        'manual' => 'string',
        'despacho_en_local' => 'string',
        'is_legacy' => 'string',
        'day_delivery_at' => 'date',
        'day_delivery' => 'string',
        'hour_delivery' => 'string',
        'completed_at' => 'date',
        'delivered_at' => 'date',
        'invoiced_at' => 'date',
        'created_invoiced_at' => 'date',
        'confirmated_at' => 'date',
        'discount' => 'decimal:2'
    ];

    public static array $rules = [
        'sede_id' => 'required|integer',
        'user_id' => 'required',
        'cliente_id' => 'required',
        'venta_tipo_id' => 'required',
        'venta_statu_id' => 'required',
        'pago_tipo_id' => 'nullable|integer',
        'direccion_entrega' => 'required|string|max:250',
        'direccion_id' => 'nullable|integer',
        'dias_credito' => 'required|integer',
        'total_solicitado' => 'required|numeric',
        'total_real' => 'nullable|numeric',
        'comentarios' => 'nullable|string|max:250',
        'facturar' => 'required|string|max:2',
        'nit' => 'nullable|string|max:10',
        'nombre_a_facturar' => 'nullable|string|max:150',
        'nombre_receptor' => 'nullable|string|max:150',
        'url_fel' => 'nullable|string|max:400',
        'confirmacion_neolink' => 'nullable',
        'confirmacion_transferencia' => 'nullable',
        'manual' => 'required|string|max:2',
        'despacho_en_local' => 'nullable|string|max:2',
        'is_legacy' => 'nullable|string|max:2',
        'day_delivery_at' => 'nullable|date',
        'day_delivery' => 'nullable|string|max:50',
        'hour_delivery' => 'nullable',
        'completed_at' => 'nullable|date',
        'delivered_at' => 'nullable|date',
        'invoiced_at' => 'nullable|date',
        'created_invoiced_at' => 'nullable|date',
        'confirmated_at' => 'nullable|date',
        'discount' => 'nullable|decimal:2',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function cliente(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Cliente::class, 'cliente_id');
    }

    public function pagoTipo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\PagoTipo::class, 'pago_tipo_id');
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
        return $this->hasMany(\App\Models\AsignarCarniceroVenta::class, 'cotizacione_id');
    }

    public function asignarPilotoEnvios(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\AsignarPilotoEnvio::class, 'cotizacione_id');
    }

    public function cotizacionAdicionalDetalles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\CotizacionAdicionalDetalle::class, 'cotizacione_id');
    }

    public function cotizacionDetalleProducciones(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\CotizacionDetalleProduccione::class, 'cotizacione_id');
    }

    public function cotizacionDetalles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\CotizacionDetalle::class, 'cotizacione_id');
    }

    public function facturaElectronicas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\FacturaElectronica::class, 'cotizacione_id');
    }

    public function pagos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Pago::class, 'cotizacione_id');
    }

    public function ventas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Venta::class, 'cotizacione_id');
    }
}
