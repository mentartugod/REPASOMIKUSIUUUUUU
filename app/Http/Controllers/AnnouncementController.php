<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    // GET /api/announcements
    public function index()
    {
        $announcements = Announcement::included()->filter()->sort()->get();

        return response()->json($announcements);
    }

    // GET /api/announcements/{id}
    public function show($id)
    {
        $announcements = Announcement::included()->findOrFail($id);

        return response()->json($announcements);
    }

    // POST /api/announcements
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'event_id'  => 'required|exists:events,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:255',
            'priority' => 'required|string|max:255',
        ]);



        // crea el registro usando solo los campos permitidos
        $announcements = Announcement::create($request->only([
            'event_id','title','content','priority'
        ]));



        return response()->json($announcements, 201); // respuesta con código de creación
    }
}
