<?php

namespace App\Http\Controllers;

use Cache;
use App\Models\Cliente;
use App\Models\LogErrore;
use Laracasts\Flash\Flash;
use App\Models\Cotizacione;
use Illuminate\Http\Request;
use App\Models\ClienteTelefono;
use App\Models\ClienteDireccione;
use Illuminate\Support\Facades\DB;
use Barryvdh\Snappy\Facades\SnappyPdf;
use App\Http\Controllers\AppBaseController;
use App\Http\Requests\CreateClienteRequest;
use App\Http\Requests\UpdateClienteRequest;

class ClienteController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:clientes.show')->only(['index', 'show']);
        $this->middleware('can:clientes.create')->only(['create', 'store']);
        $this->middleware('can:clientes.edit')->only(['edit', 'update']);
        $this->middleware('can:clientes.delete')->only('destroy');
    }

    /**
     * Display a listing of the Cliente.
     */
    public function index(Request $request)
    {
        return view('admin.clientes.index');
    }

    /**
     * Show the form for creating a new Cliente.
     */
    public function create()
    {

        return view('admin.clientes.create',[
            'cliente' => null
        ]);
    }

    /**
     * Store a newly created Cliente in storage.
     */
    public function store(CreateClienteRequest $request)
    {

        $input = $request->all();

        $input['nit'] = strtoupper(str_replace('-', '', $input['nit']));
        $input['nit'] = strtoupper(str_replace('/', '', $input['nit']));
        $input['nit'] = strtoupper(str_replace(' ', '', $input['nit']));
        $input['dpi'] = strtoupper(str_replace(' ', '', $input['dpi']));

        if($input['nit'] == null){
            $input['nit'] = 'CF';
        }

        if($input['nit'] == 'CF'){
            $input['nombre_a_facturar'] = 'CONSUMIDOR FINAL';
            $input['nombre_receptor'] = 'CONSUMIDOR FINAL';
        }
        else{
            $input['name'] = $input['nombre_receptor'];
            $input['nombre_a_facturar'] = $input['nombre_receptor'];
        }

        if($input['limite_credito'] == null){
            $input['limite_credito'] = 0;
        }
        
        if($input['dias_credito'] == null){
            $input['dias_credito'] = 0;
        }

        if(isset($input['facturas_permitidas'])){
            if($input['facturas_permitidas'] == null){
                $input['facturas_permitidas'] = 0;
            }
        }else{
            $input['facturas_permitidas'] = 0;
        }

        if (!isset($input['cargo_adicional']) || $input['cargo_adicional'] === null || $input['cargo_adicional'] === '') {
            $input['cargo_adicional'] = 0;
        }
        $input['cargo_adicional'] = max(0, (float) $input['cargo_adicional']) / 100;

        try {
            DB::beginTransaction();

            /** @var Cliente $cliente */
            $cliente = Cliente::create([
                'cliente_tipo_id' => $input['cliente_tipo_id'],
                'name' => $input['name'],
                'email' => $input['email'],
                'nit' => $input['nit'],
                'dpi' => $input['dpi'],
                'nombre_a_facturar' => $input['nombre_a_facturar'],
                'nombre_receptor' => $input['nombre_receptor'],
                'user_id' => $input['user_id'],
                'limite_credito' => $input['limite_credito'],
                'dias_credito' => $input['dias_credito'],
                'facturas_permitidas' => 0,
                'cargo_adicional' => $input['cargo_adicional'],
            ]);

            foreach ($input['direccion'] as $key => $dep) {
                ClienteDireccione::create([
                    'cliente_id' => $cliente->id,
                    'nombre' => $dep['nombre'],
                    'departamento' => $dep['departamento'],
                    'municipio' => $dep['municipio'],
                    'direccion' => $dep['direccion'] == null ? 'CIUDAD' : $dep['direccion'],
                    'lat' => $dep['lat'],
                    'long' => $dep['long'],
                    'principal' => $key == $input['direccion-principal'] ? 1 : 0,
                ]);
            }

            foreach($input['telefono'] as $key => $tel){

                if($tel['numero'] == null){
                    continue;
                }

                ClienteTelefono::create([
                    'cliente_id' => $cliente->id,
                    'numero' => $tel['numero'],
                    'principal' => $key == $input['telefono-principal'] ? 1 : 0,
                    'whatsapp' => $tel['whatsapp'] ?? null,
                ]);
            }

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cliente::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Cache::forget('clientes');

        Flash::success('Cliente saved successfully.');

        return redirect(route('clientes.index'));
    }

    /**
     * Display the specified Cliente.
     */
    public function show($id)
    {
        /** @var Cliente $cliente */
        $cliente = Cliente::with([
            'clienteDirecciones',
            'clienteTelefonos'
        ])->find($id);

        if (empty($cliente)) {
            Flash::error('Cliente not found');

            return redirect(route('clientes.index'));
        }

        return view('admin.clientes.show',[
            'cliente' => $cliente
        ]);
    }

    /**
     * Show the form for editing the specified Cliente.
     */
    public function edit($id)
    {

        /** @var Cliente $cliente */
        $cliente = Cliente::with([
            'clienteDirecciones',
            'clienteTelefonos',
        ])->find($id);

        

        if (empty($cliente)) {
            Flash::error('Cliente not found');

            return redirect(route('clientes.index'));
        }

        return view('admin.clientes.edit',[
            'cliente' => $cliente->toArray()
        ]);
    }

    /**
     * Update the specified Cliente in storage.
     */
    public function update($id, UpdateClienteRequest $request)
    {

        $input = $request->all();

        $input['nit'] = strtoupper(str_replace('-', '', $input['nit']));
        $input['nit'] = strtoupper(str_replace('/', '', $input['nit']));
        $input['nit'] = strtoupper(str_replace(' ', '', $input['nit']));
        $input['dpi'] = strtoupper(str_replace(' ', '', $input['dpi']));

        if($input['nit'] == 'CF'){
            $input['nombre_a_facturar'] = 'CONSUMIDOR FINAL';
            $input['nombre_receptor'] = 'CONSUMIDOR FINAL';
        }

        if (!isset($input['cargo_adicional']) || $input['cargo_adicional'] === null || $input['cargo_adicional'] === '') {
            $input['cargo_adicional'] = 0;
        }
        $input['cargo_adicional'] = max(0, (float) $input['cargo_adicional']) / 100;


        try {
            DB::beginTransaction();
            /** @var Cliente $cliente */
            $cliente = Cliente::find($id);
            
            if (empty($cliente)) {
                Flash::error('Cliente not found');
                return redirect(route('clientes.index'));
            }

            $cliente->fill($input);
            $cliente->save();

            foreach ($input['direccion'] as $key => $direccion) {
                if($direccion['id'] != null){
                    $registro = ClienteDireccione::find($direccion['id']);
                    
                    $registro->update([
                        'nombre' => $direccion['nombre'],
                        'departamento' => $direccion['departamento'],
                        'municipio' => $direccion['municipio'],
                        'direccion' => $direccion['direccion'] == null ? 'CIUDAD' : $direccion['direccion'],
                        'lat' => $direccion['lat'],
                        'long' => $direccion['long'],
                        'principal' => $key == $input['direccion-principal'] ? 1 : 0,
                    ]);
                }else{
                    ClienteDireccione::create([
                        'cliente_id' => $cliente->id,
                        'departamento' => $direccion['departamento'],
                        'municipio' => $direccion['municipio'],
                        'direccion' => $direccion['direccion'] == null ? 'CIUDAD' : $direccion['direccion'],
                        'lat' => $direccion['lat'],
                        'long' => $direccion['long'],
                        'principal' => $key == $input['direccion-principal'] ? 1 : 0,
                    ]);
                }
            }

            if(isset($input['telefono'])){
                foreach ($input['telefono'] as $key => $telefono) {
                    if($telefono['id'] != null){
    
                        if($telefono['numero'] == null){
                            continue;
                        }
    
                        $registro = ClienteTelefono::find($telefono['id']);
                        $registro->update([
                            'numero' => $telefono['numero'],
                            'principal' => $key == $input['telefono-principal'] ? 1 : 0,
                            'whatsapp' => $telefono['whatsapp'] ?? null,
                        ]);
                    }else{
    
                        if($telefono['numero'] == null){
                            continue;
                        }
    
                        ClienteTelefono::create([
                            'cliente_id' => $cliente->id,
                            'numero' => $telefono['numero'],
                            'principal' => $key == $input['telefono-principal'] ? 1 : 0,
                            'whatsapp' => $telefono['whatsapp'] ?? null,
                        ]);
                    }
                }
            }

            
        }catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cliente::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Cache::forget('clientes');

        Flash::success('Cliente updated successfully.');

        return redirect(route('clientes.index'));
    }

    /**
     * Remove the specified Cliente from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var Cliente $cliente */
            $cliente = Cliente::find($id);

            if (empty($cliente)) {
            Flash::error('Cliente not found');

            return redirect(route('clientes.index'));
        }

            $cliente->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cliente::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente deleted successfully.');

        return redirect(route('clientes.index'));
    }

    public function cotizacionesPendientes(Request  $request){

        $cotizaciones = $request->input('cotizaciones');
        $cliente_id = $request->input('cliente_id');
        $title = $request->input('title', 'COTIZACIONES PENDIENTES');
        $header = $request->input('header', 'COTIZACIONES PENDIENTES');

        $html = view('exports.PDF.cotizaciones_pendientes_pdf',[
            'cotizaciones' => $cotizaciones,
            'cliente_id' => $cliente_id,
            'title' => $title,
            'header' => $header
        ])->render();
        
        $filename = $title.'.pdf';

        $pdf = SnappyPdf::loadHtml($html)
        ->setOption('enable-local-file-access', true)
        ->setOption('page-width', 279)       // Tamaño de la página: ancho en mm
        ->setOption('page-height', 216)      // Tamaño de la página: alto en mm
        ->setOption('encoding', 'UTF-8')
        ->setOption('margin-bottom', 1)
        ->setOption('margin-top', 5)
        ->setOption('margin-right', 10)
        ->setOption('margin-left', 18)
        ;

        return $pdf->inline($filename);
    }

    public function todasCotizacionesPendientes(Request  $request){

        $cotizaciones = $request->input('cotizaciones');
        $title = $request->input('title');
        $title = $title ?? 'CUENTAS POR COBRAR';

        $guardar = $request->input('guardar') ?? false;

        $html = view('exports.PDF.todas_cotizaciones_pendientes_pdf',[
            'cotizaciones' => $cotizaciones,
            'title' => $title
        ])->render();

        $pdf = SnappyPdf::loadHtml($html)
        ->setOption('enable-local-file-access', true)
        ->setOption('page-width', 279)       // Tamaño de la página: ancho en mm
        ->setOption('page-height', 216)      // Tamaño de la página: alto en mm
        ->setOption('encoding', 'UTF-8')
        ->setOption('margin-bottom', 10)
        ->setOption('margin-top', 10)
        ->setOption('margin-right', 10)
        ->setOption('margin-left', 10)
        ;

        if($guardar){
            //dia/mes/año
            $fecha = date('d-m-Y');
            // devolver la url 

            $path = public_path('pdf/cuentas_por_cobrar/'.$title.'_'.$fecha.'.pdf');

            $pdf->save($path);
            $url = str_replace('\\', '/', $path);

            // almacenar el pdf

            return response()->json(['success' => true, 'message' => 'PDF guardado correctamente', 'url' => $url]);

        }else{
            return $pdf->inline($title.'.pdf');
        }

    }
}
