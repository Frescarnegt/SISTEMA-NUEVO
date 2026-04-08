<?php

namespace App\Http\Controllers;

use Laracasts\Flash\Flash;;
use App\Models\Role;
use App\Models\User;
use App\Models\LogErrore;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AppBaseController;
use App\Http\Requests\CreatePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;

class PermissionController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:permissions.show')->only(['index', 'show']);
        $this->middleware('can:permissions.create')->only(['create', 'store']);
        $this->middleware('can:permissions.edit')->only(['edit', 'update']);
        $this->middleware('can:permissions.delete')->only('destroy');
    }

    /**
     * Display a listing of the Permission.
     */
    public function index(Request $request)
    {
        return view('admin.permissions.index');
    }

    /**
     * Show the form for creating a new Permission.
     */
    public function create()
    {
        return view('admin.permissions.create');
    }

    /**
     * Store a newly created Permission in storage.
     */
    public function store(CreatePermissionRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var Permission $permission */
            $permission = Permission::create($input);

            $role = Role::find(1);
            $permissions = Permission::all()->pluck('id')->toArray();
            $role->permissions()->sync($permissions);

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
                'modelo' => Permission::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Permission saved successfully.');

        return redirect(route('permissions.index'));
    }

    /**
     * Display the specified Permission.
     */
    public function show($id)
    {
        /** @var Permission $permission */
        $permission = Permission::find($id);

        if (empty($permission)) {
            Flash::error('Permission not found');

            return redirect(route('permissions.index'));
        }

        return view('admin.permissions.show')->with('permission', $permission);
    }

    /**
     * Show the form for editing the specified Permission.
     */
    public function edit($id)
    {
        /** @var Permission $permission */
        $permission = Permission::find($id);

        if (empty($permission)) {
            Flash::error('Permission not found');

            return redirect(route('permissions.index'));
        }

        return view('admin.permissions.edit')->with('permission', $permission);
    }

    /**
     * Update the specified Permission in storage.
     */
    public function update($id, UpdatePermissionRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Permission $permission */
            $permission = Permission::find($id);

            if (empty($permission)) {
            Flash::error('Permission not found');

            return redirect(route('permissions.index'));
        }

            $permission->fill($request->all());
            $permission->save();

            $role = Role::find(1);
            $permissions = Permission::all()->pluck('id')->toArray();
            $role->permissions()->sync($permissions);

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
                'modelo' => Permission::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Permission updated successfully.');

        return redirect(route('permissions.index'));
    }

    /**
     * Remove the specified Permission from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var Permission $permission */
            $permission = Permission::find($id);

            if (empty($permission)) {
            Flash::error('Permission not found');

            $role = Role::find(1);
            $permissions = Permission::all()->pluck('id')->toArray();
            $role->permissions()->sync($permissions);

            if(config('app.url') == 'carne.local'){
                Artisan::call('iseed', [
                    'tables'=>'roles,permissions,role_has_permissions,menu_groups,menu_items',
                    '--force' => true
                ]);
            }

            return redirect(route('permissions.index'));
        }

            $permission->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Permission::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Permission deleted successfully.');

        return redirect(route('permissions.index'));
    }
}
