<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    // GET /api/participants
    public function index()
    {
        $participants = Participant::included()->filter()->sort()->get();

        return response()->json($participants);
    }

    // GET /api/participants/{id}
    public function show($id)
    {
        $participants = Participant::included()->findOrFail($id);

        return response()->json($participants);
    }

    // POST /api/participants
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'name'  => 'required|string|max:255', 
            'email'    => 'required|string|max:255',
            'phone' => 'required|string|max:255',
        ]);

        

        // crea el registro usando solo los campos permitidos
        $participants = Participant::create($request->only([
            'name',
            'email',
            'phone'
        ]));

        return response()->json($participants, 201); // respuesta con código de creación
    }
}
