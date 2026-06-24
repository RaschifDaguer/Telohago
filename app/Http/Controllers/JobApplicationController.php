<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->es_cliente) {
            // Cliente ve sus solicitudes enviadas
            $applications = JobApplication::with(['servicio', 'servicio.usuario', 'servicio.categoria'])
                ->where('id_cliente', Auth::id())
                ->orderBy('fecha_solicitud', 'desc')
                ->paginate(10);
        } elseif (Auth::user()->es_trabajador) {
            // Trabajador ve las solicitudes a sus servicios
            $applications = JobApplication::with(['cliente', 'servicio'])
                ->whereHas('servicio', function($query) {
                    $query->where('id_usuario', Auth::id());
                })
                ->orderBy('fecha_solicitud', 'desc')
                ->paginate(10);
        } else {
            abort(403);
        }

        return view('applications.index', compact('applications'));
    }

    /**
     * Show the form for creating a new resource.
     * Only clients can request services
     */
    public function create(Request $request)
    {
        $job = Job::findOrFail($request->job_id);

        // Verificar que el usuario sea cliente
        if (!Auth::user()->es_cliente) {
            abort(403, 'Solo los clientes pueden solicitar servicios.');
        }

        // El autor del servicio no puede solicitar su propio trabajo
        if ($job->id_usuario === Auth::id()) {
            return redirect()->route('jobs.show', $job)->with('error', 'No puedes solicitar tu propio servicio.');
        }
        // Verificar que el servicio esté activo
        if ($job->estado !== 'activo') {
            return redirect()->route('jobs.show', $job)->with('error', 'Este servicio ya no está disponible.');
        }

        // Verificar que no haya solicitado ya
        $existingApplication = JobApplication::where('id_cliente', Auth::id())
            ->where('id_servicio', $job->id_servicio)
            ->first();

        if ($existingApplication) {
            return redirect()->route('jobs.show', $job)->with('error', 'Ya has solicitado este servicio.');
        }

        return view('applications.create', compact('job'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'servicio_id' => 'required|exists:servicio,id_servicio',
            'mensaje' => 'nullable|string|max:1000',
        ], [
            'servicio_id.required' => 'Service is required / El servicio es obligatorio.',
            'servicio_id.exists' => 'The selected service is invalid / El servicio seleccionado no es válido.',
            'mensaje.string' => 'Message must be a string / El mensaje debe ser texto.',
            'mensaje.max' => 'Message cannot exceed 1000 characters / El mensaje no puede superar 1000 caracteres.',
        ]);

        $job = Job::findOrFail($request->servicio_id);

        // Verificar que el usuario sea cliente
        if (!Auth::user()->es_cliente) {
            return redirect()->back()->with('error', 'Solo los clientes pueden solicitar servicios.');
        }

        // El autor del servicio no puede solicitar su propio trabajo
        if ($job->id_usuario === Auth::id()) {
            return redirect()->back()->with('error', 'No puedes solicitar tu propio servicio.');
        }
        // Verificar que el servicio esté activo
        if ($job->estado !== 'activo') {
            return redirect()->back()->with('error', 'Este servicio ya no está disponible.');
        }

        // Verificar que no haya solicitado ya
        $existingApplication = JobApplication::where('id_cliente', Auth::id())
            ->where('id_servicio', $request->servicio_id)
            ->first();

        if ($existingApplication) {
            return redirect()->back()->with('error', 'Ya has solicitado este servicio.');
        }

        JobApplication::create([
            'id_cliente' => Auth::id(),
            'id_servicio' => $request->servicio_id,
            'fecha_solicitud' => now(),
            'estado' => 'pendiente',
            'direccion_trabajo' => $job->zona_servicio,
            'descripcion_extra' => $request->mensaje,
        ]);

        return redirect()->route('jobs.show', $job)->with('success', 'Has solicitado exitosamente este servicio.');
    }

    /**
     * Display the specified resource.
     */
    public function show(JobApplication $application)
    {
        // Verificar permisos: puede ver la solicitud si es el cliente que la envió o el trabajador dueño del servicio
        $application->load(['cliente', 'servicio', 'servicio.usuario', 'servicio.categoria']);

        $canViewAsCliente = Auth::user()->es_cliente && $application->id_cliente === Auth::id();
        $canViewAsTrabajador = Auth::user()->es_trabajador && $application->servicio->id_usuario === Auth::id();

        if (! $canViewAsCliente && ! $canViewAsTrabajador) {
            abort(403);
        }

        return view('applications.show', compact('application'));
    }

    /**
     * Show the form to finalize a completed job and upload proof.
     */
    public function finalize(JobApplication $application)
    {
        if (! Auth::user()->es_trabajador || $application->servicio->id_usuario !== Auth::id()) {
            abort(403);
        }

        if (! in_array($application->estado, ['aceptado', 'en_proceso'])) {
            return redirect()->route('applications.index')->with('info', 'Solo puedes finalizar trabajos aceptados.');
        }

        $application->load(['cliente', 'servicio']);
        return view('applications.finalize', compact('application'));
    }

    /**
     * Store the finalization details and proof photos.
     */
    public function complete(Request $request, JobApplication $application)
    {
        if (! Auth::user()->es_trabajador || $application->servicio->id_usuario !== Auth::id()) {
            abort(403);
        }

        if (! in_array($application->estado, ['aceptado', 'en_proceso'])) {
            return redirect()->route('applications.index')->with('error', 'Este trabajo no puede finalizarse en su estado actual.');
        }

        $existingPhotos = $application->fotos_finales ?? [];
        $maxPhotos = 5;
        $available = $maxPhotos - count($existingPhotos);

        $request->validate([
            'detalles_finales' => 'required|string|max:1000',
            'fotos_finales' => "nullable|array|max:{$available}",
            'fotos_finales.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,bmp,webp,svg,tiff,tif,pdf|max:10240',
        ], [
            'detalles_finales.required' => 'Describe qué hiciste para finalizar el trabajo.',
            'fotos_finales.max' => "Solo puedes agregar {$available} archivo(s) más (máximo {$maxPhotos} en total).",
            'fotos_finales.*.file' => 'Cada comprobante debe ser un archivo válido.',
            'fotos_finales.*.mimes' => 'Formatos permitidos: JPG, PNG, GIF, BMP, WebP, SVG, TIFF o PDF.',
            'fotos_finales.*.max' => 'Cada archivo no puede superar 10 MB.',
        ]);

        $newPhotos = [];
        if ($request->hasFile('fotos_finales')) {
            foreach ($request->file('fotos_finales') as $photo) {
                $newPhotos[] = $photo->store('comprobantes', 'public');
            }
        }

        $allPhotos = array_merge($existingPhotos, $newPhotos);

        $application->update([
            'estado' => 'finalizado',
            'detalles_finales' => $request->detalles_finales,
            'fotos_finales' => $allPhotos ?: null,
        ]);

        return redirect()->route('applications.show', $application)->with('success', 'Trabajo finalizado con éxito. El cliente ahora puede dejar una reseña.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JobApplication $application)
    {
        // Solo el trabajador propietario del servicio puede cambiar el estado
        if ($application->servicio->id_usuario !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'estado' => 'required|in:pendiente,aceptado,rechazado,en_proceso,finalizado,cancelado',
        ], [
            'estado.required' => 'Status is required / El estado es obligatorio.',
            'estado.in' => 'Estado inválido.',
        ]);

        $application->update(['estado' => $request->estado]);

        return redirect()->back()->with('success', 'Estado de la solicitud actualizado.');
    }

    /**
     * Accept a pending application.
     */
    public function accept(Job $job, JobApplication $application)
    {
        if ($application->id_servicio !== $job->id_servicio || $application->servicio->id_usuario !== Auth::id()) {
            abort(403);
        }

        if ($application->estado !== 'pendiente') {
            return redirect()->back()->with('error', 'Solo se pueden aceptar solicitudes pendientes.');
        }

        $application->update(['estado' => 'aceptado']);

        return redirect()->back()->with('success', 'Solicitud aceptada.');
    }

    /**
     * Reject a pending application.
     */
    public function reject(Job $job, JobApplication $application)
    {
        if ($application->id_servicio !== $job->id_servicio || $application->servicio->id_usuario !== Auth::id()) {
            abort(403);
        }

        if ($application->estado !== 'pendiente') {
            return redirect()->back()->with('error', 'Solo se pueden rechazar solicitudes pendientes.');
        }

        $application->update(['estado' => 'rechazado']);

        return redirect()->back()->with('success', 'Solicitud rechazada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JobApplication $application)
    {
        // Solo el cliente puede eliminar su propia solicitud
        if ($application->id_cliente !== Auth::id()) {
            abort(403);
        }

        // Solo si está pendiente
        if ($application->estado !== 'pendiente') {
            return redirect()->back()->with('error', 'No puedes eliminar una solicitud que ya fue revisada.');
        }

        $application->delete();
        return redirect()->route('applications.index')->with('success', 'Solicitud eliminada.');
    }
}
