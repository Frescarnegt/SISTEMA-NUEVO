<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateClienteProductoPrecioRequest;
use App\Http\Requests\UpdateClienteProductoPrecioRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\ClienteProductoPrecio;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class ClienteProductoPrecioController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:clienteProductoPrecios.show')->only(['index', 'show']);
        $this->middleware('can:clienteProductoPrecios.create')->only(['create', 'store']);
        $this->middleware('can:clienteProductoPrecios.edit')->only(['edit', 'update']);
        $this->middleware('can:clienteProductoPrecios.delete')->only('destroy');
    }

    /**
     * Display a listing of the ClienteProductoPrecio.
     */
    public function index(Request $request)
    {
        return view('admin.cliente_producto_precios.index');
    }

    /**
     * Show the form for creating a new ClienteProductoPrecio.
     */
    public function create()
    {
        return view('admin.cliente_producto_precios.create');
    }

    /**
     * Store a newly created ClienteProductoPrecio in storage.
     */
    public function store(CreateClienteProductoPrecioRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var ClienteProductoPrecio $clienteProductoPrecio */
            $clienteProductoPrecio = ClienteProductoPrecio::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteProductoPrecio::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Producto Precio saved successfully.');

        return redirect(route('clienteProductoPrecios.index'));
    }

    /**
     * Display the specified ClienteProductoPrecio.
     */
    public function show($id)
    {
        /** @var ClienteProductoPrecio $clienteProductoPrecio */
        $clienteProductoPrecio = ClienteProductoPrecio::find($id);

        if (empty($clienteProductoPrecio)) {
            Flash::error('Cliente Producto Precio not found');

            return redirect(route('clienteProductoPrecios.index'));
        }

        return view('admin.cliente_producto_precios.show')->with('clienteProductoPrecio', $clienteProductoPrecio);
    }

    /**
     * Show the form for editing the specified ClienteProductoPrecio.
     */
    public function edit($id)
    {
        /** @var ClienteProductoPrecio $clienteProductoPrecio */
        $clienteProductoPrecio = ClienteProductoPrecio::find($id);

        if (empty($clienteProductoPrecio)) {
            Flash::error('Cliente Producto Precio not found');

            return redirect(route('clienteProductoPrecios.index'));
        }

        return view('admin.cliente_producto_precios.edit')->with('clienteProductoPrecio', $clienteProductoPrecio);
    }

    /**
     * Update the specified ClienteProductoPrecio in storage.
     */
    public function update($id, UpdateClienteProductoPrecioRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var ClienteProductoPrecio $clienteProductoPrecio */
            $clienteProductoPrecio = ClienteProductoPrecio::find($id);

            if (empty($clienteProductoPrecio)) {
            Flash::error('Cliente Producto Precio not found');

            return redirect(route('clienteProductoPrecios.index'));
        }

            $clienteProductoPrecio->fill($request->all());
            $clienteProductoPrecio->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteProductoPrecio::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Producto Precio updated successfully.');

        return redirect(route('clienteProductoPrecios.index'));
    }

    /**
     * Remove the specified ClienteProductoPrecio from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var ClienteProductoPrecio $clienteProductoPrecio */
            $clienteProductoPrecio = ClienteProductoPrecio::find($id);

            if (empty($clienteProductoPrecio)) {
            Flash::error('Cliente Producto Precio not found');

            return redirect(route('clienteProductoPrecios.index'));
        }

            $clienteProductoPrecio->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteProductoPrecio::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Producto Precio deleted successfully.');

        return redirect(route('clienteProductoPrecios.index'));
    }
}
