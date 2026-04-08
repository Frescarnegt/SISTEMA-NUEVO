<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCotizacionDetalleRequest;
use App\Http\Requests\UpdateCotizacionDetalleRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\CotizacionDetalle;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class CotizacionDetalleController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:cotizacionDetalles.show')->only(['index', 'show']);
        $this->middleware('can:cotizacionDetalles.create')->only(['create', 'store']);
        $this->middleware('can:cotizacionDetalles.edit')->only(['edit', 'update']);
        $this->middleware('can:cotizacionDetalles.delete')->only('destroy');
    }

    /**
     * Display a listing of the CotizacionDetalle.
     */
    public function index(Request $request)
    {
        return view('admin.cotizacion_detalles.index');
    }

    /**
     * Show the form for creating a new CotizacionDetalle.
     */
    public function create()
    {
        return view('admin.cotizacion_detalles.create');
    }

    /**
     * Store a newly created CotizacionDetalle in storage.
     */
    public function store(CreateCotizacionDetalleRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var CotizacionDetalle $cotizacionDetalle */
            $cotizacionDetalle = CotizacionDetalle::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => CotizacionDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cotizacion Detalle saved successfully.');

        return redirect(route('cotizacionDetalles.index'));
    }

    /**
     * Display the specified CotizacionDetalle.
     */
    public function show($id)
    {
        /** @var CotizacionDetalle $cotizacionDetalle */
        $cotizacionDetalle = CotizacionDetalle::find($id);

        if (empty($cotizacionDetalle)) {
            Flash::error('Cotizacion Detalle not found');

            return redirect(route('cotizacionDetalles.index'));
        }

        return view('admin.cotizacion_detalles.show')->with('cotizacionDetalle', $cotizacionDetalle);
    }

    /**
     * Show the form for editing the specified CotizacionDetalle.
     */
    public function edit($id)
    {
        /** @var CotizacionDetalle $cotizacionDetalle */
        $cotizacionDetalle = CotizacionDetalle::find($id);

        if (empty($cotizacionDetalle)) {
            Flash::error('Cotizacion Detalle not found');

            return redirect(route('cotizacionDetalles.index'));
        }

        return view('admin.cotizacion_detalles.edit')->with('cotizacionDetalle', $cotizacionDetalle);
    }

    /**
     * Update the specified CotizacionDetalle in storage.
     */
    public function update($id, UpdateCotizacionDetalleRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var CotizacionDetalle $cotizacionDetalle */
            $cotizacionDetalle = CotizacionDetalle::find($id);

            if (empty($cotizacionDetalle)) {
            Flash::error('Cotizacion Detalle not found');

            return redirect(route('cotizacionDetalles.index'));
        }

            $cotizacionDetalle->fill($request->all());
            $cotizacionDetalle->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => CotizacionDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cotizacion Detalle updated successfully.');

        return redirect(route('cotizacionDetalles.index'));
    }

    /**
     * Remove the specified CotizacionDetalle from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var CotizacionDetalle $cotizacionDetalle */
            $cotizacionDetalle = CotizacionDetalle::find($id);

            if (empty($cotizacionDetalle)) {
            Flash::error('Cotizacion Detalle not found');

            return redirect(route('cotizacionDetalles.index'));
        }

            $cotizacionDetalle->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => CotizacionDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cotizacion Detalle deleted successfully.');

        return redirect(route('cotizacionDetalles.index'));
    }
}
