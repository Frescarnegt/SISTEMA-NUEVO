<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCorteCategoriaRequest;
use App\Http\Requests\UpdateCorteCategoriaRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\CorteCategoria;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class CorteCategoriaController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:corteCategorias.show')->only(['index', 'show']);
        $this->middleware('can:corteCategorias.create')->only(['create', 'store']);
        $this->middleware('can:corteCategorias.edit')->only(['edit', 'update']);
        $this->middleware('can:corteCategorias.delete')->only('destroy');
    }

    /**
     * Display a listing of the CorteCategoria.
     */
    public function index(Request $request)
    {
        return view('admin.corte_categorias.index');
    }

    /**
     * Show the form for creating a new CorteCategoria.
     */
    public function create()
    {
        return view('admin.corte_categorias.create');
    }

    /**
     * Store a newly created CorteCategoria in storage.
     */
    public function store(CreateCorteCategoriaRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var CorteCategoria $corteCategoria */
            $corteCategoria = CorteCategoria::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => CorteCategoria::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Corte Categoria saved successfully.');

        return redirect(route('corteCategorias.index'));
    }

    /**
     * Display the specified CorteCategoria.
     */
    public function show($id)
    {
        /** @var CorteCategoria $corteCategoria */
        $corteCategoria = CorteCategoria::find($id);

        if (empty($corteCategoria)) {
            Flash::error('Corte Categoria not found');

            return redirect(route('corteCategorias.index'));
        }

        return view('admin.corte_categorias.show')->with('corteCategoria', $corteCategoria);
    }

    /**
     * Show the form for editing the specified CorteCategoria.
     */
    public function edit($id)
    {
        /** @var CorteCategoria $corteCategoria */
        $corteCategoria = CorteCategoria::find($id);

        if (empty($corteCategoria)) {
            Flash::error('Corte Categoria not found');

            return redirect(route('corteCategorias.index'));
        }

        return view('admin.corte_categorias.edit')->with('corteCategoria', $corteCategoria);
    }

    /**
     * Update the specified CorteCategoria in storage.
     */
    public function update($id, UpdateCorteCategoriaRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var CorteCategoria $corteCategoria */
            $corteCategoria = CorteCategoria::find($id);

            if (empty($corteCategoria)) {
            Flash::error('Corte Categoria not found');

            return redirect(route('corteCategorias.index'));
        }

            $corteCategoria->fill($request->all());
            $corteCategoria->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => CorteCategoria::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Corte Categoria updated successfully.');

        return redirect(route('corteCategorias.index'));
    }

    /**
     * Remove the specified CorteCategoria from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var CorteCategoria $corteCategoria */
            $corteCategoria = CorteCategoria::find($id);

            if (empty($corteCategoria)) {
            Flash::error('Corte Categoria not found');

            return redirect(route('corteCategorias.index'));
        }

            $corteCategoria->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => CorteCategoria::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Corte Categoria deleted successfully.');

        return redirect(route('corteCategorias.index'));
    }
}
