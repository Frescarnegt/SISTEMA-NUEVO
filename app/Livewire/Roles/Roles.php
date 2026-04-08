<?php

namespace App\Livewire\Roles;


use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class Roles extends Component
{

    public $roles;
    public $permissions;
    public $users;

    public function mount(){

        $min1 = auth()->user()->getMinRole();
        $min = 0;

        if($min1 <= 2){
            $min = $min1 - 1;
        }

        $this->roles = Role::where('id', '>', $min )->with('users','permissions')->get()->toArray();

        $users = User::get();

        $this->users = new Collection();

        foreach ($users as $user){
            $min_other = $user->getMinRole();

            if($min_other >= $min1){
                $item =[
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'user_roles' => $user->roles()->pluck('id')->toArray() ?? [],
                    'profile_photo_url ' => $user->profile_photo_url
                ];
                $this->users->push($item);
            }
        }

        $this->users = $this->users->toArray();
        $this->permissions = Permission::get()->toArray();
    }

    public function render()
    {
        return view('livewire.roles.roles');
    }
}
