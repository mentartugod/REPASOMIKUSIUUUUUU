<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * ============================================================
     * GET /api/users
     * Lista todos los usuarios con soporte para:
     * - includes   (?included=settings,events)
     * - filters    (?filter[firstname]=Juan)
     * - sort       (?sort=-lastname)
     * ============================================================
     */
    public function index()
    {
        // Aplicamos los tres scopes del trait ApiScopes:
        // included() → Relaciones permitidas
        // filter()   → Filtros dinámicos
        // sort()     → Ordenamiento dinámico
        $users = User::included()->filter()->sort()->get();

        // Retornamos la respuesta en formato JSON
        return response()->json($users);
    }



    /**
     * ============================================================
     * GET /api/users/{id}
     * Muestra un usuario específico con soporte para includes.
     * ============================================================
     */
    public function show($id)
    {
        // findOrFail() lanza 404 si no existe
        $user = User::included()->findOrFail($id);

        return response()->json($user);
    }



    /**
     * ============================================================
     * POST /api/users
     * Crea un nuevo usuario con validación y seguridad.
     * ============================================================
     */
    public function store(Request $request)
    {
        /**
         * VALIDACIÓN DE DATOS
         * Importante: los campos aquí deben coincidir con tu migración.
         */
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname'  => 'required|string|max:255',
            'email'     => 'required|string|max:255|unique:users,email',
            'phone'     => 'required|string|max:255',
            'password'  => 'required|string|max:255',
        ]);

        /**
         * CREACIÓN DE USUARIO
         * Usamos ONLY para evitar que entren campos peligrosos.
         *
         * Aunque estás practicando y se puede usar $request->all(),
         * esta es la forma profesional correcta:
         */
        $user = User::create($request->only([
            'firstname',
            'lastname',
            'email',
            'phone',
            'password'
        ]));

        // Retornamos JSON con código 201 (CREATED)
        return response()->json($user, 201);
    }
}
