<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\apps\EcommerceDashboard;

Route::get('dashboard', [EcommerceDashboard::class, 'index'])->name('dashboard');
Route::get('test', [AuthController::class, 'test'])->name('test');
Route::get('roles', [AuthController::class,'roles'])->name('roles');
Route::get('productos/precio-productos', [AuthController::class,'precioProductos'])->name('productos.precio');
Route::get('productos/pesaje-productos', [AuthController::class,'pesajeProductos'])->name('productos.producto-pesaje');
Route::get('delivery/entregas', [AuthController::class,'deliveryEntregas'])->name('delivery.entregas');
Route::get('admin/clientes/import', [AuthController::class,'clienteImport'])->name('clientes.import');
Route::post('admin/clientes/import-file', [AuthController::class,'clienteImportFile'])->name('clientes.import.file');
Route::get('admin/punto-venta', [AuthController::class,'cotizacionPuntoVenta'])->name('punto-venta');
Route::get('reportes/ventas-mes', [AuthController::class,'reportesVentasMes'])->name('reportes-ventas-mes');
Route::get('reportes/clientes', [AuthController::class,'reportesReporteClientes'])->name('reportes.clientes');
Route::get('reportes/productos', [AuthController::class,'reportesReporteProductos'])->name('reportes.productos');
Route::get('reportes/producto-clientes', [AuthController::class,'reportesProductoClientes'])->name('reportes.producto-clientes');