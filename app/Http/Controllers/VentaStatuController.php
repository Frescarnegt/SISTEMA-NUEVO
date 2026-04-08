<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateVentaStatuRequest;
use App\Http\Requests\UpdateVentaStatuRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\VentaStatu;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class VentaStatuController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:ventaStatus.show')->only(['index', 'show']);
        $this->middleware('can:ventaStatus.create')->only(['create', 'store']);
        $this->middleware('can:ventaStatus.edit')->only(['edit', 'update']);
        $this->middleware('can:ventaStatus.delete')->only('destroy');
    }

    /**
     * Display a listing of the VentaStatu.
     */
    public function index(Request $request)
    {
        return view('admin.venta_status.index');
    }

    /**
     * Show the form for creating a new VentaStatu.
     */
    public function create()
    {
        return view('admin.venta_status.create');
    }

    /**
     * Store a newly created VentaStatu in storage.
     */
    public function store(CreateVentaStatuRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var VentaStatu $ventaStatu */
            $ventaStatu = VentaStatu::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => VentaStatu::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Venta Statu saved successfully.');

        return redirect(route('ventaStatus.index'));
    }

    /**
     * Display the specified VentaStatu.
     */
    public function show($id)
    {
        /** @var VentaStatu $ventaStatu */
        $ventaStatu = VentaStatu::find($id);

        if (empty($ventaStatu)) {
            Flash::error('Venta Statu not found');

            return redirect(route('ventaStatus.index'));
        }

        return view('admin.venta_status.show')->with('ventaStatu', $ventaStatu);
    }

    /**
     * Show the form for editing the specified VentaStatu.
     */
    public function edit($id)
    {
        /** @var VentaStatu $ventaStatu */
        $ventaStatu = VentaStatu::find($id);

        if (empty($ventaStatu)) {
            Flash::error('Venta Statu not found');

            return redirect(route('ventaStatus.index'));
        }

        return view('admin.venta_status.edit')->with('ventaStatu', $ventaStatu);
    }

    /**
     * Update the specified VentaStatu in storage.
     */
    public function update($id, UpdateVentaStatuRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var VentaStatu $ventaStatu */
            $ventaStatu = VentaStatu::find($id);

            if (empty($ventaStatu)) {
            Flash::error('Venta Statu not found');

            return redirect(route('ventaStatus.index'));
        }

            $ventaStatu->fill($request->all());
            $ventaStatu->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => VentaStatu::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Venta Statu updated successfully.');

        return redirect(route('ventaStatus.index'));
    }

    /**
     * Remove the specified VentaStatu from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var VentaStatu $ventaStatu */
            $ventaStatu = VentaStatu::find($id);

            if (empty($ventaStatu)) {
            Flash::error('Venta Statu not found');

            return redirect(route('ventaStatus.index'));
        }

            $ventaStatu->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => VentaStatu::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Venta Statu deleted successfully.');

        return redirect(route('ventaStatus.index'));
    }
}
