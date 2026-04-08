<?php

namespace App\Http\Controllers;

use App\Models\LogErrore;
use Laracasts\Flash\Flash;;
use App\Models\SedeTraslado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\Snappy\Facades\SnappyPdf;
use App\Http\Controllers\AppBaseController;
use App\Http\Requests\CreateSedeTrasladoRequest;
use App\Http\Requests\UpdateSedeTrasladoRequest;

class SedeTrasladoController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:sedeTraslados.show')->only(['index', 'show']);
        $this->middleware('can:sedeTraslados.create')->only(['create', 'store', 'pdf']);
        $this->middleware('can:sedeTraslados.edit')->only(['edit', 'update']);
        $this->middleware('can:sedeTraslados.delete')->only('destroy');
        $this->middleware('can:sedeTraslados.completar')->only(['completar']);
        $this->middleware('can:sedeTraslados.delivery')->only(['asignarPiloto', 'delivery']);
        $this->middleware('can:sedeTraslados.recepcion')->only(['recepcion']);
    }

    /**
     * Display a listing of the SedeTraslado.
     */
    public function index(Request $request)
    {
        return view('admin.sede_traslados.index');
    }

    /**
     * Show the form for creating a new SedeTraslado.
     */
    public function create()
    {
        return view('admin.sede_traslados.create');
    }

    /**
     * Store a newly created SedeTraslado in storage.
     */
    public function store(CreateSedeTrasladoRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var SedeTraslado $sedeTraslado */
            $sedeTraslado = SedeTraslado::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => SedeTraslado::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede Traslado saved successfully.');

        return redirect(route('sedeTraslados.index'));
    }

    /**
     * Display the specified SedeTraslado.
     */
    public function show($id)
    {
        /** @var SedeTraslado $sedeTraslado */
        $sedeTraslado = SedeTraslado::find($id);

        if (empty($sedeTraslado)) {
            Flash::error('Sede Traslado not found');

            return redirect(route('sedeTraslados.index'));
        }

        return view('admin.sede_traslados.show')->with('sedeTraslado', $sedeTraslado);
    }

    /**
     * Show the form for editing the specified SedeTraslado.
     */
    public function edit($id)
    {
        /** @var SedeTraslado $sedeTraslado */
        $sedeTraslado = SedeTraslado::find($id);

        if (empty($sedeTraslado)) {
            Flash::error('Sede Traslado not found');

            return redirect(route('sedeTraslados.index'));
        }

        return view('admin.sede_traslados.edit')->with('sedeTraslado', $sedeTraslado);
    }

    /**
     * Update the specified SedeTraslado in storage.
     */
    public function update($id, UpdateSedeTrasladoRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var SedeTraslado $sedeTraslado */
            $sedeTraslado = SedeTraslado::find($id);

            if (empty($sedeTraslado)) {
            Flash::error('Sede Traslado not found');

            return redirect(route('sedeTraslados.index'));
        }

            $sedeTraslado->fill($request->all());
            $sedeTraslado->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => SedeTraslado::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede Traslado updated successfully.');

        return redirect(route('sedeTraslados.index'));
    }

    /**
     * Remove the specified SedeTraslado from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var SedeTraslado $sedeTraslado */
            $sedeTraslado = SedeTraslado::find($id);

            if (empty($sedeTraslado)) {
            Flash::error('Sede Traslado not found');

            return redirect(route('sedeTraslados.index'));
        }

            $sedeTraslado->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => SedeTraslado::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede Traslado deleted successfully.');

        return redirect(route('sedeTraslados.index'));
    }

    /**
     * Display the specified SedeTraslado.
     */
    public function completar($id){
        /** @var SedeTraslado $sedeTraslado */
        $sedeTraslado = SedeTraslado::where('id', $id)->where('fecha_completado', null)->first();

        if (empty($sedeTraslado)) {
            Flash::error('Sede Traslado not found');

            return redirect(route('sedeTraslados.index'));
        }

        return view('admin.sede_traslados.recepcion-completar')->with('sedeTraslado', $sedeTraslado);
    }

    /**
     * Display the specified SedeTraslado.
     */
    public function asignarPiloto($id){
        /** @var SedeTraslado $sedeTraslado */
        $sedeTraslado = SedeTraslado::where('id', $id)->where('fecha_enviado', null)->first();

        if (empty($sedeTraslado)) {
            Flash::error('Sede Traslado not found');

            return redirect(route('sedeTraslados.index'));
        }

        return view('admin.sede_traslados.recepcion-asignar-piloto')->with('sedeTraslado', $sedeTraslado);
    }

    /**
     * Display a listing of the SedeTraslado.
     */
    public function recepciones(Request $request){
        return view('admin.sede_traslados.recepcion');
    }

    /**
     * Display the specified SedeTraslado.
     */
    public function recepcion($id){
        /** @var SedeTraslado $sedeTraslado */
        $sedeTraslado = SedeTraslado::where('id', $id)->where('fecha_recibido', null)->first();

        if (empty($sedeTraslado)) {
            Flash::error('Sede Traslado not found');

            return redirect(route('sedeTraslados.recepciones'));
        }

        return view('admin.sede_traslados.recepcion-recibir')->with('sedeTraslado', $sedeTraslado);
    }

    public function delivery(Request $request){
        return view('admin.sede_traslados.delivery');
    }

    public function pdf($id, $titulo){

        $sedeTraslado = SedeTraslado::with([
            'sedeEnvia',
            'sedeRecibe',
            'sedeTrasladoDetalles', 
            'sedeTrasladoDetalles.producto', 
            'sedeTrasladoDetalles.producto.corte',
            'sedeTrasladoDetalles.producto.productoEmpaque',
            'sedeTrasladoDetalles.producto.productoPresentacione',
        ])->find($id);

        if (empty($sedeTraslado)) {
            Flash::error('Sede Traslado No Encontrada');
            return redirect(route('sedeTraslados.index'));
        }

        // $titulo puede ser Comanda o Envio

        $html = view('exports.PDF.traslado_sede_pdf',[
            'sedeTraslado' => $sedeTraslado,
            'titulo' => $titulo,
        ])->render();

        $numero = str_pad($sedeTraslado->id, 8, '0', STR_PAD_LEFT);
        $filename = $titulo .'-'. $numero . '.pdf';

        $pdf = SnappyPdf::loadHtml($html)
        ->setOption('enable-local-file-access', true)
        ->setOption('page-width', 216)       // Tamaño de la página: ancho en mm
        ->setOption('page-height', 279)      // Tamaño de la página: alto en mm
        ->setOption('encoding', 'UTF-8')
        ->setOption('margin-bottom', 1)
        ->setOption('margin-top', 5)
        ->setOption('margin-right', 10)
        ->setOption('margin-left', 18)
        ;

        return $pdf->inline($filename);
    }
} 
