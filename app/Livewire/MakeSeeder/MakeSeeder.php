<?php

namespace App\Livewire\MakeSeeder;

use Artisan;
use Livewire\Component;

class MakeSeeder extends Component
{

    public $table;

    public function mount($table){
        $this->table = $table;
    }

    public function generateSeeder(){

        Artisan::call('seeder:generate', [
            'table'=> $this->table
        ]);
    }

    public function render()
    {
        return view('livewire.make-seeder.make-seeder');
    }
}
