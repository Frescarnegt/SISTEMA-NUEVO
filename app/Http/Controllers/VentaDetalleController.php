<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateVentaDetalleRequest;
use App\Http\Requests\UpdateVentaDetalleRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\VentaDetalle;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class VentaDetalleController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:ventaDetalles.show')->only(['index', 'show']);
        $this->middleware('can:ventaDetalles.create')->only(['create', 'store']);
        $this->middleware('can:ventaDetalles.edit')->only(['edit', 'update']);
        $this->middleware('can:ventaDetalles.delete')->only('destroy');
    }

    /**
     * Display a listing of the VentaDetalle.
     */
    public function index(Request $request)
    {
        return view('admin.venta_detalles.index');
    }

    /**
     * Show the form for creating a new VentaDetalle.
     */
    public function create()
    {
        return view('admin.venta_detalles.create');
    }

    /**
     * Store a newly created VentaDetalle in storage.
     */
    public function store(CreateVentaDetalleRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var VentaDetalle $ventaDetalle */
            $ventaDetalle = VentaDetalle::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => VentaDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Venta Detalle saved successfully.');

        return redirect(route('ventaDetalles.index'));
    }

    /**
     * Display the specified VentaDetalle.
     */
    public function show($id)
    {
        /** @var VentaDetalle $ventaDetalle */
        $ventaDetalle = VentaDetalle::find($id);

        if (empty($ventaDetalle)) {
            Flash::error('Venta Detalle not found');

            return redirect(route('ventaDetalles.index'));
        }

        return view('admin.venta_detalles.show')->with('ventaDetalle', $ventaDetalle);
    }

    /**
     * Show the form for editing the specified VentaDetalle.
     */
    public function edit($id)
    {
        /** @var VentaDetalle $ventaDetalle */
        $ventaDetalle = VentaDetalle::find($id);

        if (empty($ventaDetalle)) {
            Flash::error('Venta Detalle not found');

            return redirect(route('ventaDetalles.index'));
        }

        return view('admin.venta_detalles.edit')->with('ventaDetalle', $ventaDetalle);
    }

    /**
     * Update the specified VentaDetalle in storage.
     */
    public function update($id, UpdateVentaDetalleRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var VentaDetalle $ventaDetalle */
            $ventaDetalle = VentaDetalle::find($id);

            if (empty($ventaDetalle)) {
            Flash::error('Venta Detalle not found');

            return redirect(route('ventaDetalles.index'));
        }

            $ventaDetalle->fill($request->all());
            $ventaDetalle->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => VentaDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Venta Detalle updated successfully.');

        return redirect(route('ventaDetalles.index'));
    }

    /**
     * Remove the specified VentaDetalle from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var VentaDetalle $ventaDetalle */
            $ventaDetalle = VentaDetalle::find($id);

            if (empty($ventaDetalle)) {
            Flash::error('Venta Detalle not found');

            return redirect(route('ventaDetalles.index'));
        }

            $ventaDetalle->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => VentaDetalle::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Venta Detalle deleted successfully.');

        return redirect(route('ventaDetalles.index'));
    }
}
