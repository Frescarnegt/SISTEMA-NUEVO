<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAsignarCarniceroVentaRequest;
use App\Http\Requests\UpdateAsignarCarniceroVentaRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\AsignarCarniceroVenta;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class AsignarCarniceroVentaController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:asignarCarniceroVentas.show')->only(['index', 'show']);
        $this->middleware('can:asignarCarniceroVentas.create')->only(['create', 'store']);
        $this->middleware('can:asignarCarniceroVentas.edit')->only(['edit', 'update']);
        $this->middleware('can:asignarCarniceroVentas.delete')->only('destroy');
    }

    /**
     * Display a listing of the AsignarCarniceroVenta.
     */
    public function index(Request $request)
    {
        return view('admin.asignar_carnicero_ventas.index');
    }

    /**
     * Show the form for creating a new AsignarCarniceroVenta.
     */
    public function create()
    {
        return view('admin.asignar_carnicero_ventas.create');
    }

    /**
     * Store a newly created AsignarCarniceroVenta in storage.
     */
    public function store(CreateAsignarCarniceroVentaRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var AsignarCarniceroVenta $asignarCarniceroVenta */
            $asignarCarniceroVenta = AsignarCarniceroVenta::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => AsignarCarniceroVenta::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Asignar Carnicero Venta saved successfully.');

        return redirect(route('asignarCarniceroVentas.index'));
    }

    /**
     * Display the specified AsignarCarniceroVenta.
     */
    public function show($id)
    {
        /** @var AsignarCarniceroVenta $asignarCarniceroVenta */
        $asignarCarniceroVenta = AsignarCarniceroVenta::find($id);

        if (empty($asignarCarniceroVenta)) {
            Flash::error('Asignar Carnicero Venta not found');

            return redirect(route('asignarCarniceroVentas.index'));
        }

        return view('admin.asignar_carnicero_ventas.show')->with('asignarCarniceroVenta', $asignarCarniceroVenta);
    }

    /**
     * Show the form for editing the specified AsignarCarniceroVenta.
     */
    public function edit($id)
    {
        /** @var AsignarCarniceroVenta $asignarCarniceroVenta */
        $asignarCarniceroVenta = AsignarCarniceroVenta::find($id);

        if (empty($asignarCarniceroVenta)) {
            Flash::error('Asignar Carnicero Venta not found');

            return redirect(route('asignarCarniceroVentas.index'));
        }

        return view('admin.asignar_carnicero_ventas.edit')->with('asignarCarniceroVenta', $asignarCarniceroVenta);
    }

    /**
     * Update the specified AsignarCarniceroVenta in storage.
     */
    public function update($id, UpdateAsignarCarniceroVentaRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var AsignarCarniceroVenta $asignarCarniceroVenta */
            $asignarCarniceroVenta = AsignarCarniceroVenta::find($id);

            if (empty($asignarCarniceroVenta)) {
            Flash::error('Asignar Carnicero Venta not found');

            return redirect(route('asignarCarniceroVentas.index'));
        }

            $asignarCarniceroVenta->fill($request->all());
            $asignarCarniceroVenta->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => AsignarCarniceroVenta::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Asignar Carnicero Venta updated successfully.');

        return redirect(route('asignarCarniceroVentas.index'));
    }

    /**
     * Remove the specified AsignarCarniceroVenta from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var AsignarCarniceroVenta $asignarCarniceroVenta */
            $asignarCarniceroVenta = AsignarCarniceroVenta::find($id);

            if (empty($asignarCarniceroVenta)) {
            Flash::error('Asignar Carnicero Venta not found');

            return redirect(route('asignarCarniceroVentas.index'));
        }

            $asignarCarniceroVenta->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => AsignarCarniceroVenta::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Asignar Carnicero Venta deleted successfully.');

        return redirect(route('asignarCarniceroVentas.index'));
    }
}
