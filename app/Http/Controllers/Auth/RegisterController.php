<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $validator = $this->validator($request->all());

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        event(new \Illuminate\Auth\Events\Registered($user = $this->create($request->all())));

        $this->guard()->login($user);

        if ($response = $this->registered($request, $user)) {
            return $response;
        }

        return redirect($this->redirectPath());
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        Log::info('Datos recibidos en registro:', array_keys($data));
        
        // Mensajes personalizados en español
        $messages = [
            'name.required' => 'El nombre es obligatorio.',
            'apellido.required' => 'El apellido es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password_confirmation.required' => 'Debes confirmar tu contraseña.',
            'password_confirmation.same' => 'Las contraseñas no coinciden.',
        ];
        
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:usuario,correo'],
            'telefono' => ['required', 'string', 'max:15'],
            'password' => ['required', 'string', 'min:8'],
            'password_confirmation' => ['required', 'same:password'],
        ], $messages);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @return Usuario
     */
    protected function create(array $data)
    {
        Log::info('Intentando crear usuario con email: ' . $data['email']);
        
        $user = Usuario::create([
            'nombre' => $data['name'],
            'apellido' => $data['apellido'],
            'correo' => $data['email'],
            'contrasena' => Hash::make($data['password']),
            'telefono' => $data['telefono'],
            'direccion' => '',
            'zona' => '',
            'latitud' => null,
            'longitud' => null,
            'foto_perfil' => null,
            'es_cliente' => true,
            'es_trabajador' => false,
            'es_admin' => false,
            'estado' => 'activo',
            'fecha_registro' => now(),
            'ultimo_login' => null,
        ]);
        
        Log::info('Usuario creado con ID: ' . $user->id_usuario);
        
        return $user;
    }
    
    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        Log::info('Usuario registrado y autenticado: ' . $user->correo);
        Log::info('Redirigiendo a: ' . $this->redirectPath());
        
        return redirect($this->redirectPath());
    }
    
    /**
     * Get the post register redirect path.
     *
     * @return string
     */
    public function redirectPath()
    {
        return '/home';
    }
}