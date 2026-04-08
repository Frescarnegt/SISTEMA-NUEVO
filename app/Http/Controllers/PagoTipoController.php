<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreatePagoTipoRequest;
use App\Http\Requests\UpdatePagoTipoRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\PagoTipo;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class PagoTipoController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:pagoTipos.show')->only(['index', 'show']);
        $this->middleware('can:pagoTipos.create')->only(['create', 'store']);
        $this->middleware('can:pagoTipos.edit')->only(['edit', 'update']);
        $this->middleware('can:pagoTipos.delete')->only('destroy');
    }

    /**
     * Display a listing of the PagoTipo.
     */
    public function index(Request $request)
    {
        return view('admin.pago_tipos.index');
    }

    /**
     * Show the form for creating a new PagoTipo.
     */
    public function create()
    {
        return view('admin.pago_tipos.create');
    }

    /**
     * Store a newly created PagoTipo in storage.
     */
    public function store(CreatePagoTipoRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var PagoTipo $pagoTipo */
            $pagoTipo = PagoTipo::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => PagoTipo::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Pago Tipo saved successfully.');

        return redirect(route('pagoTipos.index'));
    }

    /**
     * Display the specified PagoTipo.
     */
    public function show($id)
    {
        /** @var PagoTipo $pagoTipo */
        $pagoTipo = PagoTipo::find($id);

        if (empty($pagoTipo)) {
            Flash::error('Pago Tipo not found');

            return redirect(route('pagoTipos.index'));
        }

        return view('admin.pago_tipos.show')->with('pagoTipo', $pagoTipo);
    }

    /**
     * Show the form for editing the specified PagoTipo.
     */
    public function edit($id)
    {
        /** @var PagoTipo $pagoTipo */
        $pagoTipo = PagoTipo::find($id);

        if (empty($pagoTipo)) {
            Flash::error('Pago Tipo not found');

            return redirect(route('pagoTipos.index'));
        }

        return view('admin.pago_tipos.edit')->with('pagoTipo', $pagoTipo);
    }

    /**
     * Update the specified PagoTipo in storage.
     */
    public function update($id, UpdatePagoTipoRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var PagoTipo $pagoTipo */
            $pagoTipo = PagoTipo::find($id);

            if (empty($pagoTipo)) {
            Flash::error('Pago Tipo not found');

            return redirect(route('pagoTipos.index'));
        }

            $pagoTipo->fill($request->all());
            $pagoTipo->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => PagoTipo::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Pago Tipo updated successfully.');

        return redirect(route('pagoTipos.index'));
    }

    /**
     * Remove the specified PagoTipo from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var PagoTipo $pagoTipo */
            $pagoTipo = PagoTipo::find($id);

            if (empty($pagoTipo)) {
            Flash::error('Pago Tipo not found');

            return redirect(route('pagoTipos.index'));
        }

            $pagoTipo->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => PagoTipo::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Pago Tipo deleted successfully.');

        return redirect(route('pagoTipos.index'));
    }
}
