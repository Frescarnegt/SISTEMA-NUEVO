<?php

namespace App\View\Components;

use Illuminate\Http\Request;
use Illuminate\View\Component;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;

class AdminLayout extends Component
{
    public function __construct(Request $request){
        $userIp = $request->ip();

        if($userIp == "127.0.0.1"){
            $timezone = 'America/Guatemala';
        }else{

            try{
                $response = Http::get("http://ip-api.com/json/{$userIp}");
            }catch (\Exception $exception) {
                $response = Http::get("https://ipapi.co/{$userIp}/json/");
            }
            
            $timezone = 'UTC';
            
            if ($response->successful()) {
                $locationData = $response->json();
                if(isset($locationData['timezone'])){
                    $timezone = $locationData['timezone'];
                }
            }
        }
        
        config()->set('app.timezone',$timezone);
        session()->put('app.timezone', $timezone);
        
        $lang = substr($request->getPreferredLanguage(), 0, 2);

        App::setLocale($lang);
        if(session('preferredLanguage')){
            App::setLocale(session('preferredLanguage'));
        }else{
            session()->put('preferredLanguage', $lang);
            App::setLocale(session('preferredLanguage'));
        }
    }

    /**
     * Get the view / contents that represents the component.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('layouts.admin',);
    }
}
