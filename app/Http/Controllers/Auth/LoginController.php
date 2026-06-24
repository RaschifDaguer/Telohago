<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 🔥 VALIDACIÓN CORRECTA (SIN min:6)
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Credenciales con el campo correcto
        $credentials = [
            'correo' => $request->email,
            'password' => $request->password,
        ];

        // Intentar login
        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/home');
        }

        // Si falla
        return back()->withErrors([
            'email' => '❌ Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}