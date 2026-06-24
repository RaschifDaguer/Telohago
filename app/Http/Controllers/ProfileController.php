<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        /** @var Usuario $user */
        $user = Auth::user();

        $rules = [
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'fecha_nacimiento' => 'nullable|date|before:today',
            'direccion' => 'nullable|string|max:500',
            'correo' => ['nullable', 'email', 'max:255', Rule::unique('usuario')->ignore($user->id_usuario, 'id_usuario')],
            'correo_laboral' => 'nullable|email|max:255',
        ];

        // Reglas específicas por rol o cuando el cliente se postula como trabajador
        if ($request->has('postular_trabajador') && !$user->es_trabajador) {
            $rules['experiencia'] = 'nullable|string|max:1000';
            $rules['habilidades'] = 'nullable|string|max:500';
            $rules['carnet_numero'] = 'required|string|max:50';
            $rules['carnet_foto'] = 'required|image|mimes:jpg,jpeg,png|max:5120';
            $rules['documentos.*'] = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120';
        } elseif ($user->es_trabajador) {
            $rules['experiencia'] = 'nullable|string|max:1000';
            $rules['habilidades'] = 'nullable|string|max:500';
            $rules['carnet_numero'] = 'nullable|string|max:50';
            $rules['carnet_foto'] = 'nullable|image|mimes:jpg,jpeg,png|max:5120';
            $rules['documentos.*'] = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120';
        }

        if ($user->es_cliente) {
            $rules['empresa'] = 'nullable|string|max:255';
            $rules['sitio_web'] = 'nullable|url|max:255';
        }

        $validated = $request->validate($rules);

        if (!$request->filled('correo')) {
            $validated['correo'] = $user->correo;
        }

        if ($request->has('postular_trabajador') && !$user->es_trabajador) {
            $validated['es_trabajador'] = 1;
        }

        // Manejar archivos subidos
        if ($request->hasFile('carnet_foto')) {
            $file = $request->file('carnet_foto');
            $path = $file->store('documentos_trabajador/carnets', 'public');
            $validated['carnet_foto'] = $path;
        }

        // Guardar múltiples documentos y registrar rutas en una tabla auxiliar (o campo JSON)
        $documentPaths = [];
        if ($request->hasFile('documentos')) {
            foreach ($request->file('documentos') as $doc) {
                $path = $doc->store('documentos_trabajador/docs', 'public');
                $documentPaths[] = $path;
            }
        }

        // Actualizar el usuario
        $user->update($validated);

        // Guardar rutas de documentos en campo JSON 'documentos_trabajador' si existe
        if (!empty($documentPaths)) {
            // Si la columna no existe, el siguiente paso será añadir una migración.
            $user->documentos_trabajador = json_encode($documentPaths);
            $user->save();
        }

        return redirect()->back()->with('success', 'Perfil actualizado correctamente.');
    }
}
