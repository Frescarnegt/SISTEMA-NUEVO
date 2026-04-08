<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateVentaRequest;
use App\Http\Requests\UpdateVentaRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\Venta;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class VentaController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:ventas.show')->only(['index', 'show']);
        $this->middleware('can:ventas.create')->only(['create', 'store']);
        $this->middleware('can:ventas.edit')->only(['edit', 'update']);
        $this->middleware('can:ventas.delete')->only('destroy');
    }

    /**
     * Display a listing of the Venta.
     */
    public function index(Request $request)
    {
        return view('admin.ventas.index');
    }

    /**
     * Show the form for creating a new Venta.
     */
    public function create()
    {
        return view('admin.ventas.create');
    }

    /**
     * Store a newly created Venta in storage.
     */
    public function store(CreateVentaRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var Venta $venta */
            $venta = Venta::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Venta::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Venta saved successfully.');

        return redirect(route('ventas.index'));
    }

    /**
     * Display the specified Venta.
     */
    public function show($id)
    {
        /** @var Venta $venta */
        $venta = Venta::find($id);

        if (empty($venta)) {
            Flash::error('Venta not found');

            return redirect(route('ventas.index'));
        }

        return view('admin.ventas.show')->with('venta', $venta);
    }

    /**
     * Show the form for editing the specified Venta.
     */
    public function edit($id)
    {
        /** @var Venta $venta */
        $venta = Venta::find($id);

        if (empty($venta)) {
            Flash::error('Venta not found');

            return redirect(route('ventas.index'));
        }

        return view('admin.ventas.edit')->with('venta', $venta);
    }

    /**
     * Update the specified Venta in storage.
     */
    public function update($id, UpdateVentaRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Venta $venta */
            $venta = Venta::find($id);

            if (empty($venta)) {
            Flash::error('Venta not found');

            return redirect(route('ventas.index'));
        }

            $venta->fill($request->all());
            $venta->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Venta::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Venta updated successfully.');

        return redirect(route('ventas.index'));
    }

    /**
     * Remove the specified Venta from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var Venta $venta */
            $venta = Venta::find($id);

            if (empty($venta)) {
            Flash::error('Venta not found');

            return redirect(route('ventas.index'));
        }

            $venta->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Venta::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Venta deleted successfully.');

        return redirect(route('ventas.index'));
    }
}
