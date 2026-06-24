<?php

namespace App\Http\Controllers;

use App\Models\Historialestado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\HistorialestadoRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class HistorialestadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $historialestados = Historialestado::paginate();

        return view('historialestado.index', compact('historialestados'))
            ->with('i', ($request->input('page', 1) - 1) * $historialestados->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $historialestado = new Historialestado();

        return view('historialestado.create', compact('historialestado'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HistorialestadoRequest $request): RedirectResponse
    {
        Historialestado::create($request->validated());

        return Redirect::route('historialestados.index')
            ->with('success', 'Historialestado created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $historialestado = Historialestado::find($id);

        return view('historialestado.show', compact('historialestado'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $historialestado = Historialestado::find($id);

        return view('historialestado.edit', compact('historialestado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HistorialestadoRequest $request, Historialestado $historialestado): RedirectResponse
    {
        $historialestado->update($request->validated());

        return Redirect::route('historialestados.index')
            ->with('success', 'Historialestado updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Historialestado::find($id)->delete();

        return Redirect::route('historialestados.index')
            ->with('success', 'Historialestado deleted successfully');
    }
}
