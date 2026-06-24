<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Dashboard para CLIENTES
     * Muestra sus solicitudes enviadas y su estado
     */
    public function cliente()
    {
        // Estadísticas para el cliente
        $stats = [
            'solicitudes_enviadas' => JobApplication::where('id_cliente', Auth::id())->count(),
            'solicitudes_pendientes' => JobApplication::where('id_cliente', Auth::id())->where('estado', 'pendiente')->count(),
            'solicitudes_aceptadas' => JobApplication::where('id_cliente', Auth::id())->where('estado', 'aceptado')->count(),
            'solicitudes_completadas' => JobApplication::where('id_cliente', Auth::id())->where('estado', 'completada')->count(),
        ];

        // Solicitudes enviadas por el cliente
        $solicitudes = JobApplication::with(['servicio', 'servicio.usuario', 'servicio.categoria'])
            ->where('id_cliente', Auth::id())
            ->orderBy('fecha_solicitud', 'desc')
            ->paginate(10);

        return view('dashboard.cliente', compact('stats', 'solicitudes'));
    }

    /**
     * Dashboard para TRABAJADORES
     * Muestra sus servicios publicados y las solicitudes recibidas
     */
    public function trabajador()
    {
        // Estadísticas para el trabajador
        $stats = [
            'servicios_publicados' => Job::where('id_usuario', Auth::id())->count(),
            'servicios_activos' => Job::where('id_usuario', Auth::id())->where('estado', 'activo')->count(),
            'solicitudes_recibidas' => JobApplication::whereHas('servicio', function($query) {
                $query->where('id_usuario', Auth::id());
            })->count(),
            'solicitudes_pendientes' => JobApplication::whereHas('servicio', function($query) {
                $query->where('id_usuario', Auth::id());
            })->where('estado', 'pendiente')->count(),
            'solicitudes_aceptadas' => JobApplication::whereHas('servicio', function($query) {
                $query->where('id_usuario', Auth::id());
            })->where('estado', 'aceptado')->count(),
        ];

        // Servicios publicados por el trabajador
        $servicios = Job::with(['usuario', 'categoria'])
            ->where('id_usuario', Auth::id())
            ->orderBy('fecha_creacion', 'desc')
            ->paginate(10);

        // Solicitudes recibidas para los servicios del trabajador
        $solicitudes_recibidas = JobApplication::with(['cliente', 'servicio'])
            ->whereHas('servicio', function($query) {
                $query->where('id_usuario', Auth::id());
            })
            ->orderBy('fecha_solicitud', 'desc')
            ->paginate(10);

        $usuario = Auth::user();
        return view('dashboard.trabajador', compact('stats', 'servicios', 'solicitudes_recibidas', 'usuario'));
    }

    /**
     * Mis solicitudes (CLIENTE)
     */
    public function misSolicitudes()
    {
        $solicitudes = JobApplication::with(['servicio', 'servicio.usuario', 'servicio.categoria'])
            ->where('id_cliente', Auth::id())
            ->orderBy('fecha_solicitud', 'desc')
            ->paginate(10);

        return view('dashboard.mis-solicitudes', compact('solicitudes'));
    }

    /**
     * Solicitudes recibidas (TRABAJADOR)
     */
    public function solicitudesRecibidas()
    {
        $solicitudes = JobApplication::with(['cliente', 'servicio'])
            ->whereHas('servicio', function($query) {
                $query->where('id_usuario', Auth::id());
            })
            ->orderBy('fecha_solicitud', 'desc')
            ->paginate(10);

        return view('dashboard.solicitudes-recibidas', compact('solicitudes'));
    }

    public function postularTrabajador()
    {
        if (Auth::user()->es_trabajador) {
            return redirect()->route('dashboard.trabajador');
        }

        return view('dashboard.postular-trabajador');
    }
}
