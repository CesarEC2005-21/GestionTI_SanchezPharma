<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index(){
        if(Auth::check() && Auth::user()->isAdmin()){
            return redirect()->route('homeClient');
        }
        return view('auth.login');
    }

    public function login(LoginRequest $request){
        $credentials = $request->getCredentials();

        // Verificar si las credenciales son válidas
        if (!Auth::validate($credentials)) {
            // Aquí enviamos un error con clave 'login'
            return back()
                ->withErrors(['login' => 'Usuario o contraseña incorrectos'])
                ->withInput();
        }

        /** @var \App\Models\User $user */
        $user = Auth::getProvider()->retrieveByCredentials($credentials);

        // Evitar acceso a admin (según tu lógica)
        if ($user->isAdmin()) {
            return response('Acceso denegado como Admin.', 403);
        }

        // Iniciar sesión y actualizar último login
        Auth::login($user);
        $user->update(['ultimo_login' => now()]);

        return $this->authenticated($request, $user);
    }

    public function authenticated(Request $request, $user){
        return redirect()->route('homeClient');
    }
    
}
