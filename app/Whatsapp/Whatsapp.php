<?php

namespace App\Whatsapp;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class Whatsapp{
    
    public static function SendMessage($number = null, $body, $urlMedia = null){
        
        if($number == null){
            $number = '50242149372';
        }

        $url = config('services.whatsapp').'/sendMessage';

        $client = new \GuzzleHttp\Client();

        try{

            if($urlMedia == null){
                $response = $client->request('POST', $url, [
                    'json' => [
                        'number' => $number,
                        'message' => $body,
                    ]
                ]);
            }else{
                $response = $client->request('POST', $url, [
                    'json' => [
                        'number' => $number,
                        'message' => $body,
                        'urlMedia' => $urlMedia
                    ]
                ]);
            }

            
            
            $response = json_decode($response->getBody()->getContents());
            return $response;

        }catch(\Exception $e){

            Mail::send('emails.error', ['mensaje' =>$body ], function ($message) {
                $message->to('galtamirano@solucionesaltamirano.com')
                ->subject('Error en envio de mensaje por whatsapp');
            });

            return false;
        }
    }
}