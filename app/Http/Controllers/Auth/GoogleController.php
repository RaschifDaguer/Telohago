<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(\Illuminate\Http\Request $request)
    {
        if ($request->has('error')) {
            return redirect()->route('login')
                ->with('error', 'Acceso denegado por Google: ' . $request->get('error_description', $request->get('error')));
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            \Log::error('Google OAuth error: ' . $e->getMessage());
            return redirect()->route('login')
                ->with('error', 'Error Google: ' . $e->getMessage());
        }

        $tokenData = [
            'google_avatar' => $googleUser->getAvatar(),
            'google_access_token' => $googleUser->token,
            'ultimo_login' => now(),
        ];

        if ($googleUser->refreshToken) {
            $tokenData['google_refresh_token'] = $googleUser->refreshToken;
        }

        $usuario = Usuario::where('google_id', $googleUser->getId())->first();

        if ($usuario) {
            $usuario->update($tokenData);
            Auth::login($usuario, true);
            return redirect()->intended('/home');
        }

        $usuario = Usuario::where('correo', $googleUser->getEmail())->first();

        if ($usuario) {
            $usuario->update(array_merge($tokenData, [
                'google_id' => $googleUser->getId(),
            ]));
            Auth::login($usuario, true);
            return redirect()->intended('/home')
                ->with('success', 'Tu cuenta ha sido vinculada con Google.');
        }

        $nameParts = explode(' ', $googleUser->getName(), 2);

        $usuario = Usuario::create(array_merge($tokenData, [
            'nombre' => $nameParts[0],
            'apellido' => $nameParts[1] ?? '',
            'correo' => $googleUser->getEmail(),
            'google_id' => $googleUser->getId(),
            'contrasena' => Hash::make(Str::random(24)),
            'telefono' => null,
            'direccion' => '',
            'zona' => '',
            'foto_perfil' => null,
            'es_cliente' => true,
            'es_trabajador' => false,
            'es_admin' => false,
            'estado' => 'activo',
            'fecha_registro' => now(),
        ]));

        Auth::login($usuario, true);
        return redirect('/home')
            ->with('success', 'Cuenta creada con Google exitosamente.');
    }
}
