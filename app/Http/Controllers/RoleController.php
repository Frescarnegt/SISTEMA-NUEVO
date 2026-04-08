<?php

namespace App\Http\Controllers;

use Laracasts\Flash\Flash;;
use App\Models\Role;
use App\Models\LogErrore;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use App\Http\Requests\CreateRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Controllers\AppBaseController;
use App\Models\User;

class RoleController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:roles.show')->only(['index', 'show']);
        $this->middleware('can:roles.create')->only(['create', 'store']);
        $this->middleware('can:roles.edit')->only(['edit', 'update']);
        $this->middleware('can:roles.delete')->only('destroy');
    }

    /**
     * Display a listing of the Role.
     */
    public function index(Request $request)
    {
        return view('admin.roles.index');
    }

    /**
     * Show the form for creating a new Role.
     */
    public function create()
    {
        return view('admin.roles.create');
    }

    /**
     * Store a newly created Role in storage.
     */
    public function store(CreateRoleRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var Role $role */
            $role = Role::create($input);

            if($role->id == 1){
                $permissions = Permission::all()->pluck('id')->toArray();
                $role->permissions()->sync($permissions);
            }

            if(config('app.url') == 'carne.local'){
                Artisan::call('iseed', [
                    'tables'=>'roles,permissions,role_has_permissions,menu_groups,menu_items',
                    '--force' => true
                ]);
            }

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Role::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Role saved successfully.');

        return redirect(route('roles.index'));
    }

    /**
     * Display the specified Role.
     */
    public function show($id)
    {

        $user = User::find(auth()->user()->id);

        $min = $user->getMinRole();

        if($id < $min){
            Flash::error('No tienes permisos para ver este registro');
            return redirect(route('roles.index'));
        }

        /** @var Role $role */
        $role = Role::find($id);

        if (empty($role)) {
            Flash::error('Role not found');

            return redirect(route('roles.index'));
        }

        return view('admin.roles.show')->with('role', $role);
    }

    /**
     * Show the form for editing the specified Role.
     */
    public function edit($id)
    {
        /** @var Role $role */
        $role = Role::find($id);

        if (empty($role)) {
            Flash::error('Role not found');

            return redirect(route('roles.index'));
        }

        return view('admin.roles.edit')->with('role', $role);
    }

    /**
     * Update the specified Role in storage.
     */
    public function update($id, UpdateRoleRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Role $role */
            $role = Role::find($id);

            if (empty($role)) {
            Flash::error('Role not found');

            return redirect(route('roles.index'));
        }

            $role->fill($request->all());
            $role->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Role::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Role updated successfully.');

        return redirect(route('roles.index'));
    }

    /**
     * Remove the specified Role from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var Role $role */
            $role = Role::find($id);

            if (empty($role)) {
            Flash::error('Role not found');

            return redirect(route('roles.index'));
        }

            $role->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Role::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Role deleted successfully.');

        return redirect(route('roles.index'));
    }
}
