<?php

namespace App\Console\Commands;

use App\Models\Cliente;
use App\Fel\AgenciaVirtualApi;
use App\Models\AgenciaVirtuale;
use App\Models\Cotizacione;
use Illuminate\Console\Command;

class VerificacionNitCliente extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'verificar:nit-clientes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;

        $agencia_virtual = new AgenciaVirtualApi($nit, $pass, $passFel);

        $clientes = Cliente::whereIn('nombre_receptor', ['', null])
        ->orwhereIn('nit', ['', null, 'C/F'])
        ->get();


        foreach($clientes as $cliente){
            // todo en mayuscula
            $nitCliente = strtoupper($cliente->nit);

            if($nitCliente == 'CF' || $nitCliente == 'C/F'){
                $cliente->nit = 'CF';
                $cliente->nombre_receptor = 'CONSUMIDOR FINAL';
                $cliente->nombre_a_facturar = 'CONSUMIDOR FINAL';
                $cliente->save();
                dump('ID: ' . $cliente->id);
                dump('NIT: CF');
                dump($cliente->name);
                dump('Nombre receptor: CONSUMIDOR FINAL');
                dump('------------');
                continue;
            }

            if($nitCliente == ''){
                $cliente->nit = 'CF';
                $cliente->nombre_receptor = 'CONSUMIDOR FINAL';
                $cliente->nombre_a_facturar = 'CONSUMIDOR FINAL';
                $cliente->save();
                dump('ID: ' . $cliente->id);
                dump('NIT: CF' );
                dump($cliente->name);
                dump('Nombre receptor: CONSUMIDOR FINAL');
                dump('------------');
                continue;
            }

            $clienteSat['message'] = 'error';
            $nombre_receptor = '';
            $nombre_a_facturar = '';

            if($clienteSat['message'] == 'error'){
                $nombre_receptor = $agencia_virtual->consultarReceptor($nitCliente);
                $nombre_a_facturar = $nombre_receptor;
            }else{

                $nombre_receptor = $clienteSat['nombre'];
                $nombre_a_facturar = $nombre_receptor;

                if(strlen($nombre_receptor) == 0 || $nombre_receptor == null){
                    $nombre_receptor = $agencia_virtual->consultarReceptor($nitCliente);
                    $nombre_a_facturar = $nombre_receptor;
                }
            }

            $nombre_receptor = str_replace(',', '', $nombre_receptor);
            $nombre_a_facturar = str_replace(',', '', $nombre_a_facturar);

            $cliente->nombre_receptor = $nombre_receptor;
            $cliente->nombre_a_facturar = $nombre_a_facturar;
            $cliente->save();
            dump('ID: ' . $cliente->id);
            dump('NIT: ' . $nitCliente);
            dump($cliente->name);
            dump('nombre a facturar: ' . $nombre_a_facturar);
            dump('------------');
        }

        $cotizaciones = Cotizacione::where('facturar', 'SI')
        ->where('venta_statu_id', '<=', 6)
        ->WhereIn('nombre_receptor', ['', null])
        ->orwhereIn('nit', ['', null, 'C/F'])
        ->get();

        foreach($cotizaciones as $cotizacion){
            $nitCliente = $cotizacion->nit;

            if($nitCliente == 'CF'){
                $cotizacion->nombre_receptor = 'CONSUMIDOR FINAL';
                $cotizacion->nombre_a_facturar = 'CONSUMIDOR FINAL';
                $cotizacion->save();
                dump('ID: ' . $cotizacion->id);
                dump('NIT: ' . $nitCliente);
                dump('Nombre receptor: CONSUMIDOR FINAL');
                dump('------------');
                continue;
            }

            if($nitCliente == ''){
                $cotizacion->nit = 'CF';
                $cotizacion->nombre_receptor = 'CONSUMIDOR FINAL';
                $cotizacion->nombre_a_facturar = 'CONSUMIDOR FINAL';
                $cotizacion->save();
                dump('ID: ' . $cotizacion->id);
                dump('NIT: ' . $cotizacion->nit);
                dump('Nombre receptor: CONSUMIDOR FINAL');
                dump('------------');
                continue;
            }

            $clienteSat['message'] = 'error';
            $nombre_receptor = '';
            $nombre_a_facturar = '';

            if($clienteSat['message'] == 'error'){
                $nombre_receptor = $agencia_virtual->consultarReceptor($nitCliente);
                $nombre_a_facturar = $nombre_receptor;
            }else{

                $nombre_receptor = $clienteSat['nombre'];
                $nombre_a_facturar = $nombre_receptor;

                if(strlen($nombre_receptor) == 0 || $nombre_receptor == null){
                    $nombre_receptor = $agencia_virtual->consultarReceptor($nitCliente);
                    $nombre_a_facturar = $nombre_receptor;
                }
            }

            $nombre_receptor = str_replace(',', '', $nombre_receptor);
            $nombre_a_facturar = str_replace(',', '', $nombre_a_facturar);

            $cotizacion->nombre_receptor = $nombre_receptor;
            $cotizacion->nombre_a_facturar = $nombre_a_facturar;
            $cotizacion->save();
            dump('ID: ' . $cotizacion->id);
            dump('NIT: ' . $nitCliente);
            dump('Nombre receptor: ' . $cotizacion->nombre_receptor);
            dump('------------');
            
        }
    }
}
