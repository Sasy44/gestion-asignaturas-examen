<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asignatura;

class AsignaturaController extends Controller
{
    // Inserta uno o más registros usando Eloquent
    public function crear(Request $request)
    {
        // Validación básica
        $request->validate([
            // Para creación vía formulario simple
            'nombre' => 'nullable|string',
            'nivel'  => 'nullable|string',

            // Para creación múltiple: un array de objetos
            'asignaturas' => 'nullable|array',
            'asignaturas.*.nombre' => 'required_with:asignaturas|string',
            'asignaturas.*.nivel' => 'required_with:asignaturas|string',
        ]);

        // Si llega un array 'asignaturas' -> insertar varios
        if ($request->has('asignaturas') && is_array($request->input('asignaturas'))) {
            $created = [];
            foreach ($request->input('asignaturas') as $data) {
                $created[] = Asignatura::create([
                    'nombre' => $data['nombre'],
                    'nivel'  => $data['nivel'],
                ]);
            }
            return response()->json(['mensaje' => 'Asignaturas creadas', 'datos' => $created], 201);
        }

        // Si no, insertar 1 registro (desde formulario)
        if ($request->filled('nombre') && $request->filled('nivel')) {
            $asignatura = Asignatura::create([
                'nombre' => $request->input('nombre'),
                'nivel'  => $request->input('nivel'),
            ]);
            // Si la petición es AJAX/JSON retornamos JSON
            if ($request->wantsJson()) {
                return response()->json($asignatura, 201);
            }
            // Si viene de un form normal, redirigimos a la lista
            return redirect()->route('asignaturas.listar')->with('success', 'Asignatura creada');
        }

        return back()->withErrors('Datos insuficientes para crear asignatura');
    }

    // Retorna todos los registros en JSON o muestra la vista
    public function listar(Request $request)
    {
        $asignaturas = Asignatura::all();

        // Si la ruta/cliente solicita JSON
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json($asignaturas);
        }

        // Mostrar vista blade con el listado
        return view('asignaturas.index', compact('asignaturas'));
    }
}
