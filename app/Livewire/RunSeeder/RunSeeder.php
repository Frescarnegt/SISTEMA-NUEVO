<?php

namespace App\Livewire\RunSeeder;

use Livewire\Component;
use Illuminate\Support\Facades\Artisan;

class RunSeeder extends Component
{

    public $class;

    public function mount($class){
        $this->class = $class;
    }

    public function runSeeder(){

        Artisan::call('db:seed', [
            'class'=> $this->class
        ]);
    }

    public function render()
    {
        return view('livewire.run-seeder.run-seeder');
    }
}
