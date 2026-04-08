<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateSedeTrasladoDetalleRequest;
use App\Http\Requests\UpdateSedeTrasladoDetalleRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\SedeTrasladoDetalle;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class SedeTrasladoDetalleController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:sedeTrasladoDetalles.show')->only(['index', 'show']);
        $this->middleware('can:sedeTrasladoDetalles.create')->only(['create', 'store']);
        $this->middleware('can:sedeTrasladoDetalles.edit')->only(['edit', 'update']);
        $this->middleware('can:sedeTrasladoDetalles.delete')->only('destroy');
    }

    /**
     * Display a listing of the SedeTrasladoDetalle.
     */
    public function index(Request $request)
    {
        return view('admin.sede_traslado_detalles.index');
    }

    /**
     * Show the form for creating a new SedeTrasladoDetalle.
     */
    public function create()
    {
        return view('admin.sede_traslado_detalles.create');
    }

    /**
     * Store a newly created SedeTrasladoDetalle in storage.
     */
    public function store(CreateSedeTrasladoDetalleRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var SedeTrasladoDetalle $sedeTrasladoDetalle */
            $sedeTrasladoDetalle = SedeTrasladoDetalle::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => SedeTrasladoDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede Traslado Detalle saved successfully.');

        return redirect(route('sedeTrasladoDetalles.index'));
    }

    /**
     * Display the specified SedeTrasladoDetalle.
     */
    public function show($id)
    {
        /** @var SedeTrasladoDetalle $sedeTrasladoDetalle */
        $sedeTrasladoDetalle = SedeTrasladoDetalle::find($id);

        if (empty($sedeTrasladoDetalle)) {
            Flash::error('Sede Traslado Detalle not found');

            return redirect(route('sedeTrasladoDetalles.index'));
        }

        return view('admin.sede_traslado_detalles.show')->with('sedeTrasladoDetalle', $sedeTrasladoDetalle);
    }

    /**
     * Show the form for editing the specified SedeTrasladoDetalle.
     */
    public function edit($id)
    {
        /** @var SedeTrasladoDetalle $sedeTrasladoDetalle */
        $sedeTrasladoDetalle = SedeTrasladoDetalle::find($id);

        if (empty($sedeTrasladoDetalle)) {
            Flash::error('Sede Traslado Detalle not found');

            return redirect(route('sedeTrasladoDetalles.index'));
        }

        return view('admin.sede_traslado_detalles.edit')->with('sedeTrasladoDetalle', $sedeTrasladoDetalle);
    }

    /**
     * Update the specified SedeTrasladoDetalle in storage.
     */
    public function update($id, UpdateSedeTrasladoDetalleRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var SedeTrasladoDetalle $sedeTrasladoDetalle */
            $sedeTrasladoDetalle = SedeTrasladoDetalle::find($id);

            if (empty($sedeTrasladoDetalle)) {
            Flash::error('Sede Traslado Detalle not found');

            return redirect(route('sedeTrasladoDetalles.index'));
        }

            $sedeTrasladoDetalle->fill($request->all());
            $sedeTrasladoDetalle->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => SedeTrasladoDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede Traslado Detalle updated successfully.');

        return redirect(route('sedeTrasladoDetalles.index'));
    }

    /**
     * Remove the specified SedeTrasladoDetalle from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var SedeTrasladoDetalle $sedeTrasladoDetalle */
            $sedeTrasladoDetalle = SedeTrasladoDetalle::find($id);

            if (empty($sedeTrasladoDetalle)) {
            Flash::error('Sede Traslado Detalle not found');

            return redirect(route('sedeTrasladoDetalles.index'));
        }

            $sedeTrasladoDetalle->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => SedeTrasladoDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede Traslado Detalle deleted successfully.');

        return redirect(route('sedeTrasladoDetalles.index'));
    }
}
