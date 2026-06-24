<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        // TODO: Implementar sistema de mensajes completo
        return view('messages.index');
    }
}
