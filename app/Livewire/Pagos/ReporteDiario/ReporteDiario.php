<?php

namespace App\Livewire\Pagos\ReporteDiario;

use Carbon\Carbon;
use App\Models\Pago;
use App\Models\Sede;
use Livewire\Component;
use App\Models\PagoTipo;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReporteDiario extends Component
{

    public $pagos;
    public $pagos_credito;
    public $pago_tipos;
    public $sedes;

    public function mount(){
        $this->getDatos();
    }

    public function getDatos($fecha = null){

        $this->pago_tipos = PagoTipo::get()->toArray();

        $user = User::find(auth()->user()->id);
        // dd($user->sedes);

        $this->sedes = Sede::whereIn('id',$user->sedes->pluck('sede_id'))->get()->toArray();

        if($fecha != null){
            $fecha = Carbon::parse($fecha);
        }else{
            $fecha = today();
        }

        $fecha = [
            $fecha->startOfDay()->toDateTimeString(),
            $fecha->endOfDay()->toDateTimeString(),
        ];

        $this->pagos = Pago::with([
            'cotizacion',
            'cotizacion.facturaElectronicas',
            'cotizacion.cliente',
            'cotizacion.sede',
            'pagoTipo',
            'cliente',
            'user',
        ])
        ->whereBetween('created_at', $fecha)
        ->whereHas('cotizacion', function($query) use ($user){
            $query
            ->whereIn('sede_id', $user->sedes->pluck('sede_id'))
            ->where('venta_tipo_id', 2);
        })
        ->get()
        ->toArray();

        $this->pagos_credito = Pago::with([
            'cotizacion',
            'cotizacion.facturaElectronicas',
            'cotizacion.cliente',
            'cotizacion.sede',
            'pagoTipo',
            'cliente',
            'user',
        ])
        ->whereBetween('created_at', $fecha)
        ->whereHas('cotizacion', function($query) use ($user){
            $query
            ->whereIn('sede_id', $user->sedes->pluck('sede_id'))
            ->where('venta_tipo_id', 1);
        })
        ->get()
        ->toArray();
    }

    public function render()
    {
        return view('livewire.pagos.reporte-diario.reporte-diario');
    }
}
