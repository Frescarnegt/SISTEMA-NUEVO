<?php

namespace App\Livewire\Partial;

use Livewire\Component;

class Toast extends Component
{
    public $title;
    public $icon;
    public $time;

    public function mount($title = 'Success', $icon = 'success', $time = 3000)
    {
        $this->title = $title;
        $this->icon = $icon;
        $this->time = $time;
    }

    public function render()
    {
        return view('livewire.partial.toast');
    }
}
