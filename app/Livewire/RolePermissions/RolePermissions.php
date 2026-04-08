<?php

namespace App\Livewire\RolePermissions;

use Livewire\Component;
use App\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Artisan;

class RolePermissions extends Component{

    public $role;
    public $role_origin;
    public $permissions;
    public $action;

    public function mount($role = null){
        $this->role_origin = $role;

        if($role == null){
            $this->action = 'create';
        }else{
            $this->action = 'update';

            $min = auth()->user()->getMinRole();
            if($min <= 2){
                $min = $min - 1;
            }

            if($role->id <= $min){
                return redirect()->route('roles.index');
            }
        }

        $this->getData();
    }

    public function getData(){
        if($this->role_origin != null){
            $this->role = Role::with('permissions')->find($this->role_origin->id)->toArray();
        }

        if(auth()->user()->hasRole('DEV')){
            $this->permissions = Permission::get()->toArray();

        }else{
            $user_permissions = auth()->user()->getAllPermissions()->pluck('id')->toArray();
            $this->permissions = Permission::whereIn('id',$user_permissions)->get()->toArray();
        }
    }

    public function updatePermission($name, $guard, $permissions){
        $permissions = collect($permissions)->pluck('id')->toArray();

        $role = Role::find($this->role_origin->id);
        $role->name = strtoupper($name);
        $role->guard_name = strtolower($guard);
        $role->save();
        $role->syncPermissions($permissions);

        if(config('app.url') == 'carne.local'){
            Artisan::call('iseed', [
                'tables'=>'roles,permissions,role_has_permissions,menu_groups,menu_items',
                '--force' => true
            ]);
        }

        return redirect()->route('roles.index');
    }

    public function createRole($name, $guard, $permissions){
        $role = Role::create([
            'name' => strtoupper($name),
            'guard_name' => strtolower($guard)
        ]);
        $permissions = collect($permissions)->pluck('id')->toArray();
        $role->syncPermissions($permissions);
        $this->role_origin = $role;

        if(config('app.url') == 'carne.local'){
            Artisan::call('iseed', [
                'tables'=>'roles,permissions,role_has_permissions,menu_groups,menu_items',
                '--force' => true
            ]);
        }
        
        return redirect()->route('roles.index');
    }

    public function render(){
        return view('livewire.role-permissions.role-permissions');
    }
}
