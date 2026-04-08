<?php

namespace App\Http\Controllers;

use Laracasts\Flash\Flash;;
use App\Models\User;
use App\Models\LogErrore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Controllers\AppBaseController;

class UserController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:users.show')->only(['index', 'show']);
        $this->middleware('can:users.create')->only(['create', 'store']);
        $this->middleware('can:users.edit')->only(['edit', 'update']);
        $this->middleware('can:users.delete')->only('destroy');
    }

    /**
     * Display a listing of the User.
     */
    public function index(Request $request)
    {
        return view('admin.users.index');
    }

    /**
     * Show the form for creating a new User.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created User in storage.
     */
    public function store(CreateUserRequest $request)
    {

        $input = $request->all();

        try {
            DB::beginTransaction();

            /** @var User $user */
            $user = User::create($input);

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
                'modelo' => User::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('User saved successfully.');

        return redirect(route('users.index'));
    }

    /**
     * Display the specified User.
     */
    public function show($id)
    {
        /** @var User $user */
        $user = User::find($id);

        if (empty($user) || $this->validateRole($user)) {
            Flash::error('User not found');

            return redirect(route('users.index'));
        }

        return view('admin.users.show')->with('user', $user);
    }

    /**
     * Show the form for editing the specified User.
     */
    public function edit($id)
    {
        /** @var User $user */
        $user = User::find($id);

        if (empty($user) || $this->validateRole($user)) {
            Flash::error('User not found');

            return redirect(route('users.index'));
        }

        return view('admin.users.edit')->with('user', $user);
    }

    /**
     * Update the specified User in storage.
     */
    public function update($id, UpdateUserRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var User $user */
            $user = User::find($id);

            if (empty($user)) {
                Flash::error('User not found');
                return redirect(route('users.index'));
            }

            $user->fill($request->all());
            $user->save();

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
                'modelo' => User::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('User updated successfully.');

        return redirect(route('users.index'));
    }

    /**
     * Remove the specified User from storage.
     *
     * @throws \Exception
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            /** @var User $user */
            $user = User::find($id);

            if (empty($user)) {
            Flash::error('User not found');

            return redirect(route('users.index'));
        }

            $user->delete();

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
                'modelo' => User::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('User deleted successfully.');

        return redirect(route('users.index'));
    }

    public  function validateRole(User $user){
        
        $user_login = User::find(auth()->user()->id);

        $min = $user_login->getMinRole();
        if($min <= 2){
            $min = $min - 1;
        }

        if($user->getMinRole() <= $min){
            Flash::error('User not found');
            return true;
        }

        return false;
    }
}
