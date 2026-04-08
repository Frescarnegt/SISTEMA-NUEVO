<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string $precio
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CotizacionAdicionalDetalle> $cotizacionAdicionalDetalles
 * @property-read int|null $cotizacion_adicional_detalles_count
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder|AdicionalProducto newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AdicionalProducto newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AdicionalProducto onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|AdicionalProducto query()
 * @method static \Illuminate\Database\Eloquent\Builder|AdicionalProducto whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdicionalProducto whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdicionalProducto whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdicionalProducto whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdicionalProducto wherePrecio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdicionalProducto whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AdicionalProducto withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|AdicionalProducto withoutTrashed()
 */
	class AdicionalProducto extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $nit
 * @property string $password
 * @property string $password_fel
 * @property string|null $endpoint
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale query()
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale whereEndpoint($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale whereNit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale wherePasswordFel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|AgenciaVirtuale withoutTrashed()
 */
	class AgenciaVirtuale extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $cotizacione_id
 * @property int|null $venta_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Cotizacione|null $cotizacione
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Venta|null $venta
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta query()
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta whereCotizacioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta whereVentaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarCarniceroVenta withoutTrashed()
 */
	class AsignarCarniceroVenta extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $cotizacione_id
 * @property int|null $venta_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Cotizacione|null $cotizacione
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Venta|null $venta
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio query()
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio whereCotizacioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio whereVentaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|AsignarPilotoEnvio withoutTrashed()
 */
	class AsignarPilotoEnvio extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int|null $cliente_tipo_id
 * @property string $name
 * @property string|null $email
 * @property string|null $nit
 * @property string|null $dpi
 * @property string|null $nombre_a_facturar
 * @property string|null $nombre_receptor
 * @property int|null $user_id
 * @property string $limite_credito
 * @property int $dias_credito
 * @property int|null $facturas_permitidas
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ClienteDireccione> $clienteDirecciones
 * @property-read int|null $cliente_direcciones_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ClienteTelefono> $clienteTelefonos
 * @property-read int|null $cliente_telefonos_count
 * @property-read \App\Models\ClienteTipo|null $clienteTipo
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cotizacione> $cotizaciones
 * @property-read int|null $cotizaciones_count
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pago> $pagos
 * @property-read int|null $pagos_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ClienteProductoPrecio> $productoPrecios
 * @property-read int|null $producto_precios_count
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Venta> $ventas
 * @property-read int|null $ventas_count
 * @method static \Database\Factories\ClienteFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente query()
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereClienteTipoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereDiasCredito($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereDpi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereFacturasPermitidas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereLimiteCredito($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereNit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereNombreAFacturar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereNombreReceptor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Cliente withoutTrashed()
 */
	class Cliente extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $cliente_id
 * @property string $departamento
 * @property string $municipio
 * @property string $direccion
 * @property string|null $nombre
 * @property string|null $principal
 * @property string|null $lat
 * @property string|null $long
 * @property array|null $horarios
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Cliente $cliente
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Database\Factories\ClienteDireccioneFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione query()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione whereClienteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione whereDepartamento($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione whereDireccion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione whereHorarios($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione whereLat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione whereLong($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione whereMunicipio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione wherePrincipal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteDireccione withoutTrashed()
 */
	class ClienteDireccione extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $cliente_id
 * @property string $dia
 * @property string $hora
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Cliente $cliente
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario query()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario whereClienteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario whereDia($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario whereHora($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteHorario withoutTrashed()
 */
	class ClienteHorario extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $cliente_id
 * @property int $producto_id
 * @property string $price
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Cliente $cliente
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\Producto $producto
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio query()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio whereClienteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio whereProductoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteProductoPrecio withoutTrashed()
 */
	class ClienteProductoPrecio extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $cliente_id
 * @property string $numero
 * @property string|null $principal
 * @property string|null $whatsapp
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Cliente $cliente
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Database\Factories\ClienteTelefonoFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono query()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono whereClienteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono whereNumero($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono wherePrincipal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono whereWhatsapp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTelefono withoutTrashed()
 */
	class ClienteTelefono extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cliente> $clientes
 * @property-read int|null $clientes_count
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductoPrecio> $productoPrecios
 * @property-read int|null $producto_precios_count
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTipo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTipo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTipo onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTipo query()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTipo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTipo whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTipo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTipo whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTipo whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTipo withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ClienteTipo withoutTrashed()
 */
	class ClienteTipo extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $corte_categoria_id
 * @property string $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\CorteCategoria $corteCategoria
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Producto> $productos
 * @property-read int|null $productos_count
 * @method static \Illuminate\Database\Eloquent\Builder|Corte newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Corte newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Corte onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Corte query()
 * @method static \Illuminate\Database\Eloquent\Builder|Corte whereCorteCategoriaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Corte whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Corte whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Corte whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Corte whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Corte whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Corte whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Corte withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Corte withoutTrashed()
 */
	class Corte extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Corte> $cortes
 * @property-read int|null $cortes_count
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder|CorteCategoria newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CorteCategoria newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CorteCategoria onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CorteCategoria query()
 * @method static \Illuminate\Database\Eloquent\Builder|CorteCategoria whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorteCategoria whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorteCategoria whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorteCategoria whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorteCategoria whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CorteCategoria withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CorteCategoria withoutTrashed()
 */
	class CorteCategoria extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $cotizacione_id
 * @property int $adicional_producto_id
 * @property int $cantidad
 * @property string $precio
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\AdicionalProducto $adicionalProducto
 * @property-read \App\Models\Cotizacione $cotizacione
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle query()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle whereAdicionalProductoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle whereCantidad($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle whereCotizacioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle wherePrecio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionAdicionalDetalle withoutTrashed()
 */
	class CotizacionAdicionalDetalle extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $cotizacione_id
 * @property int $producto_id
 * @property string $precio
 * @property string $peso_solicitado
 * @property string|null $discount
 * @property string|null $peso_real
 * @property string $subtotal_solicitado
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CotizacionDetalleProduccione> $cotizacionDetalleProducciones
 * @property-read int|null $cotizacion_detalle_producciones_count
 * @property-read \App\Models\Cotizacione $cotizacione
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\Producto $producto
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle query()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle whereCotizacioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle whereDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle wherePesoReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle wherePesoSolicitado($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle wherePrecio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle whereProductoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle whereSubtotalSolicitado($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalle withoutTrashed()
 */
	class CotizacionDetalle extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $cotizacione_id
 * @property int $cotizacion_detalle_id
 * @property int $producto_produccione_id
 * @property string $peso
 * @property string $precio
 * @property string $subtotal
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\CotizacionDetalle $cotizacionDetalle
 * @property-read \App\Models\Cotizacione $cotizacione
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\ProductoProduccione $productoProduccione
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione query()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione whereCotizacionDetalleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione whereCotizacioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione wherePeso($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione wherePrecio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione whereProductoProduccioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione whereSubtotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CotizacionDetalleProduccione withoutTrashed()
 */
	class CotizacionDetalleProduccione extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $sede_id
 * @property int $user_id
 * @property int $cliente_id
 * @property int $venta_tipo_id
 * @property int $venta_statu_id
 * @property int|null $pago_tipo_id
 * @property string|null $direccion_entrega
 * @property int|null $direccion_id
 * @property int $dias_credito
 * @property string $total_solicitado
 * @property string|null $discount
 * @property string|null $total_real
 * @property string|null $comentarios
 * @property string $facturar
 * @property string|null $nit
 * @property string|null $nombre_a_facturar
 * @property string|null $nombre_receptor
 * @property string|null $url_fel
 * @property int|null $confirmacion_neolink
 * @property int|null $confirmacion_transferencia
 * @property string|null $despacho_en_local
 * @property string $manual
 * @property string|null $is_legacy
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string|null $day_delivery
 * @property string|null $hour_delivery
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property \Illuminate\Support\Carbon|null $day_delivery_at
 * @property \Illuminate\Support\Carbon|null $delivered_at
 * @property \Illuminate\Support\Carbon|null $invoiced_at
 * @property string|null $create_invoiced_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AsignarCarniceroVenta> $asignarCarniceroVentas
 * @property-read int|null $asignar_carnicero_ventas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AsignarPilotoEnvio> $asignarPilotoEnvios
 * @property-read int|null $asignar_piloto_envios_count
 * @property-read \App\Models\Cliente $cliente
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CotizacionAdicionalDetalle> $cotizacionAdicionalDetalles
 * @property-read int|null $cotizacion_adicional_detalles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CotizacionDetalleProduccione> $cotizacionDetalleProducciones
 * @property-read int|null $cotizacion_detalle_producciones_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CotizacionDetalle> $cotizacionDetalles
 * @property-read int|null $cotizacion_detalles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\FacturaElectronica> $facturaElectronicas
 * @property-read int|null $factura_electronicas_count
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\PagoTipo|null $pagoTipo
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pago> $pagos
 * @property-read int|null $pagos_count
 * @property-read \App\Models\Sede $sede
 * @property-read \App\Models\User $user
 * @property-read \App\Models\VentaStatu $ventaStatu
 * @property-read \App\Models\VentaTipo $ventaTipo
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Venta> $ventas
 * @property-read int|null $ventas_count
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione query()
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereClienteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereComentarios($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereConfirmacionNeolink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereConfirmacionTransferencia($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereCreateInvoicedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereDayDelivery($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereDayDeliveryAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereDeliveredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereDespachoEnLocal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereDiasCredito($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereDireccionEntrega($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereDireccionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereFacturar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereHourDelivery($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereInvoicedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereIsLegacy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereManual($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereNit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereNombreAFacturar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereNombreReceptor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione wherePagoTipoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereSedeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereTotalReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereTotalSolicitado($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereUrlFel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereVentaStatuId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione whereVentaTipoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Cotizacione withoutTrashed()
 */
	class Cotizacione extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Transaction> $transactions
 * @property-read int|null $transactions_count
 * @method static \Illuminate\Database\Eloquent\Builder|Customer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer query()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer withoutTrashed()
 */
	class Customer extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $cotizacione_id
 * @property int $sede_id
 * @property int $user_id
 * @property string|null $xml
 * @property string|null $numero_autorizacion
 * @property string|null $serie
 * @property string|null $numero
 * @property string|null $nit_receptor
 * @property string|null $nombre_receptor
 * @property string|null $fecha_emision
 * @property string|null $fecha_certificacion
 * @property string|null $numero_acceso
 * @property string|null $fase_id
 * @property string|null $uri_verificador_qr
 * @property string|null $direccion_receptor
 * @property string|null $url_fel
 * @property string|null $total
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Cotizacione $cotizacione
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\Sede $sede
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica query()
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereCotizacioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereDireccionReceptor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereFaseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereFechaCertificacion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereFechaEmision($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereNitReceptor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereNombreReceptor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereNumero($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereNumeroAcceso($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereNumeroAutorizacion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereSedeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereSerie($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereUriVerificadorQr($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereUrlFel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica whereXml($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|FacturaElectronica withoutTrashed()
 */
	class FacturaElectronica extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int|null $sede_id
 * @property int|null $punto_venta_id
 * @property int $user_id
 * @property string $description
 * @property string $modelo
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore query()
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore whereModelo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore wherePuntoVentaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore whereSedeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|LogErrore withoutTrashed()
 */
	class LogErrore extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MenuItem> $menuItems
 * @property-read int|null $menu_items_count
 * @method static \Illuminate\Database\Eloquent\Builder|MenuGroup newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuGroup newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuGroup onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuGroup query()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuGroup whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuGroup whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuGroup whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuGroup whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuGroup whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuGroup whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuGroup withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuGroup withoutTrashed()
 */
	class MenuGroup extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int|null $menu_group_id
 * @property int|null $menu_item_id
 * @property string $name
 * @property int $order
 * @property string|null $description
 * @property string|null $route
 * @property string $permission
 * @property string|null $icon
 * @property string|null $url
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, MenuItem> $menuChilds
 * @property-read int|null $menu_childs_count
 * @property-read \App\Models\MenuGroup|null $menuGroup
 * @property-read MenuItem|null $menuParent
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem whereMenuGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem whereMenuItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem wherePermission($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem whereRoute($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|MenuItem withoutTrashed()
 */
	class MenuItem extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $description
 * @property string|null $read
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Notification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification query()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification withoutTrashed()
 */
	class Notification extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $pago_tipo_id
 * @property int|null $venta_id
 * @property int|null $cotizacione_id
 * @property int $user_id
 * @property int $cliente_id
 * @property string $valor
 * @property string|null $is_legacy
 * @property int|null $confirmacion_neolink
 * @property int|null $confirmacion_transferencia
 * @property int|null $numero_cheque
 * @property string|null $nombre_banco
 * @property int|null $numero_retencion
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Cliente $cliente
 * @property-read \App\Models\Cotizacione|null $cotizacion
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\PagoTipo $pagoTipo
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Venta|null $venta
 * @method static \Illuminate\Database\Eloquent\Builder|Pago newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pago newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pago onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Pago query()
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereClienteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereConfirmacionNeolink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereConfirmacionTransferencia($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereCotizacioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereIsLegacy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereNombreBanco($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereNumeroCheque($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereNumeroRetencion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago wherePagoTipoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereValor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago whereVentaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pago withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Pago withoutTrashed()
 */
	class Pago extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name Efectivo
 * Tarjeta Credito/Debito POS
 * Cheque
 * Transferencia
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cotizacione> $cotizaciones
 * @property-read int|null $cotizaciones_count
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pago> $pagos
 * @property-read int|null $pagos_count
 * @method static \Illuminate\Database\Eloquent\Builder|PagoTipo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PagoTipo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PagoTipo onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|PagoTipo query()
 * @method static \Illuminate\Database\Eloquent\Builder|PagoTipo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PagoTipo whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PagoTipo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PagoTipo whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PagoTipo whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PagoTipo withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|PagoTipo withoutTrashed()
 */
	class PagoTipo extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string $description
 * @property string $guard_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Role> $roles
 * @property-read int|null $roles_count
 * @method static \Illuminate\Database\Eloquent\Builder|Permission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Permission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Permission query()
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereGuardName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereUpdatedAt($value)
 */
	class Permission extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $producto_presentacione_id
 * @property int $producto_empaque_id
 * @property string $desde_libras
 * @property string $hasta_libras
 * @property string|null $comentarios
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\ProductoEmpaque $productoEmpaque
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductoPrecio> $productoPrecios
 * @property-read int|null $producto_precios_count
 * @property-read \App\Models\ProductoPresentacione $productoPresentacione
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SedePrecioRegla> $sedePrecioReglas
 * @property-read int|null $sede_precio_reglas_count
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla query()
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla whereComentarios($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla whereDesdeLibras($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla whereHastaLibras($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla whereProductoEmpaqueId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla whereProductoPresentacioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|PrecioRegla withoutTrashed()
 */
	class PrecioRegla extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $corte_id
 * @property int $producto_empaque_id
 * @property int $producto_presentacione_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Corte $corte
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CotizacionDetalle> $cotizacionDetalles
 * @property-read int|null $cotizacion_detalles_count
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\ProductoEmpaque $productoEmpaque
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductoPrecio> $productoPrecios
 * @property-read int|null $producto_precios_count
 * @property-read \App\Models\ProductoPresentacione $productoPresentacione
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductoProduccione> $productoProducciones
 * @property-read int|null $producto_producciones_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VentaDetalle> $ventaDetalles
 * @property-read int|null $venta_detalles_count
 * @method static \Illuminate\Database\Eloquent\Builder|Producto newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Producto newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Producto onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Producto query()
 * @method static \Illuminate\Database\Eloquent\Builder|Producto whereCorteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Producto whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Producto whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Producto whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Producto whereProductoEmpaqueId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Producto whereProductoPresentacioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Producto whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Producto withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Producto withoutTrashed()
 */
	class Producto extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $producto_presentacione_id
 * @property string $name
 * @property string|null $abreviatura
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PrecioRegla> $precioReglas
 * @property-read int|null $precio_reglas_count
 * @property-read \App\Models\ProductoPresentacione $productoPresentacione
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Producto> $productos
 * @property-read int|null $productos_count
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque whereAbreviatura($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque whereProductoPresentacioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoEmpaque withoutTrashed()
 */
	class ProductoEmpaque extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $producto_id
 * @property int $precio_regla_id
 * @property string $precio
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\PrecioRegla $precioRegla
 * @property-read \App\Models\Producto $producto
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio wherePrecio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio wherePrecioReglaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio whereProductoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPrecio withoutTrashed()
 */
	class ProductoPrecio extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string|null $abreviatura
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PrecioRegla> $precioReglas
 * @property-read int|null $precio_reglas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductoEmpaque> $productoEmpaques
 * @property-read int|null $producto_empaques_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Producto> $productos
 * @property-read int|null $productos_count
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPresentacione newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPresentacione newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPresentacione onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPresentacione query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPresentacione whereAbreviatura($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPresentacione whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPresentacione whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPresentacione whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPresentacione whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPresentacione whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPresentacione withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoPresentacione withoutTrashed()
 */
	class ProductoPresentacione extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $producto_id
 * @property int $sede_id
 * @property string $codigo_barra 3 caracteres para el TPU
 *                 6 caracteres para la fecha
 *                 4 caracteres para el secuencial
 *                 4 para el peso
 *                 1 para el usuario empacador
 * @property string $plu
 * @property string $fecha
 * @property string $secuencial
 * @property string $peso
 * @property string $usuario_empacador
 * @property \Illuminate\Support\Carbon|null $vendido
 * @property \Illuminate\Support\Carbon|null $reservado
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CotizacionDetalleProduccione> $cotizacionDetalleProducciones
 * @property-read int|null $cotizacion_detalle_producciones_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CotizacionDetalle> $cotizacionDetalles
 * @property-read int|null $cotizacion_detalles_count
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\Producto $producto
 * @property-read \App\Models\Sede $sede
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TrasladoDetalle> $trasladoDetalles
 * @property-read int|null $traslado_detalles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VentaDetalle> $ventaDetalles
 * @property-read int|null $venta_detalles_count
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione whereCodigoBarra($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione whereFecha($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione wherePeso($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione wherePlu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione whereProductoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione whereReservado($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione whereSecuencial($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione whereSedeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione whereUsuarioEmpacador($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione whereVendido($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductoProduccione withoutTrashed()
 */
	class ProductoProduccione extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string $guard_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @method static \Illuminate\Database\Eloquent\Builder|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereGuardName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereUpdatedAt($value)
 */
	class Role extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string|null $name_comercial
 * @property int|null $numero_de_establecimiento_sat
 * @property string|null $departamento
 * @property string|null $municipio
 * @property string|null $direccion
 * @property string|null $lat
 * @property string|null $lon
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cotizacione> $cotizaciones
 * @property-read int|null $cotizaciones_count
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductoProduccione> $productoProducciones
 * @property-read int|null $producto_producciones_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SedePrecioRegla> $sedePrecioReglas
 * @property-read int|null $sede_precio_reglas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SedeTraslado> $sedeTraslado1s
 * @property-read int|null $sede_traslado1s_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SedeTraslado> $sedeTraslados
 * @property-read int|null $sede_traslados_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SedeUser> $users
 * @property-read int|null $users_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Venta> $ventas
 * @property-read int|null $ventas_count
 * @method static \Illuminate\Database\Eloquent\Builder|Sede newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Sede newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Sede onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Sede query()
 * @method static \Illuminate\Database\Eloquent\Builder|Sede whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sede whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sede whereDepartamento($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sede whereDireccion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sede whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sede whereLat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sede whereLon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sede whereMunicipio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sede whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sede whereNameComercial($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sede whereNumeroDeEstablecimientoSat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sede whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Sede withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Sede withoutTrashed()
 */
	class Sede extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $sede_traslado_id
 * @property int $producto_id
 * @property int|null $producto_produccione_id
 * @property string $peso
 * @property string|null $codigo_barra
 * @property string $tipo_ingreso MANUAL o CODIGO_BARRAS
 * @property string|null $comentario
 * @property \Illuminate\Support\Carbon|null $recibido
 * @property int|null $user_recibe_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\Producto $producto
 * @property-read \App\Models\ProductoProduccione|null $productoProduccione
 * @property-read \App\Models\SedeTraslado $sedeTraslado
 * @property-read \App\Models\User|null $userRecibe
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle query()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle whereCodigoBarra($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle whereComentario($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle wherePeso($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle whereProductoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle whereProductoProduccioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle whereRecibido($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle whereSedeTrasladoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle whereTipoIngreso($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle whereUserRecibeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeEnvioDetalle withoutTrashed()
 */
	class SedeEnvioDetalle extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $sede_id
 * @property int $precio_regla_id
 * @property string|null $desde_libras
 * @property string|null $hasta_libras
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\PrecioRegla $precioRegla
 * @property-read \App\Models\Sede $sede
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla query()
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla whereDesdeLibras($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla whereHastaLibras($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla wherePrecioReglaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla whereSedeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SedePrecioRegla withoutTrashed()
 */
	class SedePrecioRegla extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $sede_envia_id
 * @property int $sede_recibe_id
 * @property int $user_envia_id
 * @property int|null $user_recibe_id
 * @property int|null $user_repartidor_id
 * @property int|null $user_completa_id
 * @property \Illuminate\Support\Carbon $fecha
 * @property \Illuminate\Support\Carbon|null $fecha_completado
 * @property \Illuminate\Support\Carbon|null $fecha_enviado
 * @property \Illuminate\Support\Carbon|null $fecha_recibido
 * @property string $status En Sede Envia En Transito Entregada
 * @property string|null $comentario_envia
 * @property string|null $comentario_recibe
 * @property string|null $comentario_repartidor
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\Sede $sedeEnvia
 * @property-read \App\Models\Sede $sedeRecibe
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SedeTrasladoDetalle> $sedeTrasladoDetalles
 * @property-read int|null $sede_traslado_detalles_count
 * @property-read \App\Models\User|null $userCompleta
 * @property-read \App\Models\User $userEnvia
 * @property-read \App\Models\User|null $userRecibe
 * @property-read \App\Models\User|null $userRepartidor
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado query()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereComentarioEnvia($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereComentarioRecibe($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereComentarioRepartidor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereFecha($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereFechaCompletado($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereFechaEnviado($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereFechaRecibido($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereSedeEnviaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereSedeRecibeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereUserCompletaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereUserEnviaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereUserRecibeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado whereUserRepartidorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTraslado withoutTrashed()
 */
	class SedeTraslado extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $sede_traslado_id
 * @property int $producto_id
 * @property string $peso
 * @property string|null $peso_real
 * @property string|null $peso_recibido
 * @property \Illuminate\Support\Carbon $fecha
 * @property \Illuminate\Support\Carbon|null $fecha_completado
 * @property \Illuminate\Support\Carbon|null $fecha_enviado
 * @property \Illuminate\Support\Carbon|null $fecha_recibido
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\Producto $producto
 * @property-read \App\Models\SedeTraslado $sedeTraslado
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle query()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle whereFecha($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle whereFechaCompletado($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle whereFechaEnviado($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle whereFechaRecibido($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle wherePeso($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle wherePesoReal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle wherePesoRecibido($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle whereProductoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle whereSedeTrasladoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeTrasladoDetalle withoutTrashed()
 */
	class SedeTrasladoDetalle extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $sede_id
 * @property int $user_id
 * @property \Illuminate\Support\Carbon $fecha_inicio
 * @property \Illuminate\Support\Carbon|null $fecha_fin
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\Sede $sede
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser query()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser whereFechaFin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser whereFechaInicio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser whereSedeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SedeUser withoutTrashed()
 */
	class SedeUser extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property-read \App\Models\Customer|null $customer
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\TransactionType|null $transactionType
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|Transaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Transaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Transaction onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Transaction query()
 * @method static \Illuminate\Database\Eloquent\Builder|Transaction withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Transaction withoutTrashed()
 */
	class Transaction extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Transaction> $transactions
 * @property-read int|null $transactions_count
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionType onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionType query()
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionType withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionType withoutTrashed()
 */
	class TransactionType extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $sede_traslado_id
 * @property int|null $user_id si hay algun comentario se registra al user
 * @property int $producto_produccione_id
 * @property string|null $comentario
 * @property \Illuminate\Support\Carbon|null $recibido
 * @property string|null $repartidor_recibido
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\ProductoProduccione $productoProduccione
 * @property-read \App\Models\SedeTraslado $sedeTraslado
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle query()
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle whereComentario($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle whereProductoProduccioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle whereRecibido($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle whereRepartidorRecibido($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle whereSedeTrasladoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|TrasladoDetalle withoutTrashed()
 */
	class TrasladoDetalle extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property \Illuminate\Support\Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property int|null $current_team_id
 * @property string|null $profile_photo_path
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read string $profile_photo_url
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCurrentTeamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereProfilePhotoPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTwoFactorConfirmedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTwoFactorRecoveryCodes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTwoFactorSecret($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutTrashed()
 * @mixin \Eloquent
 * @property string $username
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AsignarCarniceroVenta> $asignarCarniceroVentas
 * @property-read int|null $asignar_carnicero_ventas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AsignarPilotoEnvio> $asignarPilotoEnvios
 * @property-read int|null $asignar_piloto_envios_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cliente> $cliente
 * @property-read int|null $cliente_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cotizacione> $cotizaciones
 * @property-read int|null $cotizaciones_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\FacturaElectronica> $facturas
 * @property-read int|null $facturas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\LogErrore> $logErrores
 * @property-read int|null $log_errores_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pago> $pagos
 * @property-read int|null $pagos_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SedeTraslado> $repartidor
 * @property-read int|null $repartidor_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SedeUser> $sedes
 * @property-read int|null $sedes_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SedeTraslado> $sedesEnvian
 * @property-read int|null $sedes_envian_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SedeTraslado> $sedesReciben
 * @property-read int|null $sedes_reciben_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TrasladoDetalle> $trasladoDetalles
 * @property-read int|null $traslado_detalles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Venta> $ventas
 * @property-read int|null $ventas_count
 * @method static \Illuminate\Database\Eloquent\Builder|User permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|User role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUsername($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutRole($roles, $guard = null)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $sede_id
 * @property int $user_id
 * @property int|null $cotizacione_id
 * @property int $venta_tipo_id
 * @property int|null $cliente_id
 * @property int $venta_statu_id
 * @property string $total
 * @property string|null $cometarios
 * @property string $facturar
 * @property int|null $confirmacion_neolink
 * @property int|null $confirmacion_transferencia
 * @property string $direccion_entrega
 * @property int $dias_credito
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AsignarCarniceroVenta> $asignarCarniceroVentas
 * @property-read int|null $asignar_carnicero_ventas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AsignarPilotoEnvio> $asignarPilotoEnvios
 * @property-read int|null $asignar_piloto_envios_count
 * @property-read \App\Models\Cliente|null $cliente
 * @property-read \App\Models\Cotizacione|null $cotizacione
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pago> $pagos
 * @property-read int|null $pagos_count
 * @property-read \App\Models\Sede $sede
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VentaDetalle> $ventaDetalles
 * @property-read int|null $venta_detalles_count
 * @property-read \App\Models\VentaStatu $ventaStatu
 * @property-read \App\Models\VentaTipo $ventaTipo
 * @method static \Illuminate\Database\Eloquent\Builder|Venta newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Venta newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Venta onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Venta query()
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereClienteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereCometarios($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereConfirmacionNeolink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereConfirmacionTransferencia($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereCotizacioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereDiasCredito($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereDireccionEntrega($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereFacturar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereSedeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereVentaStatuId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta whereVentaTipoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Venta withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Venta withoutTrashed()
 */
	class Venta extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $venta_id
 * @property int $producto_id
 * @property int $producto_produccione_id
 * @property string $precio
 * @property string $peso
 * @property string $subtotal
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\Producto $producto
 * @property-read \App\Models\ProductoProduccione $productoProduccione
 * @property-read \App\Models\Venta $venta
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle query()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle wherePeso($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle wherePrecio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle whereProductoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle whereProductoProduccioneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle whereSubtotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle whereVentaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaDetalle withoutTrashed()
 */
	class VentaDetalle extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string|null $comments
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cotizacione> $cotizaciones
 * @property-read int|null $cotizaciones_count
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Venta> $ventas
 * @property-read int|null $ventas_count
 * @method static \Illuminate\Database\Eloquent\Builder|VentaStatu newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaStatu newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaStatu onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaStatu query()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaStatu whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaStatu whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaStatu whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaStatu whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaStatu whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaStatu whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaStatu withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaStatu withoutTrashed()
 */
	class VentaStatu extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name Crédito o contado
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cotizacione> $cotizaciones
 * @property-read int|null $cotizaciones_count
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Venta> $ventas
 * @property-read int|null $ventas_count
 * @method static \Illuminate\Database\Eloquent\Builder|VentaTipo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaTipo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaTipo onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaTipo query()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaTipo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaTipo whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaTipo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaTipo whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaTipo whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|VentaTipo withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|VentaTipo withoutTrashed()
 */
	class VentaTipo extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

