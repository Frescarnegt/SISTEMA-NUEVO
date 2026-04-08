<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateClienteDireccioneRequest;
use App\Http\Requests\UpdateClienteDireccioneRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\ClienteDireccione;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class ClienteDireccioneController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:clienteDirecciones.show')->only(['index', 'show']);
        $this->middleware('can:clienteDirecciones.create')->only(['create', 'store']);
        $this->middleware('can:clienteDirecciones.edit')->only(['edit', 'update']);
        $this->middleware('can:clienteDirecciones.delete')->only('destroy');
    }

    /**
     * Display a listing of the ClienteDireccione.
     */
    public function index(Request $request)
    {
        return view('admin.cliente_direcciones.index');
    }

    /**
     * Show the form for creating a new ClienteDireccione.
     */
    public function create()
    {
        return view('admin.cliente_direcciones.create');
    }

    /**
     * Store a newly created ClienteDireccione in storage.
     */
    public function store(CreateClienteDireccioneRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var ClienteDireccione $clienteDireccione */
            $clienteDireccione = ClienteDireccione::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteDireccione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Direccione saved successfully.');

        return redirect(route('clienteDirecciones.index'));
    }

    /**
     * Display the specified ClienteDireccione.
     */
    public function show($id)
    {
        /** @var ClienteDireccione $clienteDireccione */
        $clienteDireccione = ClienteDireccione::find($id);

        if (empty($clienteDireccione)) {
            Flash::error('Cliente Direccione not found');

            return redirect(route('clienteDirecciones.index'));
        }

        return view('admin.cliente_direcciones.show')->with('clienteDireccione', $clienteDireccione);
    }

    /**
     * Show the form for editing the specified ClienteDireccione.
     */
    public function edit($id)
    {
        /** @var ClienteDireccione $clienteDireccione */
        $clienteDireccione = ClienteDireccione::find($id);

        if (empty($clienteDireccione)) {
            Flash::error('Cliente Direccione not found');

            return redirect(route('clienteDirecciones.index'));
        }

        return view('admin.cliente_direcciones.edit')->with('clienteDireccione', $clienteDireccione);
    }

    /**
     * Update the specified ClienteDireccione in storage.
     */
    public function update($id, UpdateClienteDireccioneRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var ClienteDireccione $clienteDireccione */
            $clienteDireccione = ClienteDireccione::find($id);

            if (empty($clienteDireccione)) {
            Flash::error('Cliente Direccione not found');

            return redirect(route('clienteDirecciones.index'));
        }

            $clienteDireccione->fill($request->all());
            $clienteDireccione->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteDireccione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Direccione updated successfully.');

        return redirect(route('clienteDirecciones.index'));
    }

    /**
     * Remove the specified ClienteDireccione from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var ClienteDireccione $clienteDireccione */
            $clienteDireccione = ClienteDireccione::find($id);

            if (empty($clienteDireccione)) {
            Flash::error('Cliente Direccione not found');

            return redirect(route('clienteDirecciones.index'));
        }

            $clienteDireccione->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteDireccione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Direccione deleted successfully.');

        return redirect(route('clienteDirecciones.index'));
    }
}
