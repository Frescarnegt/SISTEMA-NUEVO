<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Fel\AgenciaVirtual;
use App\Fel\AgenciaVirtualApi;
use Illuminate\Http\Request;
use App\Imports\ClientesImport;
use App\Models\AgenciaVirtuale;
use Maatwebsite\Excel\Facades\Excel;

class AuthController extends Controller
{

    public function __construct()
    {
        $this->middleware('can:productos.precio')->only(['precioProductos']);
        $this->middleware('can:productos.productoPesaje')->only(['pesajeProductos']);
        $this->middleware('can:delivery.entregas')->only(['deliveryEntregas']);
        $this->middleware('can:reportes.ventas-mes')->only(['reportesVentasMes']);
        $this->middleware('can:reportes.clientes')->only(['reportesReporteClientes']);
        $this->middleware('can:cotizaciones.punto-venta')->only(['cotizacionPuntoVenta']);
        $this->middleware('can:reportes.producto-clientes')->only(['reportesProductoClientes']);
        // $this->middleware('can:reportes.productos')->only(['reportesReporteProductos']);
    }

    public function test()
    {
        return view('authCustoms.test');
    }

    public function roles()
    {
        return view('authCustoms.roles');
    } 

    public function precioProductos()
    {
        return view('authCustoms.precio-productos');
    } 

    public function pesajeProductos()
    {
        return view('authCustoms.producto-pesaje');
    } 

    public function deliveryEntregas(){
        return view('authCustoms.delivery-entrega');
    } 

    public function clienteImport(){

        return view('authCustoms.cliente-import');
    }

    public function clienteImportFile(Request $request){

        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new ClientesImport, $request->file('file'));

        $clientes = Cliente::where('nit', '!=', 'CF')->where('nombre_receptor', null )->get();

        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;
        $agenciaVirtual =  new  AgenciaVirtualApi($nit, $pass, $passFel);

        foreach($clientes as $cliente){
            $nombre_receptor = $agenciaVirtual->nombreReceptor($cliente->nit);
            $cliente->update([
                'nombre_receptor' => $nombre_receptor
            ]);
        }

        return redirect()->route('clientes.import')
            ->with('success', 'Archivo importado correctamente.');
    }

    public function ventaNueva()
    {
        return view('authCustoms.venta-nueva');
    } 

    public function exportarCobrosDiarios(Request $request){

        
        return view('authCustoms.venta-nueva');
    } 

    public function reportesVentasMes()
    {
        return view('authCustoms.reportes-ventas-mes');
    } 

    public function cotizacionPuntoVenta()
    {
        return view('authCustoms.cotizacion-punto-venta');
    } 

    public function reportesReporteClientes()
    {
        return view('authCustoms.reportes-reporte-clientes');
    } 

    public function reportesReporteProductos()
    {
        return view('authCustoms.reportes-reporte-productos');
    } 

    public function reportesProductoClientes()
    {
        return view('authCustoms.reportes-producto-clientes');
    } 
}