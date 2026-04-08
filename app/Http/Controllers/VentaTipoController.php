<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateVentaTipoRequest;
use App\Http\Requests\UpdateVentaTipoRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\VentaTipo;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class VentaTipoController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:ventaTipos.show')->only(['index', 'show']);
        $this->middleware('can:ventaTipos.create')->only(['create', 'store']);
        $this->middleware('can:ventaTipos.edit')->only(['edit', 'update']);
        $this->middleware('can:ventaTipos.delete')->only('destroy');
    }

    /**
     * Display a listing of the VentaTipo.
     */
    public function index(Request $request)
    {
        return view('admin.venta_tipos.index');
    }

    /**
     * Show the form for creating a new VentaTipo.
     */
    public function create()
    {
        return view('admin.venta_tipos.create');
    }

    /**
     * Store a newly created VentaTipo in storage.
     */
    public function store(CreateVentaTipoRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var VentaTipo $ventaTipo */
            $ventaTipo = VentaTipo::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => VentaTipo::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Venta Tipo saved successfully.');

        return redirect(route('ventaTipos.index'));
    }

    /**
     * Display the specified VentaTipo.
     */
    public function show($id)
    {
        /** @var VentaTipo $ventaTipo */
        $ventaTipo = VentaTipo::find($id);

        if (empty($ventaTipo)) {
            Flash::error('Venta Tipo not found');

            return redirect(route('ventaTipos.index'));
        }

        return view('admin.venta_tipos.show')->with('ventaTipo', $ventaTipo);
    }

    /**
     * Show the form for editing the specified VentaTipo.
     */
    public function edit($id)
    {
        /** @var VentaTipo $ventaTipo */
        $ventaTipo = VentaTipo::find($id);

        if (empty($ventaTipo)) {
            Flash::error('Venta Tipo not found');

            return redirect(route('ventaTipos.index'));
        }

        return view('admin.venta_tipos.edit')->with('ventaTipo', $ventaTipo);
    }

    /**
     * Update the specified VentaTipo in storage.
     */
    public function update($id, UpdateVentaTipoRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var VentaTipo $ventaTipo */
            $ventaTipo = VentaTipo::find($id);

            if (empty($ventaTipo)) {
            Flash::error('Venta Tipo not found');

            return redirect(route('ventaTipos.index'));
        }

            $ventaTipo->fill($request->all());
            $ventaTipo->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => VentaTipo::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Venta Tipo updated successfully.');

        return redirect(route('ventaTipos.index'));
    }

    /**
     * Remove the specified VentaTipo from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var VentaTipo $ventaTipo */
            $ventaTipo = VentaTipo::find($id);

            if (empty($ventaTipo)) {
            Flash::error('Venta Tipo not found');

            return redirect(route('ventaTipos.index'));
        }

            $ventaTipo->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => VentaTipo::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Venta Tipo deleted successfully.');

        return redirect(route('ventaTipos.index'));
    }
}
