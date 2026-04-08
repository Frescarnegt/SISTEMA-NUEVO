<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCotizacionAdicionalDetalleRequest;
use App\Http\Requests\UpdateCotizacionAdicionalDetalleRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\CotizacionAdicionalDetalle;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class CotizacionAdicionalDetalleController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:cotizacionAdicionalDetalles.show')->only(['index', 'show']);
        $this->middleware('can:cotizacionAdicionalDetalles.create')->only(['create', 'store']);
        $this->middleware('can:cotizacionAdicionalDetalles.edit')->only(['edit', 'update']);
        $this->middleware('can:cotizacionAdicionalDetalles.delete')->only('destroy');
    }

    /**
     * Display a listing of the CotizacionAdicionalDetalle.
     */
    public function index(Request $request)
    {
        return view('admin.cotizacion_adicional_detalles.index');
    }

    /**
     * Show the form for creating a new CotizacionAdicionalDetalle.
     */
    public function create()
    {
        return view('admin.cotizacion_adicional_detalles.create');
    }

    /**
     * Store a newly created CotizacionAdicionalDetalle in storage.
     */
    public function store(CreateCotizacionAdicionalDetalleRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var CotizacionAdicionalDetalle $cotizacionAdicionalDetalle */
            $cotizacionAdicionalDetalle = CotizacionAdicionalDetalle::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => CotizacionAdicionalDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cotizacion Adicional Detalle saved successfully.');

        return redirect(route('cotizacionAdicionalDetalles.index'));
    }

    /**
     * Display the specified CotizacionAdicionalDetalle.
     */
    public function show($id)
    {
        /** @var CotizacionAdicionalDetalle $cotizacionAdicionalDetalle */
        $cotizacionAdicionalDetalle = CotizacionAdicionalDetalle::find($id);

        if (empty($cotizacionAdicionalDetalle)) {
            Flash::error('Cotizacion Adicional Detalle not found');

            return redirect(route('cotizacionAdicionalDetalles.index'));
        }

        return view('admin.cotizacion_adicional_detalles.show')->with('cotizacionAdicionalDetalle', $cotizacionAdicionalDetalle);
    }

    /**
     * Show the form for editing the specified CotizacionAdicionalDetalle.
     */
    public function edit($id)
    {
        /** @var CotizacionAdicionalDetalle $cotizacionAdicionalDetalle */
        $cotizacionAdicionalDetalle = CotizacionAdicionalDetalle::find($id);

        if (empty($cotizacionAdicionalDetalle)) {
            Flash::error('Cotizacion Adicional Detalle not found');

            return redirect(route('cotizacionAdicionalDetalles.index'));
        }

        return view('admin.cotizacion_adicional_detalles.edit')->with('cotizacionAdicionalDetalle', $cotizacionAdicionalDetalle);
    }

    /**
     * Update the specified CotizacionAdicionalDetalle in storage.
     */
    public function update($id, UpdateCotizacionAdicionalDetalleRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var CotizacionAdicionalDetalle $cotizacionAdicionalDetalle */
            $cotizacionAdicionalDetalle = CotizacionAdicionalDetalle::find($id);

            if (empty($cotizacionAdicionalDetalle)) {
            Flash::error('Cotizacion Adicional Detalle not found');

            return redirect(route('cotizacionAdicionalDetalles.index'));
        }

            $cotizacionAdicionalDetalle->fill($request->all());
            $cotizacionAdicionalDetalle->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => CotizacionAdicionalDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cotizacion Adicional Detalle updated successfully.');

        return redirect(route('cotizacionAdicionalDetalles.index'));
    }

    /**
     * Remove the specified CotizacionAdicionalDetalle from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var CotizacionAdicionalDetalle $cotizacionAdicionalDetalle */
            $cotizacionAdicionalDetalle = CotizacionAdicionalDetalle::find($id);

            if (empty($cotizacionAdicionalDetalle)) {
            Flash::error('Cotizacion Adicional Detalle not found');

            return redirect(route('cotizacionAdicionalDetalles.index'));
        }

            $cotizacionAdicionalDetalle->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => CotizacionAdicionalDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cotizacion Adicional Detalle deleted successfully.');

        return redirect(route('cotizacionAdicionalDetalles.index'));
    }
}
