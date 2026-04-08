<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAsignarPilotoEnvioRequest;
use App\Http\Requests\UpdateAsignarPilotoEnvioRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\AsignarPilotoEnvio;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class AsignarPilotoEnvioController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:asignarPilotoEnvios.show')->only(['index', 'show']);
        $this->middleware('can:asignarPilotoEnvios.create')->only(['create', 'store']);
        $this->middleware('can:asignarPilotoEnvios.edit')->only(['edit', 'update']);
        $this->middleware('can:asignarPilotoEnvios.delete')->only('destroy');
    }

    /**
     * Display a listing of the AsignarPilotoEnvio.
     */
    public function index(Request $request)
    {
        return view('admin.asignar_piloto_envios.index');
    }

    /**
     * Show the form for creating a new AsignarPilotoEnvio.
     */
    public function create()
    {
        return view('admin.asignar_piloto_envios.create');
    }

    /**
     * Store a newly created AsignarPilotoEnvio in storage.
     */
    public function store(CreateAsignarPilotoEnvioRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var AsignarPilotoEnvio $asignarPilotoEnvio */
            $asignarPilotoEnvio = AsignarPilotoEnvio::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => AsignarPilotoEnvio::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Asignar Piloto Envio saved successfully.');

        return redirect(route('asignarPilotoEnvios.index'));
    }

    /**
     * Display the specified AsignarPilotoEnvio.
     */
    public function show($id)
    {
        /** @var AsignarPilotoEnvio $asignarPilotoEnvio */
        $asignarPilotoEnvio = AsignarPilotoEnvio::find($id);

        if (empty($asignarPilotoEnvio)) {
            Flash::error('Asignar Piloto Envio not found');

            return redirect(route('asignarPilotoEnvios.index'));
        }

        return view('admin.asignar_piloto_envios.show')->with('asignarPilotoEnvio', $asignarPilotoEnvio);
    }

    /**
     * Show the form for editing the specified AsignarPilotoEnvio.
     */
    public function edit($id)
    {
        /** @var AsignarPilotoEnvio $asignarPilotoEnvio */
        $asignarPilotoEnvio = AsignarPilotoEnvio::find($id);

        if (empty($asignarPilotoEnvio)) {
            Flash::error('Asignar Piloto Envio not found');

            return redirect(route('asignarPilotoEnvios.index'));
        }

        return view('admin.asignar_piloto_envios.edit')->with('asignarPilotoEnvio', $asignarPilotoEnvio);
    }

    /**
     * Update the specified AsignarPilotoEnvio in storage.
     */
    public function update($id, UpdateAsignarPilotoEnvioRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var AsignarPilotoEnvio $asignarPilotoEnvio */
            $asignarPilotoEnvio = AsignarPilotoEnvio::find($id);

            if (empty($asignarPilotoEnvio)) {
            Flash::error('Asignar Piloto Envio not found');

            return redirect(route('asignarPilotoEnvios.index'));
        }

            $asignarPilotoEnvio->fill($request->all());
            $asignarPilotoEnvio->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => AsignarPilotoEnvio::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Asignar Piloto Envio updated successfully.');

        return redirect(route('asignarPilotoEnvios.index'));
    }

    /**
     * Remove the specified AsignarPilotoEnvio from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var AsignarPilotoEnvio $asignarPilotoEnvio */
            $asignarPilotoEnvio = AsignarPilotoEnvio::find($id);

            if (empty($asignarPilotoEnvio)) {
            Flash::error('Asignar Piloto Envio not found');

            return redirect(route('asignarPilotoEnvios.index'));
        }

            $asignarPilotoEnvio->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => AsignarPilotoEnvio::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Asignar Piloto Envio deleted successfully.');

        return redirect(route('asignarPilotoEnvios.index'));
    }
}
