<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;

use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Model implements HasMedia
{
    use InteractsWithMedia;
    use HasFactory;
    use SoftDeletes;


    public $table = 'clientes';

    public $fillable = [
        'cliente_tipo_id',
        'name',
        'email',
        'nit',
        'dpi',
        'nombre_a_facturar',
        'nombre_receptor',
        'user_id',
        'limite_credito',
        'dias_credito',
        'facturas_permitidas',
        'cargo_adicional',
    ];

    protected $casts = [
        'name' => 'string',
        'email' => 'string',
        'nit' => 'string',
        'dpi' => 'string',
        'nombre_a_facturar' => 'string',
        'nombre_receptor' => 'string',
        'user_id' => 'integer',
        'limite_credito' => 'decimal:2',
        'dias_credito' => 'integer',
        'facturas_permitidas' => 'integer',
        'cargo_adicional' => 'decimal:2',
    ];

    public static array $rules = [
        'cliente_tipo_id' => 'nullable',
        'name' => 'nullable|string|max:250',
        'email' => 'nullable|string|max:250',
        'nit' => 'nullable|string|max:10',
        'dpi' => 'nullable|string|max:15',
        'nombre_a_facturar' => 'nullable|string|max:250',
        'nombre_receptor' => 'nullable|string|max:250',
        'user_id' => 'nullable|integer',
        'limite_credito' => 'nullable|numeric',
        'dias_credito' => 'nullable',
        'facturas_permitidas' => 'nullable',
        'cargo_adicional' => 'nullable|numeric|min:0',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function clienteTipo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\ClienteTipo::class, 'cliente_tipo_id');
    }

    public function clienteDirecciones(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\ClienteDireccione::class, 'cliente_id');
    }

    public function clienteTelefonos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\ClienteTelefono::class, 'cliente_id');
    }

    public function cotizaciones(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Cotizacione::class, 'cliente_id');
    }

    public function ventas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Venta::class, 'cliente_id');
    }

    public function pagos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Pago::class, 'cliente_id');
    }

    public function productoPrecios(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\ClienteProductoPrecio::class, 'cliente_id');
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(\App\Models\User::class, 'user_id');
    }
}
