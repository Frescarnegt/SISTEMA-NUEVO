<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTrasladoDetalleRequest;
use App\Http\Requests\UpdateTrasladoDetalleRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\TrasladoDetalle;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class TrasladoDetalleController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:trasladoDetalles.show')->only(['index', 'show']);
        $this->middleware('can:trasladoDetalles.create')->only(['create', 'store']);
        $this->middleware('can:trasladoDetalles.edit')->only(['edit', 'update']);
        $this->middleware('can:trasladoDetalles.delete')->only('destroy');
    }

    /**
     * Display a listing of the TrasladoDetalle.
     */
    public function index(Request $request)
    {
        return view('admin.traslado_detalles.index');
    }

    /**
     * Show the form for creating a new TrasladoDetalle.
     */
    public function create()
    {
        return view('admin.traslado_detalles.create');
    }

    /**
     * Store a newly created TrasladoDetalle in storage.
     */
    public function store(CreateTrasladoDetalleRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var TrasladoDetalle $trasladoDetalle */
            $trasladoDetalle = TrasladoDetalle::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => TrasladoDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Traslado Detalle saved successfully.');

        return redirect(route('trasladoDetalles.index'));
    }

    /**
     * Display the specified TrasladoDetalle.
     */
    public function show($id)
    {
        /** @var TrasladoDetalle $trasladoDetalle */
        $trasladoDetalle = TrasladoDetalle::find($id);

        if (empty($trasladoDetalle)) {
            Flash::error('Traslado Detalle not found');

            return redirect(route('trasladoDetalles.index'));
        }

        return view('admin.traslado_detalles.show')->with('trasladoDetalle', $trasladoDetalle);
    }

    /**
     * Show the form for editing the specified TrasladoDetalle.
     */
    public function edit($id)
    {
        /** @var TrasladoDetalle $trasladoDetalle */
        $trasladoDetalle = TrasladoDetalle::find($id);

        if (empty($trasladoDetalle)) {
            Flash::error('Traslado Detalle not found');

            return redirect(route('trasladoDetalles.index'));
        }

        return view('admin.traslado_detalles.edit')->with('trasladoDetalle', $trasladoDetalle);
    }

    /**
     * Update the specified TrasladoDetalle in storage.
     */
    public function update($id, UpdateTrasladoDetalleRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var TrasladoDetalle $trasladoDetalle */
            $trasladoDetalle = TrasladoDetalle::find($id);

            if (empty($trasladoDetalle)) {
            Flash::error('Traslado Detalle not found');

            return redirect(route('trasladoDetalles.index'));
        }

            $trasladoDetalle->fill($request->all());
            $trasladoDetalle->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => TrasladoDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Traslado Detalle updated successfully.');

        return redirect(route('trasladoDetalles.index'));
    }

    /**
     * Remove the specified TrasladoDetalle from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var TrasladoDetalle $trasladoDetalle */
            $trasladoDetalle = TrasladoDetalle::find($id);

            if (empty($trasladoDetalle)) {
            Flash::error('Traslado Detalle not found');

            return redirect(route('trasladoDetalles.index'));
        }

            $trasladoDetalle->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => TrasladoDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Traslado Detalle deleted successfully.');

        return redirect(route('trasladoDetalles.index'));
    }
}
