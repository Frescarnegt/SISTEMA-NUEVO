<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAgenciaVirtualeRequest;
use App\Http\Requests\UpdateAgenciaVirtualeRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\AgenciaVirtuale;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class AgenciaVirtualeController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:agenciaVirtuales.show')->only(['index', 'show']);
        $this->middleware('can:agenciaVirtuales.create')->only(['create', 'store']);
        $this->middleware('can:agenciaVirtuales.edit')->only(['edit', 'update']);
        $this->middleware('can:agenciaVirtuales.delete')->only('destroy');
    }

    /**
     * Display a listing of the AgenciaVirtuale.
     */
    public function index(Request $request)
    {
        return view('admin.agencia_virtuales.index');
    }

    /**
     * Show the form for creating a new AgenciaVirtuale.
     */
    public function create()
    {
        return view('admin.agencia_virtuales.create');
    }

    /**
     * Store a newly created AgenciaVirtuale in storage.
     */
    public function store(CreateAgenciaVirtualeRequest $request)
    {

        $agencias_count = AgenciaVirtuale::count();

        $input = $request->all();

        if($agencias_count == 0){
            
            try {
                DB::beginTransaction();

                /** @var AgenciaVirtuale $agenciaVirtuale */
                $agenciaVirtuale = AgenciaVirtuale::create($input);

            } catch (\Exception $exception) {
                DB::rollBack();
                LogErrore::create([
                    'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                    'modelo' => AgenciaVirtuale::class,
                    'user_id' => auth()->user()->id,
                    'sede_id' => session('sede_selected')[0] ?? null,
                    'punto_venta_id' => session('punto_venta_selected') ?? null,
                ]);
                Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
            }
            DB::commit();

            Flash::success('Agencia Virtuale saved successfully.');

            return redirect(route('agenciaVirtuales.index'));
        }else{
            Flash::error('Ya existe una agencia virtual');
            return redirect(route('agenciaVirtuales.index'));
        }
    }

    /**
     * Display the specified AgenciaVirtuale.
     */
    public function show($id)
    {
        /** @var AgenciaVirtuale $agenciaVirtuale */
        $agenciaVirtuale = AgenciaVirtuale::find($id);

        if (empty($agenciaVirtuale)) {
            Flash::error('Agencia Virtuale not found');

            return redirect(route('agenciaVirtuales.index'));
        }

        return view('admin.agencia_virtuales.show')->with('agenciaVirtuale', $agenciaVirtuale);
    }

    /**
     * Show the form for editing the specified AgenciaVirtuale.
     */
    public function edit($id)
    {
        /** @var AgenciaVirtuale $agenciaVirtuale */
        $agenciaVirtuale = AgenciaVirtuale::find($id);

        if (empty($agenciaVirtuale)) {
            Flash::error('Agencia Virtuale not found');

            return redirect(route('agenciaVirtuales.index'));
        }

        return view('admin.agencia_virtuales.edit')->with('agenciaVirtuale', $agenciaVirtuale);
    }

    /**
     * Update the specified AgenciaVirtuale in storage.
     */
    public function update($id, UpdateAgenciaVirtualeRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var AgenciaVirtuale $agenciaVirtuale */
            $agenciaVirtuale = AgenciaVirtuale::find($id);

            if (empty($agenciaVirtuale)) {
            Flash::error('Agencia Virtuale not found');

            return redirect(route('agenciaVirtuales.index'));
        }

            $agenciaVirtuale->fill($request->all());
            $agenciaVirtuale->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => AgenciaVirtuale::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Agencia Virtuale updated successfully.');

        return redirect(route('agenciaVirtuales.index'));
    }

    /**
     * Remove the specified AgenciaVirtuale from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var AgenciaVirtuale $agenciaVirtuale */
            $agenciaVirtuale = AgenciaVirtuale::find($id);

            if (empty($agenciaVirtuale)) {
            Flash::error('Agencia Virtuale not found');

            return redirect(route('agenciaVirtuales.index'));
        }

            $agenciaVirtuale->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => AgenciaVirtuale::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Agencia Virtuale deleted successfully.');

        return redirect(route('agenciaVirtuales.index'));
    }
}
