<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // GET /api/events
    public function index()
    {
        $events = Event::included()->filter()->sort()->get();

        return response()->json($events);
    }

    // GET /api/events/{id}
    public function show($id)
    {
        $events = Event::included()->findOrFail($id);

        return response()->json($events);
    }

    // POST /api/events
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'title'  => 'required|string|max:255', 
            'description'    => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'date' => 'required|string|max:255',

            'user_id' => 'required|exists:users,id',
        ]);



        // crea el registro usando solo los campos permitidos
        $events = Event::create($request->only([
            'title','description','location','date','user_id'
        ]));



        return response()->json($events, 201); // respuesta con código de creación
    }
}
