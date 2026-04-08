<?php

namespace App\Livewire\UserEdit;

use App\Models\Role;
use App\Models\Sede;
use App\Models\User;
use App\Models\Cliente;
use Livewire\Component;
use App\Models\LogErrore;
use App\Models\Permission;
use App\Models\SedeUser;
use Laracasts\Flash\Flash;;
use Illuminate\Support\Facades\DB;

class UserEdit extends Component
{

    public $user_origin;
    public $user;
    public $action;
    public $roles;
    public $permissions;
    public $sedes;
    public $sedesSelected = [];

    public function mount($user = null){
        $this->user_origin = $user;

        if($user == null){
            $this->action = 'create';
        }else{
            $this->action = 'update';
        }

        $this->getData();
    }

    public function getData(){
        if($this->user_origin != null){
            $this->user = User::with(['roles','roles.permissions', 'permissions'])->find($this->user_origin->id)->toArray();
            $this->sedesSelected = $this->user_origin->sedes()->where('fecha_fin', null)->get()->pluck('sede_id')->toArray();
        }

        $this->sedes = Sede::get()->toArray();

        $user = User::find(auth()->user()->id);
        $this->permissions = $user->getAllPermissions()->toArray();

        $min = $user->getMinRole();
        if($min <= 2){
            $min = $min - 1;
        }

        $this->roles = Role::with('permissions')->where('id', '>', $min)->get()->toArray();

    }

    public function updateUser($user_new, $roles, $permissions, $password, $sedes)
    {

        try{
            DB::beginTransaction();
            $roles = collect($roles)->where('selected', true)->pluck('id');
            $permissions = collect($permissions)->where('selected2', true)->pluck('id');
            $user = User::find($user_new['id']);

            if($password != null && $password != ''){
                $user->password = bcrypt($password);
            }

            if($user->email != $user_new['email']){
                $user->email = $user_new['email'];
            }

            if($user->name != $user_new['name']){
                $user->name = $user_new['name'];
            }

            if($user->username != $user_new['username']){
                $user->username = $user_new['username'];
            }

            $user->save();

            $user->roles()->sync($roles);
            $user->permissions()->sync($permissions);

            foreach($sedes as $sede){
                if($sede['selected']){
                    $sedeSedeUser = SedeUser::where('user_id', $user->id)->where('sede_id', $sede['id'])->first();
                    if(!$sedeSedeUser){
                        SedeUser::create([
                            'user_id' => $user->id,
                            'sede_id' => $sede['id'],
                            'fecha_inicio' => now(),
                        ]);
                    }
                }else{
                    $sedeSedeUser = SedeUser::where('user_id', $user->id)
                    ->where('sede_id', $sede['id'])
                    ->whereNull('fecha_fin')
                    ->first();
                    
                    if($sedeSedeUser != null){
                        $sedeSedeUser->fecha_fin = now();
                        $sedeSedeUser->save();
                        $sedeSedeUser->delete();
                    }

                }
            }

        }catch (\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => User::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
            return redirect(route('users.index'));
        }
        DB::commit();
        Flash::success('User updated successfully.');

        return redirect(route('users.index'));

    }

    public function createUser($user, $roles, $permissions, $password, $sedes)
    {

        try{

            DB::beginTransaction();

            $user = User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'username' => $user['username'],
                'password' => bcrypt($password)
            ]);

            Cliente::create([
                'cliente_tipo_id' => null,
                'name' => $user->name . '[EMPLEADO]',
                'email' => $user->email,
                'nit' => 'CF',
                'dpi' => null,
                'nombre_a_facturar' => 'CONSUMIDOR FINAL',
                'nombre_receptor' => 'CONSUMIDOR FINAL',
                'user_id' => $user->id,
                'limite_credito' => 1000,
                'dias_credito' => 15,
                'facturas_permitidas' => 1,
            ]);

            $roles = collect($roles)->where('selected', true)->pluck('id');
            $permissions = collect($permissions)->where('selected2', true)->pluck('id');

            $user->roles()->sync($roles);
            $user->permissions()->sync($permissions);

            foreach($sedes as $sede){
                if($sede['selected']){
                    SedeUser::Create([
                        'user_id' => $user->id,
                        'sede_id' => $sede['id'],
                        'fecha_inicio' => now(),
                    ]);
                }
            }

        }catch (\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => User::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
            return redirect(route('users.index'));
        }
        DB::commit();
        Flash::success('User created successfully.');

        return redirect(route('users.index'));
    }

    public function render()
    {
        return view('livewire.user-edit.user-edit');
    }
}
