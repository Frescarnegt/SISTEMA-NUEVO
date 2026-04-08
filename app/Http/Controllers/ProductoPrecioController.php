<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductoPrecioRequest;
use App\Http\Requests\UpdateProductoPrecioRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\ProductoPrecio;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class ProductoPrecioController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:productoPrecios.show')->only(['index', 'show']);
        $this->middleware('can:productoPrecios.create')->only(['create', 'store']);
        $this->middleware('can:productoPrecios.edit')->only(['edit', 'update']);
        $this->middleware('can:productoPrecios.delete')->only('destroy');
    }

    /**
     * Display a listing of the ProductoPrecio.
     */
    public function index(Request $request)
    {
        return view('admin.producto_precios.index');
    }

    /**
     * Show the form for creating a new ProductoPrecio.
     */
    public function create()
    {
        return view('admin.producto_precios.create');
    }

    /**
     * Store a newly created ProductoPrecio in storage.
     */
    public function store(CreateProductoPrecioRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var ProductoPrecio $productoPrecio */
            $productoPrecio = ProductoPrecio::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoPrecio::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto Precio saved successfully.');

        return redirect(route('productoPrecios.index'));
    }

    /**
     * Display the specified ProductoPrecio.
     */
    public function show($id)
    {
        /** @var ProductoPrecio $productoPrecio */
        $productoPrecio = ProductoPrecio::find($id);

        if (empty($productoPrecio)) {
            Flash::error('Producto Precio not found');

            return redirect(route('productoPrecios.index'));
        }

        return view('admin.producto_precios.show')->with('productoPrecio', $productoPrecio);
    }

    /**
     * Show the form for editing the specified ProductoPrecio.
     */
    public function edit($id)
    {
        /** @var ProductoPrecio $productoPrecio */
        $productoPrecio = ProductoPrecio::find($id);

        if (empty($productoPrecio)) {
            Flash::error('Producto Precio not found');

            return redirect(route('productoPrecios.index'));
        }

        return view('admin.producto_precios.edit')->with('productoPrecio', $productoPrecio);
    }

    /**
     * Update the specified ProductoPrecio in storage.
     */
    public function update($id, UpdateProductoPrecioRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var ProductoPrecio $productoPrecio */
            $productoPrecio = ProductoPrecio::find($id);

            if (empty($productoPrecio)) {
            Flash::error('Producto Precio not found');

            return redirect(route('productoPrecios.index'));
        }

            $productoPrecio->fill($request->all());
            $productoPrecio->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoPrecio::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto Precio updated successfully.');

        return redirect(route('productoPrecios.index'));
    }

    /**
     * Remove the specified ProductoPrecio from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var ProductoPrecio $productoPrecio */
            $productoPrecio = ProductoPrecio::find($id);

            if (empty($productoPrecio)) {
            Flash::error('Producto Precio not found');

            return redirect(route('productoPrecios.index'));
        }

            $productoPrecio->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoPrecio::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto Precio deleted successfully.');

        return redirect(route('productoPrecios.index'));
    }
}
