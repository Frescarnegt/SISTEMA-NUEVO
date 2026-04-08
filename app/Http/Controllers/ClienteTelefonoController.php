<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateClienteTelefonoRequest;
use App\Http\Requests\UpdateClienteTelefonoRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\ClienteTelefono;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class ClienteTelefonoController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:clienteTelefonos.show')->only(['index', 'show']);
        $this->middleware('can:clienteTelefonos.create')->only(['create', 'store']);
        $this->middleware('can:clienteTelefonos.edit')->only(['edit', 'update']);
        $this->middleware('can:clienteTelefonos.delete')->only('destroy');
    }

    /**
     * Display a listing of the ClienteTelefono.
     */
    public function index(Request $request)
    {
        return view('admin.cliente_telefonos.index');
    }

    /**
     * Show the form for creating a new ClienteTelefono.
     */
    public function create()
    {
        return view('admin.cliente_telefonos.create');
    }

    /**
     * Store a newly created ClienteTelefono in storage.
     */
    public function store(CreateClienteTelefonoRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var ClienteTelefono $clienteTelefono */
            $clienteTelefono = ClienteTelefono::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteTelefono::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Telefono saved successfully.');

        return redirect(route('clienteTelefonos.index'));
    }

    /**
     * Display the specified ClienteTelefono.
     */
    public function show($id)
    {
        /** @var ClienteTelefono $clienteTelefono */
        $clienteTelefono = ClienteTelefono::find($id);

        if (empty($clienteTelefono)) {
            Flash::error('Cliente Telefono not found');

            return redirect(route('clienteTelefonos.index'));
        }

        return view('admin.cliente_telefonos.show')->with('clienteTelefono', $clienteTelefono);
    }

    /**
     * Show the form for editing the specified ClienteTelefono.
     */
    public function edit($id)
    {
        /** @var ClienteTelefono $clienteTelefono */
        $clienteTelefono = ClienteTelefono::find($id);

        if (empty($clienteTelefono)) {
            Flash::error('Cliente Telefono not found');

            return redirect(route('clienteTelefonos.index'));
        }

        return view('admin.cliente_telefonos.edit')->with('clienteTelefono', $clienteTelefono);
    }

    /**
     * Update the specified ClienteTelefono in storage.
     */
    public function update($id, UpdateClienteTelefonoRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var ClienteTelefono $clienteTelefono */
            $clienteTelefono = ClienteTelefono::find($id);

            if (empty($clienteTelefono)) {
            Flash::error('Cliente Telefono not found');

            return redirect(route('clienteTelefonos.index'));
        }

            $clienteTelefono->fill($request->all());
            $clienteTelefono->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteTelefono::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Telefono updated successfully.');

        return redirect(route('clienteTelefonos.index'));
    }

    /**
     * Remove the specified ClienteTelefono from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var ClienteTelefono $clienteTelefono */
            $clienteTelefono = ClienteTelefono::find($id);

            if (empty($clienteTelefono)) {
            Flash::error('Cliente Telefono not found');

            return redirect(route('clienteTelefonos.index'));
        }

            $clienteTelefono->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteTelefono::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Telefono deleted successfully.');

        return redirect(route('clienteTelefonos.index'));
    }
}
