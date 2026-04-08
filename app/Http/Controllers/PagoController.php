<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\PagoTipo;
use App\Models\LogErrore;
use App\Models\Cotizacione;
use Laracasts\Flash\Flash;;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\Snappy\Facades\SnappyPdf;
use App\Http\Requests\CreatePagoRequest;
use App\Http\Requests\UpdatePagoRequest;
use App\Http\Controllers\AppBaseController;

class PagoController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:pagos.show')->only(['index', 'show']);
        $this->middleware('can:pagos.create')->only(['create', 'store']);
        $this->middleware('can:pagos.edit')->only(['edit', 'update']);
        $this->middleware('can:pagos.pendientes')->only('pagosPendientes');
        $this->middleware('can:pagos.reporteDiario')->only('reporteDiario');
    }

    /**
     * Display a listing of the Pago.
     */
    public function index(Request $request){
        return view('admin.pagos.index');
    }

    /**
     * Show the form for creating a new Pago.
     */
    public function create()
    {
        return view('admin.pagos.create');
    }

    /**
     * Store a newly created Pago in storage.
     */
    public function store(CreatePagoRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var Pago $pago */
            $pago = Pago::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Pago::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Pago saved successfully.');

        return redirect(route('pagos.index'));
    }

    /**
     * Display the specified Pago.
     */
    public function show($id)
    {
        /** @var Pago $pago */
        $pago = Pago::find($id);

        if (empty($pago)) {
            Flash::error('Pago not found');

            return redirect(route('pagos.index'));
        }

        return view('admin.pagos.show')->with('pago', $pago);
    }

    /**
     * Show the form for editing the specified Pago.
     */
    public function edit($id)
    {
        /** @var Pago $pago */
        $pago = Pago::find($id);

        if (empty($pago)) {
            Flash::error('Pago not found');

            return redirect(route('pagos.index'));
        }

        return view('admin.pagos.edit')->with('pago', $pago);
    }

    /**
     * Update the specified Pago in storage.
     */
    public function update($id, UpdatePagoRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Pago $pago */
            $pago = Pago::find($id);

            if (empty($pago)) {
            Flash::error('Pago not found');

            return redirect(route('pagos.index'));
        }

            $pago->fill($request->all());
            $pago->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Pago::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Pago updated successfully.');

        return redirect(route('pagos.index'));
    }

    /**
     * Remove the specified Pago from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var Pago $pago */
            $pago = Pago::find($id);
            

            if (empty($pago)) {
                Flash::error('Pago not found');

                return redirect(route('pagos.index'));
            }

            $cotizacion = Cotizacione::find($pago->cotizacion_id);
            if ($cotizacion->venta_statu_id == 10) {
                $cotizacion->venta_statu_id = 9; // Cambiamos el estado a entregado al cliente
                $cotizacion->save();
            }


            
            // Eliminamos el pago
            $pago->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Pago::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Pago deleted successfully.');

        return redirect(route('pagos.index'));
    }

    public function pagosPendientes(){
        return view('admin.pagos.pendientes');
    }

    public function realizarPago($cotizacion_id){
        
        return view('admin.pagos.realizar-pago',[
            'cotizacion_id' => $cotizacion_id,
        ]);
    }

    public function reporteDiario(){
        return view('admin.pagos.reporte_diario');
    }

    public function reporteDiarioPDF(Request  $request){

        // iteramos y convertimos en colecciones
        $pagos = collect($request->input('pagos'));
        $pagos_credito = collect($request->input('pagos_credito'));
        $sedes = collect($request->input('sedes'));
        $pago_tipos = collect($request->input('pago_tipos'));
        $fecha = $request->input('fecha');
        

        $html = view('exports.PDF.reporte_cobros_dia_pdf',[
            'pagos' => $pagos,
            'sedes' => $sedes,
            'pago_tipos' => $pago_tipos,
            'pagos_credito' => $pagos_credito,
            'fecha' => $fecha,
        ])->render();

        
        $filename = 'REPORTE_COBROS_POR_DIA_' . date('d-M-Y') . ' - ' .  now()->timestamp .'.pdf';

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
