<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // GET /api/messages
    public function index()
    {
        $messages = Message::included()->filter()->sort()->get();

        return response()->json($messages);
    }

    // GET /api/messages/{id}
    public function show($id)
    {
        $messages = Message::included()->findOrFail($id);

        return response()->json($messages);
    }

    // POST /api/messages
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'sender_id'  => 'required|exists:users,id',
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string|max:255',
        ]);



        // crea el registro usando solo los campos permitidos
        $messages = Message::create($request->only([
            'sender_id',
            'receiver_id',
            'content'
        ]));



        return response()->json($messages, 201); // respuesta con código de creación
    }
}
