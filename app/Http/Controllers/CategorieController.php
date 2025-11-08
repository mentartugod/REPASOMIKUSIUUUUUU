<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    // GET /api/categories
    public function index()
    {
        $categories = Categorie::included()->filter()->sort()->get();

        return response()->json($categories);
    }

    // GET /api/categories/{id}
    public function show($id)
    {
        $categories = Categorie::included()->findOrFail($id);

        return response()->json($categories);
    }

    // POST /api/categories
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'name' => 'required|string|max:255',
        ]);



        // crea el registro usando solo los campos permitidos
        $categories = Categorie::create($request->only([
            'name',
        ]));



        return response()->json($categories, 201); // respuesta con código de creación
    }
}
