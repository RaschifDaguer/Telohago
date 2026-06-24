<?php

namespace App\Http\Controllers;

use App\Models\Resena;
use App\Models\Usuario;
use App\Models\Solicitudservicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\ResenaRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ResenaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $resenas = Resena::paginate();

        return view('resena.index', compact('resenas'))
            ->with('i', ($request->input('page', 1) - 1) * $resenas->perPage());
    }

    /**
     * Show all reviews for a specific user (worker profile)
     */
    public function userProfile($id_trabajador): View
    {
        $usuario = Usuario::findOrFail($id_trabajador);
        $resenas = Resena::where('id_trabajador', $id_trabajador)
            ->with('usuarioCliente', 'solicitudservicio')
            ->orderByDesc('fecha')
            ->paginate(10);
        
        return view('resena.user-profile', compact('usuario', 'resenas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $resena = new Resena();

        return view('resena.create', compact('resena'));
    }

    /**
     * Show form for creating a review for a job application
     */
    public function createForApplication($id_solicitud): View
    {
        $solicitud = Solicitudservicio::with('usuario', 'servicio')->findOrFail($id_solicitud);
        
        // Verify that the current user is the client who hired the worker
        if ($solicitud->id_cliente !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
        
        // Only allow leaving a review for finalized jobs
        if ($solicitud->estado !== 'finalizado') {
            return redirect()->route('applications.show', $id_solicitud)->with('error', 'Solo puedes dejar una reseña cuando el trabajador marcó el trabajo como finalizado.');
        }

        // Check if review already exists
        $existingReview = Resena::where('id_solicitud', $id_solicitud)->first();
        if ($existingReview) {
            return redirect()->route('resenas.show', $existingReview->id_resena)
                ->with('info', 'Ya has dejado una reseña para este trabajo');
        }
        
        return view('resena.create-for-application', compact('solicitud'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ResenaRequest $request): RedirectResponse
    {
        Resena::create($request->validated());
        
        // Update the worker's average rating
        $resena = Resena::latest()->first();
        if ($resena && $resena->id_trabajador) {
            $usuario = Usuario::find($resena->id_trabajador);
            if ($usuario) {
                $usuario->updateAverageRating();
            }
        }

        return Redirect::route('resenas.index')
            ->with('success', 'Reseña creada exitosamente.');
    }

    /**
     * Store review for a job application
     */
    public function storeForApplication(Request $request, $id_solicitud): RedirectResponse
    {
        $solicitud = Solicitudservicio::findOrFail($id_solicitud);
        
        // Verify authorization
        if ($solicitud->id_cliente !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
        
        // Validate input
        $validated = $request->validate([
            'puntuacion' => 'required|integer|between:1,5',
            'comentario' => 'required|string|max:1000',
        ]);

        // Prevent duplicate review for the same application
        $existingReview = Resena::where('id_solicitud', $id_solicitud)->first();
        if ($existingReview) {
            return Redirect::route('resenas.show', $existingReview->id_resena)
                ->with('info', 'Ya existe una reseña para este trabajo.');
        }

        // Create review
        $resena = Resena::create([
            'id_solicitud' => $id_solicitud,
            'id_cliente' => Auth::id(),
            'id_trabajador' => $solicitud->servicio->id_usuario,
            'puntuacion' => $validated['puntuacion'],
            'comentario' => $validated['comentario'],
            'fecha' => now(),
        ]);
        
        // Update worker's average rating
        $usuario = Usuario::find($resena->id_trabajador);
        if ($usuario) {
            $usuario->updateAverageRating();
        }

        return Redirect::route('applications.show', $id_solicitud)
            ->with('success', 'Reseña creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $resena = Resena::with('usuarioCliente', 'usuarioTrabajador', 'solicitudservicio')->findOrFail($id);

        return view('resena.show', compact('resena'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $resena = Resena::find($id);

        return view('resena.edit', compact('resena'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ResenaRequest $request, Resena $resena): RedirectResponse
    {
        $resena->update($request->validated());
        
        // Update worker's average rating
        if ($resena->id_trabajador) {
            $usuario = Usuario::find($resena->id_trabajador);
            if ($usuario) {
                $usuario->updateAverageRating();
            }
        }

        return Redirect::route('resenas.index')
            ->with('success', 'Reseña actualizada exitosamente');
    }

    public function destroy($id): RedirectResponse
    {
        $resena = Resena::find($id);
        $trabajador_id = $resena->id_trabajador;
        $resena->delete();
        
        // Update worker's average rating after deletion
        if ($trabajador_id) {
            $usuario = Usuario::find($trabajador_id);
            if ($usuario) {
                $usuario->updateAverageRating();
            }
        }

        return Redirect::route('resenas.index')
            ->with('success', 'Reseña eliminada exitosamente');
    }
}
