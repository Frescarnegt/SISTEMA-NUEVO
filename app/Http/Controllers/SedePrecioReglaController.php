<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateSedePrecioReglaRequest;
use App\Http\Requests\UpdateSedePrecioReglaRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\SedePrecioRegla;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class SedePrecioReglaController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:sedePrecioReglas.show')->only(['index', 'show']);
        $this->middleware('can:sedePrecioReglas.create')->only(['create', 'store']);
        $this->middleware('can:sedePrecioReglas.edit')->only(['edit', 'update']);
        $this->middleware('can:sedePrecioReglas.delete')->only('destroy');
    }

    /**
     * Display a listing of the SedePrecioRegla.
     */
    public function index(Request $request)
    {
        return view('admin.sede_precio_reglas.index');
    }

    /**
     * Show the form for creating a new SedePrecioRegla.
     */
    public function create()
    {
        return view('admin.sede_precio_reglas.create');
    }

    /**
     * Store a newly created SedePrecioRegla in storage.
     */
    public function store(CreateSedePrecioReglaRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var SedePrecioRegla $sedePrecioRegla */
            $sedePrecioRegla = SedePrecioRegla::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => SedePrecioRegla::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede Precio Regla saved successfully.');

        return redirect(route('sedePrecioReglas.index'));
    }

    /**
     * Display the specified SedePrecioRegla.
     */
    public function show($id)
    {
        /** @var SedePrecioRegla $sedePrecioRegla */
        $sedePrecioRegla = SedePrecioRegla::find($id);

        if (empty($sedePrecioRegla)) {
            Flash::error('Sede Precio Regla not found');

            return redirect(route('sedePrecioReglas.index'));
        }

        return view('admin.sede_precio_reglas.show')->with('sedePrecioRegla', $sedePrecioRegla);
    }

    /**
     * Show the form for editing the specified SedePrecioRegla.
     */
    public function edit($id)
    {
        /** @var SedePrecioRegla $sedePrecioRegla */
        $sedePrecioRegla = SedePrecioRegla::find($id);

        if (empty($sedePrecioRegla)) {
            Flash::error('Sede Precio Regla not found');

            return redirect(route('sedePrecioReglas.index'));
        }

        return view('admin.sede_precio_reglas.edit')->with('sedePrecioRegla', $sedePrecioRegla);
    }

    /**
     * Update the specified SedePrecioRegla in storage.
     */
    public function update($id, UpdateSedePrecioReglaRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var SedePrecioRegla $sedePrecioRegla */
            $sedePrecioRegla = SedePrecioRegla::find($id);

            if (empty($sedePrecioRegla)) {
            Flash::error('Sede Precio Regla not found');

            return redirect(route('sedePrecioReglas.index'));
        }

            $sedePrecioRegla->fill($request->all());
            $sedePrecioRegla->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => SedePrecioRegla::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede Precio Regla updated successfully.');

        return redirect(route('sedePrecioReglas.index'));
    }

    /**
     * Remove the specified SedePrecioRegla from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var SedePrecioRegla $sedePrecioRegla */
            $sedePrecioRegla = SedePrecioRegla::find($id);

            if (empty($sedePrecioRegla)) {
            Flash::error('Sede Precio Regla not found');

            return redirect(route('sedePrecioReglas.index'));
        }

            $sedePrecioRegla->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => SedePrecioRegla::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede Precio Regla deleted successfully.');

        return redirect(route('sedePrecioReglas.index'));
    }
}
