<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;

class LoginCover extends Controller
{
	public function index()
	{

		if(auth()->check()){
			return redirect()->route('dashboard');
		}

		$pageConfigs = ['myLayout' => 'blank'];
		return view('content.authentications.auth-login-cover', ['pageConfigs' => $pageConfigs]);
	}
}
