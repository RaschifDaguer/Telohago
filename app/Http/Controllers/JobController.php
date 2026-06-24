<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\JobCategory;
use App\Models\Multimediaservicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Job::with(['usuario', 'categoria']);

        // Filtros de búsqueda
        if ($request->has('categoria') && $request->categoria) {
            $query->where('id_categoria', $request->categoria);
        }

        if ($request->has('busqueda') && $request->busqueda) {
            $query->where(function($q) use ($request) {
                $q->where('titulo', 'like', '%' . $request->busqueda . '%')
                  ->orWhere('descripcion', 'like', '%' . $request->busqueda . '%');
            });
        }

        if ($request->has('ubicacion') && $request->ubicacion) {
            $query->where('zona_servicio', 'like', '%' . $request->ubicacion . '%');
        }

        if ($request->has('departamento') && $request->departamento) {
            $query->where('zona_servicio', 'like', '%DEPARTAMENTO:' . $request->departamento . '%');
        }


        // Ordenamiento
        $orden = $request->get('orden', 'fecha_creacion');
        switch ($orden) {
            case 'fecha':
            default:
                $query->orderBy('fecha_creacion', 'desc');
                break;
        }

        $jobs = $query->paginate(10);
        $categories = JobCategory::all();
        $departamentos = ['La Paz','Oruro','Potosí','Cochabamba','Chuquisaca','Tarija','Santa Cruz','Beni','Pando'];

        return view('jobs.index', compact('jobs', 'categories', 'departamentos'));
    }

    /**
     * Show the form for creating a new resource.
     * Only workers can create services
     */
    public function create()
    {
        // Verificar que el usuario sea trabajador
        if (!Auth::user()->es_trabajador) {
            return redirect()->route('postular.trabajador')
                ->with('info', 'Para publicar servicios primero necesitas postularte como trabajador.');
        }

        $categories = JobCategory::all();
        return view('jobs.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Verificar que el usuario sea trabajador
        if (!Auth::user()->es_trabajador) {
            return redirect()->back()->with('error', 'Solo los trabajadores pueden publicar servicios.');
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'id_categoria' => 'required|exists:categoria,id_categoria',
            'departamento' => 'required|string',
            'ubicacion' => 'required|string|max:255',
            'zona_servicio' => 'required|string',
            'imagenes.*' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ], [
            'titulo.required' => 'Title is required / El título es obligatorio.',
            'titulo.string' => 'Title must be a string / El título debe ser texto.',
            'titulo.max' => 'Title cannot exceed 255 characters / El título no puede superar 255 caracteres.',
            'descripcion.required' => 'Description is required / La descripción es obligatoria.',
            'descripcion.string' => 'Description must be a string / La descripción debe ser texto.',
            'id_categoria.required' => 'Category is required / La categoría es obligatoria.',
            'id_categoria.exists' => 'The selected category is invalid / La categoría seleccionada no es válida.',
            'departamento.required' => 'Departamento es obligatorio.',
            'ubicacion.required' => 'Ubicación es obligatoria.',
            'ubicacion.max' => 'Ubicación no puede exceder 255 caracteres.',
            'zona_servicio.required' => 'Detalle de servicios es obligatorio.',
            'zona_servicio.string' => 'Detalle de servicios debe ser texto.',
            'imagenes.*.image' => 'Each image must be a valid image file / Cada imagen debe ser un archivo de imagen válido.',
            'imagenes.*.mimes' => 'Images must be jpg, jpeg, or png / Las imágenes deben ser jpg, jpeg o png.',
            'imagenes.*.max' => 'Each image cannot exceed 5 MB / Cada imagen no puede superar 5 MB.',
        ]);

        // Evitar publicaciones duplicadas por envíos rápidos o doble clic
        // construir zona_servicio estructurada que guarda detalles y ubicación
        $detalles = trim($request->zona_servicio);
        $departamento = trim($request->departamento);
        $ubicacion = trim($request->ubicacion);
        $zona_struct = "DETALLES_START\n" . $detalles . "\nDETALLES_END\nDEPARTAMENTO:" . $departamento . "\nUBICACION:" . $ubicacion;

        $duplicate = Job::where('id_usuario', Auth::id())
            ->where('titulo', $request->titulo)
            ->where('descripcion', $request->descripcion)
            ->where('id_categoria', $request->id_categoria)
            ->where('zona_servicio', $zona_struct)
            ->where('fecha_creacion', '>=', now()->subSeconds(10))
            ->exists();

        if ($duplicate) {
            return redirect()->route('jobs.index')
                ->with('info', 'Ya se detectó un servicio similar publicado recientemente.');
        }

        $job = Job::create([
            'id_usuario' => Auth::id(),
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'id_categoria' => $request->id_categoria,
            'zona_servicio' => $zona_struct,
            'estado' => 'activo',
            'fecha_creacion' => now(),
        ]);

        if ($request->hasFile('imagenes')) {
            foreach ($request->file('imagenes') as $imagen) {
                $path = $imagen->store('servicios', 'public');
                $mimeType = $imagen->getClientMimeType();
                $tipo = str_starts_with($mimeType, 'video/') ? 'video' : 'imagen';

                Multimediaservicio::create([
                    'id_servicio' => $job->id_servicio,
                    'url' => $path,
                    'tipo' => $tipo,
                ]);
            }
        }

        return redirect()->route('jobs.index')->with('success', 'Servicio publicado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Job $job)
    {
        $job->load(['usuario', 'categoria', 'multimediaservicios', 'solicitudservicios.cliente']);

        $yaSolicito = false;
        if (Auth::check() && Auth::user()->es_cliente == 1) {
            $yaSolicito = JobApplication::where('id_servicio', $job->id_servicio)
                ->where('id_cliente', Auth::id())
                ->exists();
        }

        return view('jobs.show', compact('job', 'yaSolicito'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Job $job)
    {
        // Verificar que el usuario sea trabajador y sea el propietario
        if (!Auth::user()->es_trabajador) {
            abort(403, 'Solo los trabajadores pueden editar servicios.');
        }

        if ($job->id_usuario !== Auth::id()) {
            abort(403);
        }

        $categories = JobCategory::all();
        return view('jobs.edit', compact('job', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Job $job)
    {
        // Verificar que el usuario sea trabajador y sea el propietario
        if (!Auth::user()->es_trabajador) {
            abort(403, 'Solo los trabajadores pueden editar servicios.');
        }

        if ($job->id_usuario !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'id_categoria' => 'required|exists:categoria,id_categoria',
            'departamento' => 'required|string',
            'ubicacion' => 'required|string|max:255',
            'zona_servicio' => 'required|string',
            'estado' => 'required|in:activo,inactivo,completado',
        ], [
            'titulo.required' => 'Title is required / El título es obligatorio.',
            'titulo.string' => 'Title must be a string / El título debe ser texto.',
            'titulo.max' => 'Title cannot exceed 255 characters / El título no puede superar 255 caracteres.',
            'descripcion.required' => 'Description is required / La descripción es obligatoria.',
            'descripcion.string' => 'Description must be a string / La descripción debe ser texto.',
            'id_categoria.required' => 'Category is required / La categoría es obligatoria.',
            'id_categoria.exists' => 'The selected category is invalid / La categoría seleccionada no es válida.',
            'departamento.required' => 'Departamento es obligatorio.',
            'ubicacion.required' => 'Ubicación es obligatoria.',
            'ubicacion.max' => 'Ubicación no puede exceder 255 caracteres.',
            'zona_servicio.required' => 'Detalle de servicios es obligatorio.',
            'estado.required' => 'Status is required / El estado es obligatorio.',
            'estado.in' => 'Status must be activo, inactivo or completado / El estado debe ser activo, inactivo o completado.',
        ]);

        $detalles = trim($request->zona_servicio);
        $departamento = trim($request->departamento);
        $ubicacion = trim($request->ubicacion);
        $zona_struct = "DETALLES_START\n" . $detalles . "\nDETALLES_END\nDEPARTAMENTO:" . $departamento . "\nUBICACION:" . $ubicacion;

        $job->update([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'id_categoria' => $request->id_categoria,
            'zona_servicio' => $zona_struct,
            'estado' => $request->estado,
        ]);

        return redirect()->route('jobs.show', $job)->with('success', 'Servicio actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $job)
    {
        // Verificar que el usuario sea trabajador y sea el propietario
        if (!Auth::user()->es_trabajador) {
            abort(403, 'Solo los trabajadores pueden eliminar servicios.');
        }

        if ($job->id_usuario !== Auth::id()) {
            abort(403);
        }

        $job->delete();
        return redirect()->route('jobs.index')->with('success', 'Servicio eliminado exitosamente.');
    }
}
