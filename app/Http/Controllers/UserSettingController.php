<?php

namespace App\Http\Controllers;

use App\Models\UserSetting;
use Illuminate\Http\Request;

class UserSettingController extends Controller
{
    // GET /api/user-settings
    public function index()
    {
        $settings = UserSetting::included()   // incluye relaciones
                               ->filter()     // aplica filtros
                               ->sort()       // aplica ordenamiento
                               ->get();

        return response()->json($settings);
    }

    // GET /api/user-settings/{id}
    public function show($id)
    {
        $setting = UserSetting::included()    // permite ?included=user
                               ->findOrFail($id);

        return response()->json($setting);
    }

    // POST /api/user-settings
    public function store(Request $request)
    {
        // validación de campos
        $request->validate([
            'user_id'  => 'required|exists:users,id|unique:user_settings,user_id', // 1:1
            'theme'    => 'required|string|max:255',
            'languaje' => 'required|string|max:255',
        ]);

        // crea el registro usando solo los campos permitidos
        $setting = UserSetting::create($request->only([
            'user_id',
            'theme',
            'languaje'
        ]));

        return response()->json($setting, 201); // respuesta con código de creación
    }
}
