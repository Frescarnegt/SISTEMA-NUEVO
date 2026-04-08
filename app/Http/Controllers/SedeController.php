<?php

namespace App\Http\Controllers;

use App\Models\Sede;
use App\Models\SedeUser;
use App\Models\LogErrore;
use Laracasts\Flash\Flash;;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\CreateSedeRequest;
use App\Http\Requests\UpdateSedeRequest;
use App\Http\Controllers\AppBaseController;

class SedeController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:sedes.show')->only(['index', 'show']);
        $this->middleware('can:sedes.create')->only(['create', 'store']);
        $this->middleware('can:sedes.edit')->only(['edit', 'update']);
        $this->middleware('can:sedes.delete')->only('destroy');
    }

    /**
     * Display a listing of the Sede.
     */
    public function index(Request $request)
    {
        return view('admin.sedes.index');
    }

    /**
     * Show the form for creating a new Sede.
     */
    public function create()
    {
        return view('admin.sedes.create');
    }

    /**
     * Store a newly created Sede in storage.
     */
    public function store(CreateSedeRequest $request)
    {
        $input = $request->all();
        $usersSelected = $input['usersSelected'] ?? [];
        // borramos la llave usersSelected del array para evitar error de asignacion masiva
        unset($input['usersSelected']);

        try {
            DB::beginTransaction();

            /** @var Sede $sede */
            $sede = Sede::create($input);

            foreach($usersSelected as $user){
                SedeUser::create([
                    'sede_id' => $sede->id,
                    'user_id' => $user,
                    'fecha_inicio' => now(),
                    'fecha_fin' => null,
                ]);
            }

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Sede::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede saved successfully.');

        return redirect(route('sedes.index'));
    }

    /**
     * Display the specified Sede.
     */
    public function show($id)
    {
        /** @var Sede $sede */
        $sede = Sede::find($id);

        if (empty($sede)) {
            Flash::error('Sede not found');

            return redirect(route('sedes.index'));
        }

        return view('admin.sedes.show')->with('sede', $sede);
    }

    /**
     * Show the form for editing the specified Sede.
     */
    public function edit($id)
    {
        /** @var Sede $sede */
        $sede = Sede::find($id);

        if (empty($sede)) {
            Flash::error('Sede not found');

            return redirect(route('sedes.index'));
        }

        return view('admin.sedes.edit')->with('sede', $sede);
    }

    /**
     * Update the specified Sede in storage.
     */
    public function update($id, UpdateSedeRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Sede $sede */
            $sede = Sede::find($id);

            if (empty($sede)) {
                Flash::error('Sede not found');

                return redirect(route('sedes.index'));
            }

            $input = $request->all();

            $usersSelected = $input['usersSelected'];
            // borramos la llave usersSelected del array para evitar error de asignacion masiva
            unset($input['usersSelected']);

            $sede->fill($input);
            $sede->save();

            // si se elimina un usuario de la sede, se actualiza la fecha de fin en la tabla sede_users
            $sedeUsers = SedeUser::where('sede_id', $sede->id)->get();
            foreach($sedeUsers as $sedeUser){
                $found = false;
                foreach($usersSelected as $user){
                    if($user === $sedeUser->user_id){
                        $found = true;
                        break;
                    }
                }
                if(!$found){
                    $sedeUser->fecha_fin = now();
                    $sedeUser->save();
                    $sedeUser->delete();
                }
            }

            // si se asigna un nuevo usuario a la sede, se crea el registro en la tabla sede_users
            foreach($usersSelected as $user){
                SedeUser::UpdateOrCreate(
                    [
                        'sede_id' => $sede->id,
                        'user_id' => $user,
                    ],
                    [
                        'fecha_inicio' => now(),
                        'fecha_fin' => null,
                    ]
                );
            }

            
            

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Sede::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede updated successfully.');

        return redirect(route('sedes.index'));
    }

    /**
     * Remove the specified Sede from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var Sede $sede */
            $sede = Sede::find($id);

            if (empty($sede)) {
            Flash::error('Sede not found');

            return redirect(route('sedes.index'));
        }

            $sede->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Sede::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede deleted successfully.');

        return redirect(route('sedes.index'));
    }
}
