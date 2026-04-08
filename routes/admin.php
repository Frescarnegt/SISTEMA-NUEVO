<?php
use Illuminate\Support\Facades\Route;

Route::get('cotizaciones/comanda/{cotizacione}', [App\Http\Controllers\CotizacioneController::class, 'comanda_pdf'])->name('cotizaciones.comanda.pdf');
Route::get('cotizaciones/envio/{cotizacione}', [App\Http\Controllers\CotizacioneController::class, 'envio_pdf'])->name('cotizaciones.envio.pdf');
Route::get('cotizaciones/completar/{cotizacion_id}', [App\Http\Controllers\CotizacioneController::class,'cotizacionCompletar'])->name('cotizaciones.completar');
Route::get('/ventas/venta-nueva', [App\Http\Controllers\CotizacioneController::class,'ventaNueva'])->name('venta-nueva');

Route::get('pagos/pagos-pendientes/', [App\Http\Controllers\PagoController::class,'pagosPendientes'])->name('pagos.pendientes');
Route::get('pagos/realizar-pago/{cotizacion_id}', [App\Http\Controllers\PagoController::class,'realizarPago'])->name('pagos.realizarPago');

Route::get('pagos/reporte-diario', [App\Http\Controllers\PagoController::class,'reporteDiario'])->name('pagos.reporteDiario');
Route::post('reporte/reporte-diario', [App\Http\Controllers\PagoController::class,'reporteDiarioPdf'])->name('reporte.reporteDiario.pdf');

Route::post('clientes/cotizaciones-pendientes', [App\Http\Controllers\ClienteController::class, 'cotizacionesPendientes'])->name('cotizaciones.pendientes.pdf');

Route::post('cotizaciones/pendientes', [App\Http\Controllers\ClienteController::class, 'todasCotizacionesPendientes'])->name('todas.cotizaciones.pendientes.pdf');

Route::post('cierre-diario', [App\Http\Controllers\ClienteController::class, 'cotizacionesPendientes'])->name('cotizaciones.pendientes.pdf');

Route::get('logErrores/truncate', [App\Http\Controllers\LogErroreController::class, 'truncateAll'])->name('logErrores.truncate');

Route::get('sedeTraslados/completar/{id}', [App\Http\Controllers\SedeTrasladoController::class, 'completar'])->name('sedeTraslados.completar');
Route::get('sedeTraslados/asignar-piloto/{id}', [App\Http\Controllers\SedeTrasladoController::class, 'asignarPiloto'])->name('sedeTraslados.asignarPiloto');
Route::get('sedeTraslados/recepciones', [App\Http\Controllers\SedeTrasladoController::class, 'recepciones'])->name('sedeTraslados.recepciones');
Route::get('sedeTraslados/recepcion/{id}', [App\Http\Controllers\SedeTrasladoController::class, 'recepcion'])->name('sedeTraslados.recepcion');
Route::get('sedeTraslados/delivery', [App\Http\Controllers\SedeTrasladoController::class, 'delivery'])->name('sedeTraslados.delivery');

Route::get('sedeTraslados/pdf/{id}/{titulo}', [App\Http\Controllers\SedeTrasladoController::class, 'pdf'])->name('sedeTraslados.pdf');

Route::resource('users', App\Http\Controllers\UserController::class);
Route::resource('logErrores', App\Http\Controllers\LogErroreController::class);
Route::resource('roles', App\Http\Controllers\RoleController::class);
Route::resource('permissions', App\Http\Controllers\PermissionController::class);
Route::resource('menuGroups', App\Http\Controllers\MenuGroupController::class);
Route::resource('menuItems', App\Http\Controllers\MenuItemController::class);
Route::resource('notifications', App\Http\Controllers\NotificationController::class);
Route::resource('sedes', App\Http\Controllers\SedeController::class);
Route::resource('sedeUsers', App\Http\Controllers\SedeUserController::class);
Route::resource('clienteTipos', App\Http\Controllers\ClienteTipoController::class);
Route::resource('clientes', App\Http\Controllers\ClienteController::class);
Route::resource('clienteDirecciones', App\Http\Controllers\ClienteDireccioneController::class);
Route::resource('clienteTelefonos', App\Http\Controllers\ClienteTelefonoController::class);
Route::resource('corteCategorias', App\Http\Controllers\CorteCategoriaController::class);
Route::resource('productoPresentaciones', App\Http\Controllers\ProductoPresentacioneController::class);
Route::resource('cortes', App\Http\Controllers\CorteController::class);
Route::resource('productoEmpaques', App\Http\Controllers\ProductoEmpaqueController::class);
Route::resource('ventaTipos', App\Http\Controllers\VentaTipoController::class);
Route::resource('sedeTraslados', App\Http\Controllers\SedeTrasladoController::class);
Route::resource('ventaStatus', App\Http\Controllers\VentaStatuController::class);
Route::resource('productos', App\Http\Controllers\ProductoController::class);
Route::resource('productoProducciones', App\Http\Controllers\ProductoProduccioneController::class);
Route::resource('cotizaciones', App\Http\Controllers\CotizacioneController::class);
Route::resource('cotizacionDetalles', App\Http\Controllers\CotizacionDetalleController::class);
Route::resource('trasladoDetalles', App\Http\Controllers\TrasladoDetalleController::class);
Route::resource('ventas', App\Http\Controllers\VentaController::class);
Route::resource('ventaDetalles', App\Http\Controllers\VentaDetalleController::class);
Route::resource('pagoTipos', App\Http\Controllers\PagoTipoController::class);
Route::resource('pagos', App\Http\Controllers\PagoController::class);
Route::resource('facturaElectronicas', App\Http\Controllers\FacturaElectronicaController::class);
Route::resource('precioReglas', App\Http\Controllers\PrecioReglaController::class);
Route::resource('productoPrecios', App\Http\Controllers\ProductoPrecioController::class);
Route::resource('sedePrecioReglas', App\Http\Controllers\SedePrecioReglaController::class);
Route::resource('cotizacionDetalleProducciones', App\Http\Controllers\CotizacionDetalleProduccioneController::class);
Route::resource('asignarPilotoEnvios', App\Http\Controllers\AsignarPilotoEnvioController::class);
Route::resource('clienteHorarios', App\Http\Controllers\ClienteHorarioController::class);
Route::resource('asignarCarniceroVentas', App\Http\Controllers\AsignarCarniceroVentaController::class);
Route::resource('agenciaVirtuales', App\Http\Controllers\AgenciaVirtualeController::class);
Route::resource('adicionalProductos', App\Http\Controllers\AdicionalProductoController::class);
Route::resource('cotizacionAdicionalDetalles', App\Http\Controllers\CotizacionAdicionalDetalleController::class);
Route::resource('clienteProductoPrecios', App\Http\Controllers\ClienteProductoPrecioController::class);
Route::resource('sedeTrasladoDetalles', App\Http\Controllers\SedeTrasladoDetalleController::class);