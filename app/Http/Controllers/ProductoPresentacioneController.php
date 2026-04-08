<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductoPresentacioneRequest;
use App\Http\Requests\UpdateProductoPresentacioneRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\ProductoPresentacione;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class ProductoPresentacioneController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:productoPresentaciones.show')->only(['index', 'show']);
        $this->middleware('can:productoPresentaciones.create')->only(['create', 'store']);
        $this->middleware('can:productoPresentaciones.edit')->only(['edit', 'update']);
        $this->middleware('can:productoPresentaciones.delete')->only('destroy');
    }

    /**
     * Display a listing of the ProductoPresentacione.
     */
    public function index(Request $request)
    {
        return view('admin.producto_presentaciones.index');
    }

    /**
     * Show the form for creating a new ProductoPresentacione.
     */
    public function create()
    {
        return view('admin.producto_presentaciones.create');
    }

    /**
     * Store a newly created ProductoPresentacione in storage.
     */
    public function store(CreateProductoPresentacioneRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var ProductoPresentacione $productoPresentacione */
            $productoPresentacione = ProductoPresentacione::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoPresentacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto Presentacione saved successfully.');

        return redirect(route('productoPresentaciones.index'));
    }

    /**
     * Display the specified ProductoPresentacione.
     */
    public function show($id)
    {
        /** @var ProductoPresentacione $productoPresentacione */
        $productoPresentacione = ProductoPresentacione::find($id);

        if (empty($productoPresentacione)) {
            Flash::error('Producto Presentacione not found');

            return redirect(route('productoPresentaciones.index'));
        }

        return view('admin.producto_presentaciones.show')->with('productoPresentacione', $productoPresentacione);
    }

    /**
     * Show the form for editing the specified ProductoPresentacione.
     */
    public function edit($id)
    {
        /** @var ProductoPresentacione $productoPresentacione */
        $productoPresentacione = ProductoPresentacione::find($id);

        if (empty($productoPresentacione)) {
            Flash::error('Producto Presentacione not found');

            return redirect(route('productoPresentaciones.index'));
        }

        return view('admin.producto_presentaciones.edit')->with('productoPresentacione', $productoPresentacione);
    }

    /**
     * Update the specified ProductoPresentacione in storage.
     */
    public function update($id, UpdateProductoPresentacioneRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var ProductoPresentacione $productoPresentacione */
            $productoPresentacione = ProductoPresentacione::find($id);

            if (empty($productoPresentacione)) {
            Flash::error('Producto Presentacione not found');

            return redirect(route('productoPresentaciones.index'));
        }

            $productoPresentacione->fill($request->all());
            $productoPresentacione->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoPresentacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto Presentacione updated successfully.');

        return redirect(route('productoPresentaciones.index'));
    }

    /**
     * Remove the specified ProductoPresentacione from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var ProductoPresentacione $productoPresentacione */
            $productoPresentacione = ProductoPresentacione::find($id);

            if (empty($productoPresentacione)) {
            Flash::error('Producto Presentacione not found');

            return redirect(route('productoPresentaciones.index'));
        }

            $productoPresentacione->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoPresentacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto Presentacione deleted successfully.');

        return redirect(route('productoPresentaciones.index'));
    }
}
