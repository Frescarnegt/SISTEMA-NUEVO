<?php

namespace App\Console\Commands;

use App\Fel\AgenciaVirtualApi;
use App\Fel\FiltrosConsultaDte;
use App\Models\AgenciaVirtuale;
use App\Models\Cotizacione;
use App\Models\FacturaElectronica;
use Illuminate\Console\Command;

class verificardorFel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'verificardor:fel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'consulta las transacciones de FEL y analiza si ya fue generada la factura, la guarda en la base de datos y si no fue generada, y si hay 2 transacciones, elimina la 2nda transacción';

    protected $nit;
    protected $pass;
    protected $passFel;
    protected $fechaInicio;
    protected $fechaFin;
    protected $fels;
    protected $cotizacionesFel;
    protected $cotizacionesSinFel;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $this->pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $this->passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;
        $this->fechaInicio = now()->format('d-m-Y');
        $this->fechaFin = now()->format('d-m-Y');
        
        $this->fels = $this->getFelTransactions();
        $this->cotizacionesFel = $this->getCotizacionesFel();
        $this->cotizacionesSinFel = $this->getCotizacionesSinFel();

        dd(count($this->fels), $this->cotizacionesFel->count(), $this->cotizacionesSinFel->count());
    }


    private function getFelTransactions(){
        $av =  new  AgenciaVirtualApi($this->nit, $this->pass, $this->passFel);

        

        return true;
    }

    private function getCotizacionesSinFel()
    {
        $cotizaciones = Cotizacione::where('facturar', 'SI')
        ->where('url_fel', null)
        ->get();

        return $cotizaciones;
    }


    private function getCotizacionesFel()
    {
        $fel = FacturaElectronica::whereDate('created_at','>', today())
        ->get()->pluck('cotizacion_id')->toArray();

        $cotizaciones = Cotizacione::whereIn('id', $fel)
        ->get();

        return $cotizaciones;
    }



    private function existeEnAgenciaVirtual($transaction)
    {
        // Aquí iría la lógica para verificar si la transacción existe en la agencia virtual
    }

    private function felDuplicadas($transaction)
    {
        // Aquí iría la lógica para verificar si hay transacciones duplicadas
    }

    private function eliminarFel($transaction)
    {
        // Aquí iría la lógica para eliminar una transacción
    }

}
