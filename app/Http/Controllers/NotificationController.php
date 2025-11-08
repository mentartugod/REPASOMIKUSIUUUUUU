<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // GET /api/notifications
    public function index()
    {
        $notifications = Notification::included()->filter()->sort()->get();

        return response()->json($notifications);
    }

    // GET /api/notifications/{id}
    public function show($id)
    {
        $notifications = Notification::included()->findOrFail($id);

        return response()->json($notifications);
    }

    // POST /api/notifications
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'event_id' => 'required|exists:events,id',

            'message' => 'required|string|max:255',
        ]);



        // crea el registro usando solo los campos permitidos
        $notifications = Notification::create($request->only([
            'user_id',
            'event_id',
            'message'
        ]));



        return response()->json($notifications, 201); // respuesta con código de creación
    }
}
