<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreatePrecioReglaRequest;
use App\Http\Requests\UpdatePrecioReglaRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\PrecioRegla;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class PrecioReglaController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:precioReglas.show')->only(['index', 'show']);
        $this->middleware('can:precioReglas.create')->only(['create', 'store']);
        $this->middleware('can:precioReglas.edit')->only(['edit', 'update']);
        $this->middleware('can:precioReglas.delete')->only('destroy');
    }

    /**
     * Display a listing of the PrecioRegla.
     */
    public function index(Request $request)
    {
        return view('admin.precio_reglas.index');
    }

    /**
     * Show the form for creating a new PrecioRegla.
     */
    public function create()
    {
        return view('admin.precio_reglas.create');
    }

    /**
     * Store a newly created PrecioRegla in storage.
     */
    public function store(CreatePrecioReglaRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var PrecioRegla $precioRegla */
            $precioRegla = PrecioRegla::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => PrecioRegla::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Precio Regla saved successfully.');

        return redirect(route('precioReglas.index'));
    }

    /**
     * Display the specified PrecioRegla.
     */
    public function show($id)
    {
        /** @var PrecioRegla $precioRegla */
        $precioRegla = PrecioRegla::find($id);

        if (empty($precioRegla)) {
            Flash::error('Precio Regla not found');

            return redirect(route('precioReglas.index'));
        }

        return view('admin.precio_reglas.show')->with('precioRegla', $precioRegla);
    }

    /**
     * Show the form for editing the specified PrecioRegla.
     */
    public function edit($id)
    {
        /** @var PrecioRegla $precioRegla */
        $precioRegla = PrecioRegla::find($id);

        if (empty($precioRegla)) {
            Flash::error('Precio Regla not found');

            return redirect(route('precioReglas.index'));
        }

        return view('admin.precio_reglas.edit')->with('precioRegla', $precioRegla);
    }

    /**
     * Update the specified PrecioRegla in storage.
     */
    public function update($id, UpdatePrecioReglaRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var PrecioRegla $precioRegla */
            $precioRegla = PrecioRegla::find($id);

            if (empty($precioRegla)) {
            Flash::error('Precio Regla not found');

            return redirect(route('precioReglas.index'));
        }

            $precioRegla->fill($request->all());
            $precioRegla->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => PrecioRegla::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Precio Regla updated successfully.');

        return redirect(route('precioReglas.index'));
    }

    /**
     * Remove the specified PrecioRegla from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var PrecioRegla $precioRegla */
            $precioRegla = PrecioRegla::find($id);

            if (empty($precioRegla)) {
            Flash::error('Precio Regla not found');

            return redirect(route('precioReglas.index'));
        }

            $precioRegla->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => PrecioRegla::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Precio Regla deleted successfully.');

        return redirect(route('precioReglas.index'));
    }
}
