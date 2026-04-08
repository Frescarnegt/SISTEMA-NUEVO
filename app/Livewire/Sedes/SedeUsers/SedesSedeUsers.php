<?php

namespace App\Livewire\Sedes\SedeUsers;

use App\Models\Sede;
use App\Models\User;
use Livewire\Component;
use Illuminate\Database\Eloquent\Builder;

class SedesSedeUsers extends Component
{

    public $sede;
    public $users;
    public $userSelecteds = [];

    public function mount($sede = null){

        if($sede != null){
            $sede = Sede::find($sede->id);
            $this->sede = $sede->toArray();
            $this->userSelecteds = User::whereIn('id', $sede->users()->where('fecha_fin', null)->pluck('user_id')->toArray())->get()->toArray();
        }
        
        $min = auth()->user()->getMinRole();

        if($min <= 2){
            $min = $min - 1;
        }

        if($min == 0){
            $query = User::orderBy('name')->get();
        }elseif($min == 1){
            $query = User::orderBy('name')->get()->whereNot('id', 1);
        }else{
            $query = User::query()
            ->with('roles')
            ->whereHas('roles', function (Builder $query) use ($min) {
                $query->where('id', '>', $min);
            })
            ->whereDoesntHave('roles', function(Builder $query) use ($min){
                $query->where('id',  $min);
            });

            if($min > 1){
                $query->whereNot('id', auth()->user()->id);
            }
        }

        $this->users = $query->toArray();
        
    }

    public function render()
    {
        return view('livewire.sedes.sede-users.sedes-sede-users');
    }
}
