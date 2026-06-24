<?php

namespace App\Http\Controllers;

use App\Models\Multimediaservicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\MultimediaservicioRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class MultimediaservicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $multimediaservicios = Multimediaservicio::paginate();

        return view('multimediaservicio.index', compact('multimediaservicios'))
            ->with('i', ($request->input('page', 1) - 1) * $multimediaservicios->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $multimediaservicio = new Multimediaservicio();

        return view('multimediaservicio.create', compact('multimediaservicio'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MultimediaservicioRequest $request): RedirectResponse
    {
        Multimediaservicio::create($request->validated());

        return Redirect::route('multimediaservicios.index')
            ->with('success', 'Multimediaservicio created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $multimediaservicio = Multimediaservicio::find($id);

        return view('multimediaservicio.show', compact('multimediaservicio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $multimediaservicio = Multimediaservicio::find($id);

        return view('multimediaservicio.edit', compact('multimediaservicio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MultimediaservicioRequest $request, Multimediaservicio $multimediaservicio): RedirectResponse
    {
        $multimediaservicio->update($request->validated());

        return Redirect::route('multimediaservicios.index')
            ->with('success', 'Multimediaservicio updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Multimediaservicio::find($id)->delete();

        return Redirect::route('multimediaservicios.index')
            ->with('success', 'Multimediaservicio deleted successfully');
    }
}
