<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductoProduccioneRequest;
use App\Http\Requests\UpdateProductoProduccioneRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\ProductoProduccione;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class ProductoProduccioneController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:productoProducciones.show')->only(['index', 'show']);
        $this->middleware('can:productoProducciones.create')->only(['create', 'store']);
        $this->middleware('can:productoProducciones.edit')->only(['edit', 'update']);
        $this->middleware('can:productoProducciones.delete')->only('destroy');
    }

    /**
     * Display a listing of the ProductoProduccione.
     */
    public function index(Request $request)
    {
        return view('admin.producto_producciones.index');
    }

    /**
     * Show the form for creating a new ProductoProduccione.
     */
    public function create()
    {
        return view('admin.producto_producciones.create');
    }

    /**
     * Store a newly created ProductoProduccione in storage.
     */
    public function store(CreateProductoProduccioneRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var ProductoProduccione $productoProduccione */
            $productoProduccione = ProductoProduccione::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoProduccione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto Produccione saved successfully.');

        return redirect(route('productoProducciones.index'));
    }

    /**
     * Display the specified ProductoProduccione.
     */
    public function show($id)
    {
        /** @var ProductoProduccione $productoProduccione */
        $productoProduccione = ProductoProduccione::find($id);

        if (empty($productoProduccione)) {
            Flash::error('Producto Produccione not found');

            return redirect(route('productoProducciones.index'));
        }

        return view('admin.producto_producciones.show')->with('productoProduccione', $productoProduccione);
    }

    /**
     * Show the form for editing the specified ProductoProduccione.
     */
    public function edit($id)
    {
        /** @var ProductoProduccione $productoProduccione */
        $productoProduccione = ProductoProduccione::find($id);

        if (empty($productoProduccione)) {
            Flash::error('Producto Produccione not found');

            return redirect(route('productoProducciones.index'));
        }

        return view('admin.producto_producciones.edit')->with('productoProduccione', $productoProduccione);
    }

    /**
     * Update the specified ProductoProduccione in storage.
     */
    public function update($id, UpdateProductoProduccioneRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var ProductoProduccione $productoProduccione */
            $productoProduccione = ProductoProduccione::find($id);

            if (empty($productoProduccione)) {
            Flash::error('Producto Produccione not found');

            return redirect(route('productoProducciones.index'));
        }

            $productoProduccione->fill($request->all());
            $productoProduccione->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoProduccione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto Produccione updated successfully.');

        return redirect(route('productoProducciones.index'));
    }

    /**
     * Remove the specified ProductoProduccione from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var ProductoProduccione $productoProduccione */
            $productoProduccione = ProductoProduccione::find($id);

            if (empty($productoProduccione)) {
            Flash::error('Producto Produccione not found');

            return redirect(route('productoProducciones.index'));
        }

            $productoProduccione->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoProduccione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto Produccione deleted successfully.');

        return redirect(route('productoProducciones.index'));
    }
}
