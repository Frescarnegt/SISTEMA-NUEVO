<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAdicionalProductoRequest;
use App\Http\Requests\UpdateAdicionalProductoRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\AdicionalProducto;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class AdicionalProductoController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:adicionalProductos.show')->only(['index', 'show']);
        $this->middleware('can:adicionalProductos.create')->only(['create', 'store']);
        $this->middleware('can:adicionalProductos.edit')->only(['edit', 'update']);
        $this->middleware('can:adicionalProductos.delete')->only('destroy');
    }

    /**
     * Display a listing of the AdicionalProducto.
     */
    public function index(Request $request)
    {
        return view('admin.adicional_productos.index');
    }

    /**
     * Show the form for creating a new AdicionalProducto.
     */
    public function create()
    {
        return view('admin.adicional_productos.create');
    }

    /**
     * Store a newly created AdicionalProducto in storage.
     */
    public function store(CreateAdicionalProductoRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var AdicionalProducto $adicionalProducto */
            $adicionalProducto = AdicionalProducto::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => AdicionalProducto::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Adicional Producto saved successfully.');

        return redirect(route('adicionalProductos.index'));
    }

    /**
     * Display the specified AdicionalProducto.
     */
    public function show($id)
    {
        /** @var AdicionalProducto $adicionalProducto */
        $adicionalProducto = AdicionalProducto::find($id);

        if (empty($adicionalProducto)) {
            Flash::error('Adicional Producto not found');

            return redirect(route('adicionalProductos.index'));
        }

        return view('admin.adicional_productos.show')->with('adicionalProducto', $adicionalProducto);
    }

    /**
     * Show the form for editing the specified AdicionalProducto.
     */
    public function edit($id)
    {
        /** @var AdicionalProducto $adicionalProducto */
        $adicionalProducto = AdicionalProducto::find($id);

        if (empty($adicionalProducto)) {
            Flash::error('Adicional Producto not found');

            return redirect(route('adicionalProductos.index'));
        }

        return view('admin.adicional_productos.edit')->with('adicionalProducto', $adicionalProducto);
    }

    /**
     * Update the specified AdicionalProducto in storage.
     */
    public function update($id, UpdateAdicionalProductoRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var AdicionalProducto $adicionalProducto */
            $adicionalProducto = AdicionalProducto::find($id);

            if (empty($adicionalProducto)) {
            Flash::error('Adicional Producto not found');

            return redirect(route('adicionalProductos.index'));
        }

            $adicionalProducto->fill($request->all());
            $adicionalProducto->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => AdicionalProducto::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Adicional Producto updated successfully.');

        return redirect(route('adicionalProductos.index'));
    }

    /**
     * Remove the specified AdicionalProducto from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var AdicionalProducto $adicionalProducto */
            $adicionalProducto = AdicionalProducto::find($id);

            if (empty($adicionalProducto)) {
            Flash::error('Adicional Producto not found');

            return redirect(route('adicionalProductos.index'));
        }

            $adicionalProducto->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => AdicionalProducto::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Adicional Producto deleted successfully.');

        return redirect(route('adicionalProductos.index'));
    }
}
