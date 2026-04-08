<?php

namespace App\Http\Controllers;

use App\Models\LogErrore;
use App\Fel\AgenciaVirtualApi;
use Laracasts\Flash\Flash;;
use Illuminate\Http\Request;
use App\Models\AgenciaVirtuale;
use App\Models\FacturaElectronica;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AppBaseController;
use App\Http\Requests\CreateFacturaElectronicaRequest;
use App\Http\Requests\UpdateFacturaElectronicaRequest;
use Exception;

class FacturaElectronicaController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:facturaElectronicas.show')->only(['index', 'show']);
        $this->middleware('can:facturaElectronicas.create')->only(['create', 'store']);
        $this->middleware('can:facturaElectronicas.edit')->only(['edit', 'update']);
        $this->middleware('can:facturaElectronicas.delete')->only('destroy');
    }

    /**
     * Display a listing of the FacturaElectronica.
     */
    public function index(Request $request)
    {
        return view('admin.factura_electronicas.index');
    }

    /**
     * Show the form for creating a new FacturaElectronica.
     */
    public function create()
    {
        return view('admin.factura_electronicas.create');
    }

    /**
     * Store a newly created FacturaElectronica in storage.
     */
    public function store(CreateFacturaElectronicaRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var FacturaElectronica $facturaElectronica */
            $facturaElectronica = FacturaElectronica::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => FacturaElectronica::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Factura Electronica saved successfully.');

        return redirect(route('facturaElectronicas.index'));
    }

    /**
     * Display the specified FacturaElectronica.
     */
    public function show($id)
    {
        /** @var FacturaElectronica $facturaElectronica */
        $facturaElectronica = FacturaElectronica::find($id);

        if (empty($facturaElectronica)) {
            Flash::error('Factura Electronica not found');

            return redirect(route('facturaElectronicas.index'));
        }

        return view('admin.factura_electronicas.show')->with('facturaElectronica', $facturaElectronica);
    }

    /**
     * Show the form for editing the specified FacturaElectronica.
     */
    public function edit($id)
    {
        /** @var FacturaElectronica $facturaElectronica */
        $facturaElectronica = FacturaElectronica::find($id);

        if (empty($facturaElectronica)) {
            Flash::error('Factura Electronica not found');

            return redirect(route('facturaElectronicas.index'));
        }

        return view('admin.factura_electronicas.edit')->with('facturaElectronica', $facturaElectronica);
    }

    /**
     * Update the specified FacturaElectronica in storage.
     */
    public function update($id, UpdateFacturaElectronicaRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var FacturaElectronica $facturaElectronica */
            $facturaElectronica = FacturaElectronica::find($id);

            if (empty($facturaElectronica)) {
            Flash::error('Factura Electronica not found');

            return redirect(route('facturaElectronicas.index'));
        }

            $facturaElectronica->fill($request->all());
            $facturaElectronica->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => FacturaElectronica::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Factura Electronica updated successfully.');

        return redirect(route('facturaElectronicas.index'));
    }

    /**
     * Remove the specified FacturaElectronica from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var FacturaElectronica $facturaElectronica */
            $facturaElectronica = FacturaElectronica::find($id);



            if (empty($facturaElectronica)) {
            Flash::error('Factura Electronica not found');

            return redirect(route('facturaElectronicas.index'));
        }

            $eliminarFel = $this->eliminarFel(
                $facturaElectronica->numero_autorizacion,
                $facturaElectronica->nit_receptor,
                'Anulacion de factura electronica por parte del usuario ' . auth()->user()->name
            );

            if(isset($fel_respuesta->faseId)){
                $facturaElectronica->delete();
            }else{
                new \Exception('Error al eliminar la factura electronica: ' . $eliminarFel);
            }
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => FacturaElectronica::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Factura Electronica deleted successfully.');

        return redirect(route('facturaElectronicas.index'));
    }

    public function eliminarFel($numeroAutorizacion,$nitReceptor,$observacion){

        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;

        $agencia_virtual = new AgenciaVirtualApi($nit, $pass, $passFel);

        $respuesta = $agencia_virtual->anularDte($numeroAutorizacion, $nitReceptor, $observacion);

        if($respuesta['success']){
            return $respuesta['faseId'];
        }

        return $respuesta;
    }
}
