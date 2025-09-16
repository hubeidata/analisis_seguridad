<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;

use Auth;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function generarTokenSession($cip){

        $date = new \DateTime();
        $caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $caracteresLength = strlen($caracteres);
        $randomString = '';
        for ($i = 0; $i < 5; $i++) {
            $randomString .= $caracteres[rand(0, $caracteresLength - 1)];
        }
        $codigo = $randomString.rand(10000, 99999);
        return $date->format('YmdHis')."".$codigo."".$cip;
    }
    public function actualizarToken($cip){
        $token_session = $this->generarTokenSession($cip);
        User::where('cip', '=' , "$cip")
            ->update(['token_session' => base64_encode($token_session)]);
    }
    public function login(Request $request)
    {

        //dd(request()->all());

        $credentials = $this->validate(request(),[
            'email' => 'email|required|string',
            'password' => 'required|string'
        ]);

        // $credentials = request()->only('email','password');
        if (Auth::attempt($credentials)){
            request()->session()->regenerate();
            $this->actualizarToken(Auth::user()->cip);

            //return $this->sendFailedLoginResponse($request);
            return redirect()->intended('home');

        }

        return back()
            ->withErrors(['email' => trans('auth.failed')])
            ->withInput(request(['email']));




//
//        $this->validateLogin($request);
//
//        // If the class is using the ThrottlesLogins trait, we can automatically throttle
//        // the login attempts for this application. We'll key this by the username and
//        // the IP address of the client making these requests into this application.
//        if (method_exists($this, 'hasTooManyLoginAttempts') &&
//            $this->hasTooManyLoginAttempts($request)) {
//            $this->fireLockoutEvent($request);
//
//            return $this->sendLockoutResponse($request);
//        }
//
//        if ($this->attemptLogin($request)) {
//            if ($request->hasSession()) {
//                $request->session()->put('auth.password_confirmed_at', time());
//            }
//
//            // return $this->sendLoginResponse($request);
//        }
//
//        //        $this->incrementLoginAttempts($request);
//
//

//
//        return $this->sendFailedLoginResponse($request);
    }


}
