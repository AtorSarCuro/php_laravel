<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Exception;
use Illuminate\Http\Request;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        // Opcional: Fuerza selección de cuenta cada vez (útil para testing)
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])  // ← Añade esto si quieres elegir cuenta siempre
            ->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            // Verifica si hay error de Google (ej: access_denied)
            if ($request->has('error')) {
                return redirect('/')->with('error', 'Error de Google: ' . $request->get('error_description'));
            }

            $googleUser = Socialite::driver('google')->user();

            $user = User::where('google_id', $googleUser->id)->first();

            if ($user) {
                Auth::login($user, true);  // ← true para remember me
            } else {
                $user = User::where('email', $googleUser->email)->first();

                if ($user) {
                    $user->update([
                        'google_id' => $googleUser->id,
                        'avatar' => $googleUser->avatar ?? null,
                    ]);
                } else {
                    $user = User::create([
                        'name' => $googleUser->name,
                        'email' => $googleUser->email,
                        'google_id' => $googleUser->id,
                        'avatar' => $googleUser->avatar ?? null,
                    ]);
                }
                Auth::login($user, true);  // ← true aquí también
            }

            // Limpia cualquier flash session vieja
            $request->session()->regenerate();

            return redirect()->route('home')->with('success', '¡Bienvenido ' . $user->name . '!');

        } catch (Exception $e) {
            // Log del error para debug (revisa storage/logs/laravel.log)
            \Log::error('Google Login Error: ' . $e->getMessage());
            return redirect('/')->with('error', 'Error al iniciar sesión con Google. Inténtalo de nuevo.');
        }
    }
}
