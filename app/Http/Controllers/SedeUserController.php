<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateSedeUserRequest;
use App\Http\Requests\UpdateSedeUserRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\SedeUser;
use App\Models\LogErrore;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;;

class SedeUserController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:sedeUsers.show')->only(['index', 'show']);
        $this->middleware('can:sedeUsers.create')->only(['create', 'store']);
        $this->middleware('can:sedeUsers.edit')->only(['edit', 'update']);
        $this->middleware('can:sedeUsers.delete')->only('destroy');
    }

    /**
     * Display a listing of the SedeUser.
     */
    public function index(Request $request)
    {
        return view('admin.sede_users.index');
    }

    /**
     * Show the form for creating a new SedeUser.
     */
    public function create()
    {
        return view('admin.sede_users.create');
    }

    /**
     * Store a newly created SedeUser in storage.
     */
    public function store(CreateSedeUserRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var SedeUser $sedeUser */
            $sedeUser = SedeUser::create($input);

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => SedeUser::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede User saved successfully.');

        return redirect(route('sedeUsers.index'));
    }

    /**
     * Display the specified SedeUser.
     */
    public function show($id)
    {
        /** @var SedeUser $sedeUser */
        $sedeUser = SedeUser::find($id);

        if (empty($sedeUser)) {
            Flash::error('Sede User not found');

            return redirect(route('sedeUsers.index'));
        }

        return view('admin.sede_users.show')->with('sedeUser', $sedeUser);
    }

    /**
     * Show the form for editing the specified SedeUser.
     */
    public function edit($id)
    {
        /** @var SedeUser $sedeUser */
        $sedeUser = SedeUser::find($id);

        if (empty($sedeUser)) {
            Flash::error('Sede User not found');

            return redirect(route('sedeUsers.index'));
        }

        return view('admin.sede_users.edit')->with('sedeUser', $sedeUser);
    }

    /**
     * Update the specified SedeUser in storage.
     */
    public function update($id, UpdateSedeUserRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var SedeUser $sedeUser */
            $sedeUser = SedeUser::find($id);

            if (empty($sedeUser)) {
            Flash::error('Sede User not found');

            return redirect(route('sedeUsers.index'));
        }

            $sedeUser->fill($request->all());
            $sedeUser->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => SedeUser::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede User updated successfully.');

        return redirect(route('sedeUsers.index'));
    }

    /**
     * Remove the specified SedeUser from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var SedeUser $sedeUser */
            $sedeUser = SedeUser::find($id);

            if (empty($sedeUser)) {
            Flash::error('Sede User not found');

            return redirect(route('sedeUsers.index'));
        }

            $sedeUser->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => SedeUser::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Sede User deleted successfully.');

        return redirect(route('sedeUsers.index'));
    }
}
