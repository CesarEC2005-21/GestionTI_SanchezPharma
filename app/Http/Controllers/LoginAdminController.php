<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\RateLimiter;

class LoginAdminController extends Controller
{
    // Máximo de intentos para ingresar el código
    protected $maxVerificationAttempts = 5;
    protected $decayMinutes = 1; // 1 minuto de bloqueo

    public function index(){
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('homeAdmin');
        }
        return view('auth.loginAdmin');
    }

    public function login(LoginRequest $request)
    {
        $maxAttempts = 5;
        $decayMinutes = 5;
        $ipKey = 'login:' . $request->ip();

        // Verificar si está bloqueado por demasiados intentos
        if (RateLimiter::tooManyAttempts($ipKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($ipKey);
            $minutes = ceil($seconds / 60);
            return redirect()->route('loginAdmin')
                ->with([
                    'locked' => true,
                    'lock_seconds' => $seconds,
                ])
                ->withErrors(['failed' => "Demasiados intentos fallidos. Intenta nuevamente en {$minutes} minutos."]);
        }


        $credentials = $request->getCredentials();

        // Verifica credenciales
        if (!Auth::validate($credentials)) {
            // Registrar intento fallido
            RateLimiter::hit($ipKey, $decayMinutes * 60);
            return redirect()->route('loginAdmin')->withErrors(['failed' => 'Usuario o contraseña incorrectos.']);
        }

        // Si el login fue correcto, limpiar contador de RateLimiter
        RateLimiter::clear($ipKey);

        /** @var \App\Models\User $user */
        $user = Auth::getProvider()->retrieveByCredentials($credentials);

        if (!$user || !$user->isAdmin()) {
            return response('Acceso denegado, no eres administrador.', 403);
        }

        // Verificar bloqueo por intentos fallidos de verificación
        $verifyKey = 'verify:' . $user->id;
        if (RateLimiter::tooManyAttempts($verifyKey, $this->maxVerificationAttempts)) {
            $seconds = RateLimiter::availableIn($verifyKey);
            return redirect()->route('loginAdmin')
                ->withErrors(['failed' => "Demasiados intentos fallidos. Intenta nuevamente en {$seconds} segundos."]);
        }

        // Si ya tiene un código activo y vigente, reutilízalo (evita spam)
        if ($user->verification_code && Carbon::now()->lt($user->verification_code_expires_at)) {
            $verificationCode = $user->verification_code;
        } else {
            // Generar nuevo código numérico de 6 dígitos
            $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $user->update([
                'verification_code' => $verificationCode,
                'verification_code_expires_at' => Carbon::now()->addMinutes(5)
            ]);
        }

        // Enviar correo
        try {
            Mail::to($user->email)->send(new VerificationCodeMail($verificationCode));
        } catch (\Exception $e) {
            Log::error('Error al enviar correo de verificación: ' . $e->getMessage());
            return redirect()->route('loginAdmin')
                ->withErrors('No se pudo enviar el correo de verificación. Intenta más tarde.');
        }

        // Guardar ID y contador de intentos en sesión
        $request->session()->put('verification_user_id', $user->id);
        $request->session()->put('verify_attempts', 0);

        return redirect()->route('verifyAdmin');
    }


    public function verifyCode(Request $request){
        $request->validate([
            'verification_code' => 'required|string|size:6|regex:/^\d+$/'
        ]);

        $userId = $request->session()->get('verification_user_id');
        if (!$userId) {
            return redirect()->route('loginAdmin')
                ->withErrors('Sesión expirada, por favor inicia sesión nuevamente.');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('loginAdmin')
                ->withErrors('Usuario no encontrado.');
        }

        // Rate limiting: cuenta intentos fallidos
        $verifyKey = 'verify:'.$user->id;
        if (RateLimiter::tooManyAttempts($verifyKey, $this->maxVerificationAttempts)) {
            $seconds = RateLimiter::availableIn($verifyKey);
            return back()->withErrors([
                'verification_code' => "Demasiados intentos fallidos. Intenta nuevamente en {$seconds} segundos."
            ]);
        }

        // Validación de código
        if ($user->verification_code !== $request->verification_code) {
            $attempts = $request->session()->get('verify_attempts', 0) + 1;
            $request->session()->put('verify_attempts', $attempts);
            
            RateLimiter::hit($verifyKey, $this->decayMinutes * 60);
            
            return back()->withErrors([
                'verification_code' => 'Código de verificación incorrecto.'
            ])->withInput();
        }

        // Valida expiración
        if (Carbon::now()->gt($user->verification_code_expires_at)) {
            return back()->withErrors([
                'verification_code' => 'El código de verificación ha expirado.'
            ])->withInput();
        }

        // Login exitoso: limpia códigos y sesiones
        $user->update([
            'verification_code' => null,
            'verification_code_expires_at' => null,
            'ultimo_login' => now(),
        ]);

        Auth::login($user);

        // Limpiar rate limiting
        RateLimiter::clear($verifyKey);
        $request->session()->forget('verification_user_id');
        $request->session()->forget('verify_attempts');

        // Log de acceso exitoso
        Log::info("Login de admin exitoso: {$user->email}, IP: {$request->ip()}");

        return $this->authenticated($request, $user);
    }

    public function showVerificationForm(){
        return view('auth.verifyAdmin');
    }

    public function authenticated(Request $request, $user){
        return redirect()->route('homeAdmin');
    }
}
