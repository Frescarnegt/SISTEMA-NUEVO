<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductoEmpaqueRequest;
use App\Http\Requests\UpdateProductoEmpaqueRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\ProductoEmpaque;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class ProductoEmpaqueController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:productoEmpaques.show')->only(['index', 'show']);
        $this->middleware('can:productoEmpaques.create')->only(['create', 'store']);
        $this->middleware('can:productoEmpaques.edit')->only(['edit', 'update']);
        $this->middleware('can:productoEmpaques.delete')->only('destroy');
    }

    /**
     * Display a listing of the ProductoEmpaque.
     */
    public function index(Request $request)
    {
        return view('admin.producto_empaques.index');
    }

    /**
     * Show the form for creating a new ProductoEmpaque.
     */
    public function create()
    {
        return view('admin.producto_empaques.create');
    }

    /**
     * Store a newly created ProductoEmpaque in storage.
     */
    public function store(CreateProductoEmpaqueRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var ProductoEmpaque $productoEmpaque */
            $productoEmpaque = ProductoEmpaque::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoEmpaque::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto Empaque saved successfully.');

        return redirect(route('productoEmpaques.index'));
    }

    /**
     * Display the specified ProductoEmpaque.
     */
    public function show($id)
    {
        /** @var ProductoEmpaque $productoEmpaque */
        $productoEmpaque = ProductoEmpaque::find($id);

        if (empty($productoEmpaque)) {
            Flash::error('Producto Empaque not found');

            return redirect(route('productoEmpaques.index'));
        }

        return view('admin.producto_empaques.show')->with('productoEmpaque', $productoEmpaque);
    }

    /**
     * Show the form for editing the specified ProductoEmpaque.
     */
    public function edit($id)
    {
        /** @var ProductoEmpaque $productoEmpaque */
        $productoEmpaque = ProductoEmpaque::find($id);

        if (empty($productoEmpaque)) {
            Flash::error('Producto Empaque not found');

            return redirect(route('productoEmpaques.index'));
        }

        return view('admin.producto_empaques.edit')->with('productoEmpaque', $productoEmpaque);
    }

    /**
     * Update the specified ProductoEmpaque in storage.
     */
    public function update($id, UpdateProductoEmpaqueRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var ProductoEmpaque $productoEmpaque */
            $productoEmpaque = ProductoEmpaque::find($id);

            if (empty($productoEmpaque)) {
            Flash::error('Producto Empaque not found');

            return redirect(route('productoEmpaques.index'));
        }

            $productoEmpaque->fill($request->all());
            $productoEmpaque->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoEmpaque::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto Empaque updated successfully.');

        return redirect(route('productoEmpaques.index'));
    }

    /**
     * Remove the specified ProductoEmpaque from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var ProductoEmpaque $productoEmpaque */
            $productoEmpaque = ProductoEmpaque::find($id);

            if (empty($productoEmpaque)) {
            Flash::error('Producto Empaque not found');

            return redirect(route('productoEmpaques.index'));
        }

            $productoEmpaque->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoEmpaque::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Producto Empaque deleted successfully.');

        return redirect(route('productoEmpaques.index'));
    }
}
