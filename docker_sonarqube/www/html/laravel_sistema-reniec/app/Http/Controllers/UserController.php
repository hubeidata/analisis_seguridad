<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class UserController extends Controller
{
    // use AuthenticatesUsers;
    // protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function join_login(Request $request)
    {
         $autenticador =  User::where([['usuario_nombre', $request->user],['usuario_clave', $request->password]])->first();
         $url = "https://pi3.policia.gob.pe/";
        if($autenticador->usuario_clave == $request->password){
           try {
            Auth::login($autenticador);
            request()->session()->regenerate();
            return redirect("index")->with("status", "logged");
           } catch (\Throwable $th) {
            return redirect()->to($url);
           }
        }else{
            return redirect()->to($url);
        }       
    }

    
    public function logout_login(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        //---->>>> Trabajar en produccion <<<<--------
        $url = "https://pi3.policia.gob.pe/";
        //----- Trabajar de Manera local --------
//        $url = "http://localhost/dirin_dobleautenticador/";
        return redirect()->to($url);

    }

    
  
}
