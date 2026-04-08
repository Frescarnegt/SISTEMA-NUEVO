<?php

namespace App\Livewire\Cotizaciones\Ventas\VentaNueva;

use App\Models\Cliente;
use Livewire\Component;
use App\Models\PagoTipo;
use App\Models\Producto;
use App\Models\LogErrore;
use App\Models\Cotizacione;
use App\Models\ProductoEmpaque;
use App\Models\CotizacionDetalle;
use Illuminate\Support\Facades\DB;

class VentaNueva extends Component
{

    public $producto_empaques;
    public $productos;
    public $precio_reglas;
    public $sede;
    public $clientes;
    public $tipo_pagos;

    public function mount(){
        $this->producto_empaques = ProductoEmpaque::with([
            'precioReglas',
            'precioReglas.sedePrecioReglas',
        ])->get()->toArray();

        $this->productos = Producto::with([
            'corte',
            'productoEmpaque',
            'productoPresentacione',
            'productoPrecios',
        ])->get()->toArray();

        $this->clientes = Cliente::with([
            'clienteDirecciones',
            'clienteTelefonos',
        ])->get()->toArray();

        $this->tipo_pagos = PagoTipo::all()->toArray();
        
        $this->sede = 1;
    }

    public function confirmarVenta($cotizacion_detalle, $cliente_selected, $direccion_selected, $facturar, $sede_selected, $contado_credito, $comentarios, $total, $dias_credito, $contado_metodo){

        DB::beginTransaction();
        try{
            $cotizacion = Cotizacione::create([
                'sede_id' => $sede_selected,
                'user_id' => auth()->user()->id,
                'cliente_id' => $cliente_selected['id'],
                'venta_tipo_id' => $contado_credito,
                'venta_statu_id' => 1,
                'total_solicitado' => $total,
                'comentarios' => $comentarios,
                'direccion_entrega' => $direccion_selected['direccion'] . ', ' . $direccion_selected['municipio'] . ', ' . $direccion_selected['departamento'],
                'dias_credito' => $dias_credito,
                'direccion_id' => $direccion_selected['id'],
                'facturar' => $facturar ? 'SI' : 'NO',
                'pago_tipo_id' => $contado_metodo ?? null,
            ]);
    
            foreach($cotizacion_detalle as $detalle){
                CotizacionDetalle::create([
                    'cotizacione_id' => $cotizacion->id,
                    'producto_id' => $detalle['id'],
                    'precio' => $detalle['precio'],
                    'peso_solicitado' => $detalle['peso'],
                    'subtotal_solicitado' => $detalle['precio'] * $detalle['peso'],
                ]);
            }

            redirect()->route('cotizaciones.show',$cotizacion->id)->with('success', 'Cotizacion guardada correctamente');
            
        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'sede_id' => $sede_selected,
                'punto_venta_id' => null,
                'user_id' => auth()->user()->id,
                'description' => $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile(),
                'modelo' => 'Cotizacione',
            ]);
            redirect()->route('cotizaciones.index')->with('error', 'Ocurrio un error al guardar la cotizacion');
        }
        DB::commit();
    }

    public function render()
    {
        return view('livewire.cotizaciones.ventas.venta-nueva.venta-nueva');
    }
}
