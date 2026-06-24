<?php

namespace App\Http\Controllers;

use App\Models\Solicitudservicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\SolicitudservicioRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class SolicitudservicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $solicitudservicios = Solicitudservicio::paginate();

        return view('solicitudservicio.index', compact('solicitudservicios'))
            ->with('i', ($request->input('page', 1) - 1) * $solicitudservicios->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $solicitudservicio = new Solicitudservicio();

        return view('solicitudservicio.create', compact('solicitudservicio'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SolicitudservicioRequest $request): RedirectResponse
    {
        Solicitudservicio::create($request->validated());

        return Redirect::route('solicitudservicios.index')
            ->with('success', 'Solicitudservicio created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $solicitudservicio = Solicitudservicio::find($id);

        return view('solicitudservicio.show', compact('solicitudservicio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $solicitudservicio = Solicitudservicio::find($id);

        return view('solicitudservicio.edit', compact('solicitudservicio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SolicitudservicioRequest $request, Solicitudservicio $solicitudservicio): RedirectResponse
    {
        $solicitudservicio->update($request->validated());

        return Redirect::route('solicitudservicios.index')
            ->with('success', 'Solicitudservicio updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Solicitudservicio::find($id)->delete();

        return Redirect::route('solicitudservicios.index')
            ->with('success', 'Solicitudservicio deleted successfully');
    }
}
