<?php

namespace App\Http\Controllers;

use App\Models\Clase;
use App\Models\Entrenador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ClaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!Schema::hasTable('clases')) {
            return view('panelAdminClases', [
                'clases' => collect(),
                'entrenadores' => collect(),
                'tablaFaltante' => true,
            ]);
        }

        $query = Clase::with('entrenador');

        // Búsqueda
        if ($request->has('search') && $request->search) {
            $query->where('nombre', 'like', '%' . $request->search . '%');
        }

        // Filtro por tipo
        if ($request->has('tipo') && $request->tipo) {
            $query->where('tipo', $request->tipo);
        }

        $clases = $query->orderBy('dia_semana')->orderBy('hora_inicio')->paginate(15);

        if (Schema::hasTable('entrenadores')) {
            $entrenadores = Entrenador::orderBy('nombre')->get();
        } else {
            $entrenadores = collect();
        }

        return view('panelAdminClases', compact('clases', 'entrenadores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'entrenador_id' => 'nullable|exists:entrenadores,id',
            'dia_semana' => 'required|string',
            'hora_inicio' => 'required',
            'hora_fin' => 'required|after:hora_inicio',
            'capacidad_maxima' => 'required|integer|min:1',
            'tipo' => 'nullable|string|max:255',
            'activa' => 'boolean',
        ]);

        $validated['capacidad_actual'] = 0;
        $validated['activa'] = $request->has('activa');

        Clase::create($validated);

        return redirect()->route('admin.clases')
            ->with('success', 'Clase creada correctamente.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $clase = Clase::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'entrenador_id' => 'nullable|exists:entrenadores,id',
            'dia_semana' => 'required|string',
            'hora_inicio' => 'required',
            'hora_fin' => 'required|after:hora_inicio',
            'capacidad_maxima' => 'required|integer|min:1',
            'tipo' => 'nullable|string|max:255',
            'activa' => 'boolean',
        ]);

        $validated['activa'] = $request->has('activa');

        $clase->update($validated);

        return redirect()->route('admin.clases')
            ->with('success', 'Clase actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $clase = Clase::findOrFail($id);
        $clase->delete();

        return redirect()->route('admin.clases')
            ->with('success', 'Clase eliminada correctamente.');
    }
}




