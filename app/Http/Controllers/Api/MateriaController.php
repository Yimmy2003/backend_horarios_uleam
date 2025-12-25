<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    public function index(Request $request)
    {
        $query = Materia::with('carrera');

        if ($request->has('carrera_id')) {
            $query->where('carrera_id', $request->carrera_id);
        }

        $materias = $query->get();

        return response()->json([
            'success' => true,
            'data' => $materias,
        ]);
    }

    public function show($id)
    {
        $materia = Materia::with('carrera')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $materia,
        ]);
    }
}
