<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateClienteTipoRequest;
use App\Http\Requests\UpdateClienteTipoRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\ClienteTipo;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class ClienteTipoController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:clienteTipos.show')->only(['index', 'show']);
        $this->middleware('can:clienteTipos.create')->only(['create', 'store']);
        $this->middleware('can:clienteTipos.edit')->only(['edit', 'update']);
        $this->middleware('can:clienteTipos.delete')->only('destroy');
    }

    /**
     * Display a listing of the ClienteTipo.
     */
    public function index(Request $request)
    {
        return view('admin.cliente_tipos.index');
    }

    /**
     * Show the form for creating a new ClienteTipo.
     */
    public function create()
    {
        return view('admin.cliente_tipos.create');
    }

    /**
     * Store a newly created ClienteTipo in storage.
     */
    public function store(CreateClienteTipoRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var ClienteTipo $clienteTipo */
            $clienteTipo = ClienteTipo::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteTipo::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Tipo saved successfully.');

        return redirect(route('clienteTipos.index'));
    }

    /**
     * Display the specified ClienteTipo.
     */
    public function show($id)
    {
        /** @var ClienteTipo $clienteTipo */
        $clienteTipo = ClienteTipo::find($id);

        if (empty($clienteTipo)) {
            Flash::error('Cliente Tipo not found');

            return redirect(route('clienteTipos.index'));
        }

        return view('admin.cliente_tipos.show')->with('clienteTipo', $clienteTipo);
    }

    /**
     * Show the form for editing the specified ClienteTipo.
     */
    public function edit($id)
    {
        /** @var ClienteTipo $clienteTipo */
        $clienteTipo = ClienteTipo::find($id);

        if (empty($clienteTipo)) {
            Flash::error('Cliente Tipo not found');

            return redirect(route('clienteTipos.index'));
        }

        return view('admin.cliente_tipos.edit')->with('clienteTipo', $clienteTipo);
    }

    /**
     * Update the specified ClienteTipo in storage.
     */
    public function update($id, UpdateClienteTipoRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var ClienteTipo $clienteTipo */
            $clienteTipo = ClienteTipo::find($id);

            if (empty($clienteTipo)) {
            Flash::error('Cliente Tipo not found');

            return redirect(route('clienteTipos.index'));
        }

            $clienteTipo->fill($request->all());
            $clienteTipo->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteTipo::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Tipo updated successfully.');

        return redirect(route('clienteTipos.index'));
    }

    /**
     * Remove the specified ClienteTipo from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var ClienteTipo $clienteTipo */
            $clienteTipo = ClienteTipo::find($id);

            if (empty($clienteTipo)) {
            Flash::error('Cliente Tipo not found');

            return redirect(route('clienteTipos.index'));
        }

            $clienteTipo->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteTipo::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Tipo deleted successfully.');

        return redirect(route('clienteTipos.index'));
    }
}
