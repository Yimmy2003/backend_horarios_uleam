<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Periodo;
use Illuminate\Http\Request;

class ProfesorController extends Controller
{
    public function misHorarios(Request $request)
    {
        $usuario = $request->user();
        $profesor = $usuario->profesor;

        if (!$profesor) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no es profesor',
            ], 403);
        }

        $periodoActivo = Periodo::where('activo', true)->first();

        if (!$periodoActivo) {
            return response()->json([
                'success' => false,
                'message' => 'No hay periodo activo',
            ], 404);
        }

        $horarios = $profesor->horarios()
            ->where('periodo_id', $periodoActivo->id)
            ->with(['materia.carrera', 'periodo'])
            ->withCount('inscripciones')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'periodo' => $periodoActivo,
                'horarios' => $horarios,
            ]
        ]);
    }

    public function misAlumnos(Request $request)
    {
        $usuario = $request->user();
        $profesor = $usuario->profesor;

        if (!$profesor) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no es profesor',
            ], 403);
        }

        $periodoActivo = Periodo::where('activo', true)->first();

        if (!$periodoActivo) {
            return response()->json([
                'success' => false,
                'message' => 'No hay periodo activo',
            ], 404);
        }

        $horarios = $profesor->horarios()
            ->where('periodo_id', $periodoActivo->id)
            ->with(['materia', 'alumnos.usuario', 'alumnos.carrera'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $horarios,
        ]);
    }
}
