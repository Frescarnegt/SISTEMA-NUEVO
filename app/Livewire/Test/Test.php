<?php

namespace App\Livewire\Test;

use Artisan;
use Carbon\Carbon;
use App\Fel\Receptor;
use GuzzleHttp\Client;
use Livewire\Component;
use App\Events\TestEvent;
use App\Whatsapp\Whatsapp;
use App\Fel\AgenciaVirtual;
use Illuminate\Support\Str;
use App\Fel\AgenciaVirtualApi;
use App\Fel\FiltrosConsultaDte;
use App\Models\AgenciaVirtuale;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use PhpOffice\PhpSpreadsheet\Calculation\Statistical\Distributions\F;

class Test extends Component{
	public $resultado = 0;
    public $data = [];
    public $filteredRoutes;

    public function mount(){

    }

    public function sumar(){
        $this->resultado++;
    }

    public function websocket(){
        event(new TestEvent('hola'));
    }

    public function sendMail(){


        $message = 'Hola este es un mensaje de prueba';
        $error = 'Error al enviar mensaje por WhatsApp';


        Mail::send('emails.error', ['error' => $error, 'message' => $message ], function ($m) {
            $m->to('galtamirano@solucionesaltamirano.com')
            ->subject('Error en envio de mensaje por whatsapp');
        });
    }

    public function SendWhatsapp(){
        $w = new Whatsapp();
        $w->SendMessage('50242149372', 'Hola este es un mensaje de prueba');
    }

    public function generarDTE(){

        $nit          = '10405089';
        $password     = 'Cristina_2018';
        $password_fel = 'Farmacia2016/';

        $agenciaVirtual = new AgenciaVirtualApi($nit, $password, $password_fel);

        $establecimiento = 2;

        $nits = [
            ['nit' => '20150210', 'nombre' => 'Gerson Altamirano'],
            ['nit' => '105275328', 'nombre' => 'Soluciones'],
            ['nit' => '305473484', 'nombre' => 'Heydi'],
        ];

        $nit_receptor = $nits[0]['nit'];

        $items = [
            ['cantidad' => 2, 'descripcion' => 'Producto de Prueba 1', 'precio' => 100.00, 'tipo' => 'B'],
            ['cantidad' => 1, 'descripcion' => 'Producto de Prueba 2', 'precio' => 200.00, 'tipo' => 'B'],
        ];

        $direccion_receptor = 'Calle 123';
        $municipio_receptor = 'Guatemala';
        $departamento_receptor = 'Guatemala';
        $establecimiento = '2';
        $periodos = 0;
        $abono = 0;
        $fecha_fin = null;

        $dte = $agenciaVirtual->emitirDte( $establecimiento, $nit_receptor, $items, $direccion_receptor, $municipio_receptor, $departamento_receptor, $periodos, $abono, $fecha_fin);

        $documento_borrado = $agenciaVirtual->anularDte( $dte['documento']['numero_autorizacion'], $nit_receptor, 'Anulación de prueba');

        dd($dte, $documento_borrado);
    }

    public function render(){
        return view('livewire.test.test');
    }
}
