<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\Producto;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class ProductoController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:productos.show')->only(['index', 'show']);
        $this->middleware('can:productos.create')->only(['create', 'store']);
        $this->middleware('can:productos.edit')->only(['edit', 'update']);
        $this->middleware('can:productos.delete')->only('destroy');
    }

    /**
     * Display a listing of the Producto.
     */
    public function index(Request $request)
    {
        return view('admin.productos.index');
    }

    /**
     * Show the form for creating a new Producto.
     */
    public function create()
    {
        return view('admin.productos.create');
    }

    /**
     * Store a newly created Producto in storage.
     */
    public function store(CreateProductoRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var Producto $producto */
            $producto = Producto::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Producto::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto saved successfully.');

        return redirect(route('productos.index'));
    }

    /**
     * Display the specified Producto.
     */
    public function show($id)
    {
        /** @var Producto $producto */
        $producto = Producto::find($id);

        if (empty($producto)) {
            Flash::error('Producto not found');

            return redirect(route('productos.index'));
        }

        return view('admin.productos.show')->with('producto', $producto);
    }

    /**
     * Show the form for editing the specified Producto.
     */
    public function edit($id)
    {
        /** @var Producto $producto */
        $producto = Producto::find($id);

        if (empty($producto)) {
            Flash::error('Producto not found');

            return redirect(route('productos.index'));
        }

        return view('admin.productos.edit')->with('producto', $producto);
    }

    /**
     * Update the specified Producto in storage.
     */
    public function update($id, UpdateProductoRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Producto $producto */
            $producto = Producto::find($id);

            if (empty($producto)) {
            Flash::error('Producto not found');

            return redirect(route('productos.index'));
        }

            $producto->fill($request->all());
            $producto->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Producto::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto updated successfully.');

        return redirect(route('productos.index'));
    }

    /**
     * Remove the specified Producto from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var Producto $producto */
            $producto = Producto::find($id);

            if (empty($producto)) {
            Flash::error('Producto not found');

            return redirect(route('productos.index'));
        }

            $producto->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Producto::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto deleted successfully.');

        return redirect(route('productos.index'));
    }
}
