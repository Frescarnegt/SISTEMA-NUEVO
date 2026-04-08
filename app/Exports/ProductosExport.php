<?php
 
namespace App\Exports;

use App\Models\Producto;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
 
class ProductosExport implements FromView
{
    public $productos;
 
    public function __construct($productos) {
        $this->productos = $productos;
    }
 
    public function view(): View
    {

        if(is_array($this->productos)){
            $this->productos =  Producto::with([
                'productoPrecios'
            ])
            ->whereIn('id', $this->productos)->get();
        }

        return view('exports.productos', [
            'productos' => $this->productos
        ]);
    }
}