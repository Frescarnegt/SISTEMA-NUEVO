<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateClienteHorarioRequest;
use App\Http\Requests\UpdateClienteHorarioRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\ClienteHorario;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class ClienteHorarioController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:clienteHorarios.show')->only(['index', 'show']);
        $this->middleware('can:clienteHorarios.create')->only(['create', 'store']);
        $this->middleware('can:clienteHorarios.edit')->only(['edit', 'update']);
        $this->middleware('can:clienteHorarios.delete')->only('destroy');
    }

    /**
     * Display a listing of the ClienteHorario.
     */
    public function index(Request $request)
    {
        return view('admin.cliente_horarios.index');
    }

    /**
     * Show the form for creating a new ClienteHorario.
     */
    public function create()
    {
        return view('admin.cliente_horarios.create');
    }

    /**
     * Store a newly created ClienteHorario in storage.
     */
    public function store(CreateClienteHorarioRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var ClienteHorario $clienteHorario */
            $clienteHorario = ClienteHorario::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteHorario::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Horario saved successfully.');

        return redirect(route('clienteHorarios.index'));
    }

    /**
     * Display the specified ClienteHorario.
     */
    public function show($id)
    {
        /** @var ClienteHorario $clienteHorario */
        $clienteHorario = ClienteHorario::find($id);

        if (empty($clienteHorario)) {
            Flash::error('Cliente Horario not found');

            return redirect(route('clienteHorarios.index'));
        }

        return view('admin.cliente_horarios.show')->with('clienteHorario', $clienteHorario);
    }

    /**
     * Show the form for editing the specified ClienteHorario.
     */
    public function edit($id)
    {
        /** @var ClienteHorario $clienteHorario */
        $clienteHorario = ClienteHorario::find($id);

        if (empty($clienteHorario)) {
            Flash::error('Cliente Horario not found');

            return redirect(route('clienteHorarios.index'));
        }

        return view('admin.cliente_horarios.edit')->with('clienteHorario', $clienteHorario);
    }

    /**
     * Update the specified ClienteHorario in storage.
     */
    public function update($id, UpdateClienteHorarioRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var ClienteHorario $clienteHorario */
            $clienteHorario = ClienteHorario::find($id);

            if (empty($clienteHorario)) {
            Flash::error('Cliente Horario not found');

            return redirect(route('clienteHorarios.index'));
        }

            $clienteHorario->fill($request->all());
            $clienteHorario->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteHorario::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Horario updated successfully.');

        return redirect(route('clienteHorarios.index'));
    }

    /**
     * Remove the specified ClienteHorario from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var ClienteHorario $clienteHorario */
            $clienteHorario = ClienteHorario::find($id);

            if (empty($clienteHorario)) {
            Flash::error('Cliente Horario not found');

            return redirect(route('clienteHorarios.index'));
        }

            $clienteHorario->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ClienteHorario::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cliente Horario deleted successfully.');

        return redirect(route('clienteHorarios.index'));
    }
}
