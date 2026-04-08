<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCotizacionDetalleProduccioneRequest;
use App\Http\Requests\UpdateCotizacionDetalleProduccioneRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\CotizacionDetalleProduccione;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class CotizacionDetalleProduccioneController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:cotizacionDetalleProducciones.show')->only(['index', 'show']);
        $this->middleware('can:cotizacionDetalleProducciones.create')->only(['create', 'store']);
        $this->middleware('can:cotizacionDetalleProducciones.edit')->only(['edit', 'update']);
        $this->middleware('can:cotizacionDetalleProducciones.delete')->only('destroy');
    }

    /**
     * Display a listing of the CotizacionDetalleProduccione.
     */
    public function index(Request $request)
    {
        return view('admin.cotizacion_detalle_producciones.index');
    }

    /**
     * Show the form for creating a new CotizacionDetalleProduccione.
     */
    public function create()
    {
        return view('admin.cotizacion_detalle_producciones.create');
    }

    /**
     * Store a newly created CotizacionDetalleProduccione in storage.
     */
    public function store(CreateCotizacionDetalleProduccioneRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var CotizacionDetalleProduccione $cotizacionDetalleProduccione */
            $cotizacionDetalleProduccione = CotizacionDetalleProduccione::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => CotizacionDetalleProduccione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cotizacion Detalle Produccione saved successfully.');

        return redirect(route('cotizacionDetalleProducciones.index'));
    }

    /**
     * Display the specified CotizacionDetalleProduccione.
     */
    public function show($id)
    {
        /** @var CotizacionDetalleProduccione $cotizacionDetalleProduccione */
        $cotizacionDetalleProduccione = CotizacionDetalleProduccione::find($id);

        if (empty($cotizacionDetalleProduccione)) {
            Flash::error('Cotizacion Detalle Produccione not found');

            return redirect(route('cotizacionDetalleProducciones.index'));
        }

        return view('admin.cotizacion_detalle_producciones.show')->with('cotizacionDetalleProduccione', $cotizacionDetalleProduccione);
    }

    /**
     * Show the form for editing the specified CotizacionDetalleProduccione.
     */
    public function edit($id)
    {
        /** @var CotizacionDetalleProduccione $cotizacionDetalleProduccione */
        $cotizacionDetalleProduccione = CotizacionDetalleProduccione::find($id);

        if (empty($cotizacionDetalleProduccione)) {
            Flash::error('Cotizacion Detalle Produccione not found');

            return redirect(route('cotizacionDetalleProducciones.index'));
        }

        return view('admin.cotizacion_detalle_producciones.edit')->with('cotizacionDetalleProduccione', $cotizacionDetalleProduccione);
    }

    /**
     * Update the specified CotizacionDetalleProduccione in storage.
     */
    public function update($id, UpdateCotizacionDetalleProduccioneRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var CotizacionDetalleProduccione $cotizacionDetalleProduccione */
            $cotizacionDetalleProduccione = CotizacionDetalleProduccione::find($id);

            if (empty($cotizacionDetalleProduccione)) {
            Flash::error('Cotizacion Detalle Produccione not found');

            return redirect(route('cotizacionDetalleProducciones.index'));
        }

            $cotizacionDetalleProduccione->fill($request->all());
            $cotizacionDetalleProduccione->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => CotizacionDetalleProduccione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cotizacion Detalle Produccione updated successfully.');

        return redirect(route('cotizacionDetalleProducciones.index'));
    }

    /**
     * Remove the specified CotizacionDetalleProduccione from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var CotizacionDetalleProduccione $cotizacionDetalleProduccione */
            $cotizacionDetalleProduccione = CotizacionDetalleProduccione::find($id);

            if (empty($cotizacionDetalleProduccione)) {
            Flash::error('Cotizacion Detalle Produccione not found');

            return redirect(route('cotizacionDetalleProducciones.index'));
        }

            $cotizacionDetalleProduccione->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => CotizacionDetalleProduccione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cotizacion Detalle Produccione deleted successfully.');

        return redirect(route('cotizacionDetalleProducciones.index'));
    }
}
