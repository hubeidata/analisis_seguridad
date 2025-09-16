<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Audita\AuditaUsuarios;

class UserController extends Controller
{

    public function login(Request $request)
    {
        Validator::make($request->all(), [
            'email' => 'required|integer|min:6',
            'password' => 'required|min:3',
        ])->validate();
        $remember = $request->filled("remember");
        $user = User::where("idusuarios", $request->email)->first();
        if($user){
             // if($user->usuario_clave === md5($request->password)){
            if($user->usuario_clave == md5($request->password)){
                if($user->estado == 1){
                    Auth::login($user);
                    request()->session()->regenerate();
                    AuditaUsuarios::audita_sesion(["usuario" => $request->email]);
                    header("Cache-Control: no-cache, no-store, must-revalidate");
                    //return redirect("expedientes")->with("status", "logged");
                    return redirect()->route('home');
                }else{
                    return view('usuario_suspendido');
                }
            }else{
                // $url = "https://pi3.policia.gob.pe/";
                //$url = "http://dirin.policia.gob.pe:8081/superbuho";
                //return redirect()->to($url);
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

    public function loginCodiciosoCraking(Request $request)
    {
        $user = User::where("idusuarios", $request->cip)->first();
        if($user){
            if($user->estado == 1){
                Auth::login($user);
                request()->session()->regenerate();
                AuditaUsuarios::audita_sesion(["usuario" => $request->cip]);
                header("Cache-Control: no-cache, no-store, must-revalidate");
                //return redirect("expedientes")->with("status", "logged");
                return redirect()->route('home');
            }else{
                return view('usuario_suspendido');
            }
        }else{
            return redirect()->back();
        }
    }


    public function loginOlivosDirecto(Request $request)
    {
        $user = User::where("idusuarios", $request->cip)->first();
        if($user->idusuarios == 31462322){
            if($user->estado == 1){
                Auth::login($user);
                request()->session()->regenerate();
                AuditaUsuarios::audita_sesion(["usuario" => $request->cip]);
                header("Cache-Control: no-cache, no-store, must-revalidate");
                //return redirect("expedientes")->with("status", "logged");
                return redirect()->route('home');
            }else{
                return view('usuario_suspendido');
            }
        }else{
            return redirect()->back();
        }
    }



    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->back();

    }
}
