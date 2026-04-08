<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateLogErroreRequest;
use App\Http\Requests\UpdateLogErroreRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class LogErroreController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:logErrores.show')->only(['index', 'show']);
        $this->middleware('can:logErrores.create')->only(['create', 'store']);
        $this->middleware('can:logErrores.edit')->only(['edit', 'update']);
        $this->middleware('can:logErrores.delete')->only('destroy');
    }

    /**
     * Display a listing of the LogErrore.
     */
    public function index(Request $request)
    {
        return view('admin.log_errores.index');
    }

    /**
     * Show the form for creating a new LogErrore.
     */
    public function create()
    {
        return view('admin.log_errores.create');
    }

    /**
     * Store a newly created LogErrore in storage.
     */
    public function store(CreateLogErroreRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var LogErrore $logErrore */
            $logErrore = LogErrore::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => LogErrore::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Log Errore saved successfully.');

        return redirect(route('logErrores.index'));
    }

    /**
     * Display the specified LogErrore.
     */
    public function show($id)
    {
        /** @var LogErrore $logErrore */
        $logErrore = LogErrore::find($id);

        if (empty($logErrore)) {
            Flash::error('Log Errore not found');

            return redirect(route('logErrores.index'));
        }

        return view('admin.log_errores.show')->with('logErrore', $logErrore);
    }

    /**
     * Show the form for editing the specified LogErrore.
     */
    public function edit($id)
    {
        /** @var LogErrore $logErrore */
        $logErrore = LogErrore::find($id);

        if (empty($logErrore)) {
            Flash::error('Log Errore not found');

            return redirect(route('logErrores.index'));
        }

        return view('admin.log_errores.edit')->with('logErrore', $logErrore);
    }

    /**
     * Update the specified LogErrore in storage.
     */
    public function update($id, UpdateLogErroreRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var LogErrore $logErrore */
            $logErrore = LogErrore::find($id);

            if (empty($logErrore)) {
            Flash::error('Log Errore not found');

            return redirect(route('logErrores.index'));
        }

            $logErrore->fill($request->all());
            $logErrore->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => LogErrore::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Log Errore updated successfully.');

        return redirect(route('logErrores.index'));
    }

    /**
     * Remove the specified LogErrore from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var LogErrore $logErrore */
            $logErrore = LogErrore::find($id);

            if (empty($logErrore)) {
            Flash::error('Log Errore not found');

            return redirect(route('logErrores.index'));
        }

            $logErrore->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => LogErrore::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Log Errore deleted successfully.');

        return redirect(route('logErrores.index'));
    }

    public function truncateAll(){
        
        try {
            LogErrore::truncate();
        } catch (\Exception $exception) {
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => LogErrore::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }

        Flash::success('Log Errore deleted successfully.');

        return redirect(route('logErrores.index'));
    }
}
