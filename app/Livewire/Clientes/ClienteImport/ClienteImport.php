<?php

namespace App\Livewire\Clientes\ClienteImport;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Http\Request;
use App\Imports\ClientesImport;
use Maatwebsite\Excel\Facades\Excel;

class ClienteImport extends Component
{
    use WithFileUploads;

    public $file;

    public function mount(){
        
    }

    public function importClientes()
    {
        $this->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {

            $export = Excel::import(new ClientesImport, $this->file->getRealPath());

        }catch (\Exception $e) {
            return response()->json([
                'title' => 'Error de importación',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function render()
    {
        return view('livewire.clientes.cliente-import.cliente-import');
    }
}
