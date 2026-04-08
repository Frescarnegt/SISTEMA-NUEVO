<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCorteRequest;
use App\Http\Requests\UpdateCorteRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\Corte;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class CorteController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:cortes.show')->only(['index', 'show']);
        $this->middleware('can:cortes.create')->only(['create', 'store']);
        $this->middleware('can:cortes.edit')->only(['edit', 'update']);
        $this->middleware('can:cortes.delete')->only('destroy');
    }

    /**
     * Display a listing of the Corte.
     */
    public function index(Request $request)
    {
        return view('admin.cortes.index');
    }

    /**
     * Show the form for creating a new Corte.
     */
    public function create()
    {
        return view('admin.cortes.create');
    }

    /**
     * Store a newly created Corte in storage.
     */
    public function store(CreateCorteRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var Corte $corte */
            $corte = Corte::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Corte::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Corte saved successfully.');

        return redirect(route('cortes.index'));
    }

    /**
     * Display the specified Corte.
     */
    public function show($id)
    {
        /** @var Corte $corte */
        $corte = Corte::find($id);

        if (empty($corte)) {
            Flash::error('Corte not found');

            return redirect(route('cortes.index'));
        }

        return view('admin.cortes.show')->with('corte', $corte);
    }

    /**
     * Show the form for editing the specified Corte.
     */
    public function edit($id)
    {
        /** @var Corte $corte */
        $corte = Corte::find($id);

        if (empty($corte)) {
            Flash::error('Corte not found');

            return redirect(route('cortes.index'));
        }

        return view('admin.cortes.edit')->with('corte', $corte);
    }

    /**
     * Update the specified Corte in storage.
     */
    public function update($id, UpdateCorteRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Corte $corte */
            $corte = Corte::find($id);

            if (empty($corte)) {
            Flash::error('Corte not found');

            return redirect(route('cortes.index'));
        }

            $corte->fill($request->all());
            $corte->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Corte::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Corte updated successfully.');

        return redirect(route('cortes.index'));
    }

    /**
     * Remove the specified Corte from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var Corte $corte */
            $corte = Corte::find($id);

            if (empty($corte)) {
            Flash::error('Corte not found');

            return redirect(route('cortes.index'));
        }

            $corte->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Corte::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Corte deleted successfully.');

        return redirect(route('cortes.index'));
    }
}
