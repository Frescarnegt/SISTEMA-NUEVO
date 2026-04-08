<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| Agencia Virtual API Routes
|--------------------------------------------------------------------------
|
| Rutas para la API de Agencia Virtual (Facturación Electrónica)
|
*/

Route::prefix('agencia-virtual')->group(function () {
    // Emitir documento tributario electrónico
    Route::post('/emitir-documento', [\App\Http\Controllers\Api\AgenciaVirtualController::class, 'emitirDocumento'])->name('api.agencia-virtual.emitir-documento');

    // Anular documento tributario electrónico
    Route::post('/anular-documento', [\App\Http\Controllers\Api\AgenciaVirtualController::class, 'anularDocumento'])->name('api.agencia-virtual.anular-documento');

    // Consultar nombre del receptor por NIT
    Route::get('/nombre-receptor/{nit}', [\App\Http\Controllers\Api\AgenciaVirtualController::class, 'nombreReceptor'])->name('api.agencia-virtual.nombre-receptor');

    // Consultar documentos DTE
    Route::get('/consultar-documento', [\App\Http\Controllers\Api\AgenciaVirtualController::class, 'consultarDocumento'])->name('api.agencia-virtual.consultar-documento');

    // Descargar PDF de documento
    Route::get('/descargar-pdf/{nitReceptor}/{numeroAutorizacion}', [\App\Http\Controllers\Api\AgenciaVirtualController::class, 'descargarPdf'])->name('api.agencia-virtual.descargar-pdf');
});
