<?php

namespace App\Exports;

use App\Models\Cliente;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ClienteExportFromView implements FromView
{

    public $clientes;
 
    public function __construct($clientes) {
        $this->clientes = $clientes;
    }


    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
        if(is_array($this->clientes)){
            $this->clientes =  Cliente::whereIn('id', $this->clientes)
            ->get();
        }else{
            $this->clientes = Cliente::whereIn('id', $this->clientes->pluck('id'))->orderBy('date', 'asc')->get();
        }
        
        
        return view('exports.clientes', [
            'clientes' => $this->clientes
        ]);

    }
}
