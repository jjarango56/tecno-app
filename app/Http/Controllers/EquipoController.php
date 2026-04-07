<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    /**
     * GET: Listar todos los equipos
     */
    public function index()
    {
        return response()->json(Equipo::all(), 200);
    }

    /**
     * POST: Crear un nuevo equipo
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'modelo'           => 'required|string|max:255',
            'marca'            => 'required|string|max:255',
            'especificaciones' => 'required|string',
            'precio_mayorista' => 'required|numeric',
            'disponibilidad'   => 'required|boolean',
        ]);

        $equipo = Equipo::create($data);

        return response()->json([
            'mensaje' => 'Equipo registrado con éxito',
            'data'    => $equipo
        ], 210); // 210 o 201 es éxito de creación
    }

    /**
     * GET {id}: Ver un equipo específico
     */
    public function show(Equipo $equipo)
    {
        return response()->json($equipo, 200);
    }

    /**
     * PUT {id}: Actualizar un equipo
     */
    public function update(Request $request, Equipo $equipo)
    {
        $data = $request->validate([
            'modelo'           => 'sometimes|string|max:255',
            'marca'            => 'sometimes|string|max:255',
            'especificaciones' => 'sometimes|string',
            'precio_mayorista' => 'sometimes|numeric',
            'disponibilidad'   => 'sometimes|boolean',
        ]);

        $equipo->update($data);

        return response()->json([
            'mensaje' => 'Equipo actualizado correctamente',
            'data'    => $equipo
        ], 200);
    }

    /**
     * DELETE {id}: Eliminar un equipo
     */
    public function destroy(Equipo $equipo)
    {
        $equipo->delete();

        return response()->json([
            'mensaje' => 'Equipo eliminado de la base de datos'
        ], 200);
    }
}