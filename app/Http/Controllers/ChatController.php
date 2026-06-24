<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChatRequest;
use App\Models\Chat;
use App\Models\Solicitudservicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ChatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $chats = Chat::paginate();

        return view('chat.index', compact('chats'))
            ->with('i', ($request->input('page', 1) - 1) * $chats->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $chat = new Chat();

        return view('chat.create', compact('chat'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ChatRequest $request): RedirectResponse
    {
        Chat::create($request->validated());

        return Redirect::route('chats.index')
            ->with('success', 'Chat created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $chat = Chat::with(['mensajes.usuario', 'solicitudservicio.servicio', 'solicitudservicio.usuario'])
            ->findOrFail($id);

        $solicitud = $chat->solicitudservicio;
        $userId = Auth::id();
        $isAuthorized = $solicitud && (
            $solicitud->id_cliente === $userId ||
            optional($solicitud->servicio)->id_usuario === $userId
        );

        if (!$isAuthorized) {
            abort(403, 'Unauthorized');
        }

        $messages = $chat->mensajes()->orderBy('fecha_envio', 'asc')->get();

        return view('chat.show', compact('chat', 'messages'));
    }

    public function openBySolicitud($id_solicitud): RedirectResponse
    {
        $solicitud = Solicitudservicio::with('servicio')->findOrFail($id_solicitud);
        $userId = Auth::id();

        if ($solicitud->id_cliente !== $userId && optional($solicitud->servicio)->id_usuario !== $userId) {
            abort(403, 'Unauthorized');
        }

        $chat = Chat::firstOrCreate(
            ['id_solicitud' => $id_solicitud],
            ['fecha_creacion' => now(), 'activo' => true]
        );

        return Redirect::route('chats.show', $chat->id_chat);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $chat = Chat::find($id);

        return view('chat.edit', compact('chat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ChatRequest $request, Chat $chat): RedirectResponse
    {
        $chat->update($request->validated());

        return Redirect::route('chats.index')
            ->with('success', 'Chat updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Chat::find($id)->delete();

        return Redirect::route('chats.index')
            ->with('success', 'Chat deleted successfully');
    }
}
