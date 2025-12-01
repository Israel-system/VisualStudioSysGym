<?php

namespace App\Http\Controllers;

use App\Models\Entrenador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class EntrenadorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!Schema::hasTable('entrenadores')) {
            return view('panelAdminEntrenadores', [
                'entrenadores' => collect(),
                'tablaFaltante' => true,
            ]);
        }

        $query = Entrenador::query();

        // Búsqueda
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // Filtro por estado
        if ($request->has('estado') && $request->estado) {
            $query->where('estado', $request->estado);
        }

        $entrenadores = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('panelAdminEntrenadores', compact('entrenadores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->filled('especialidades') && !is_array($request->especialidades)) {
            $especialidades = array_filter(array_map('trim', explode(',', $request->input('especialidades'))));
            $request->merge(['especialidades' => $especialidades]);
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:entrenadores,email',
            'telefono' => 'nullable|string|max:20',
            'especialidades' => 'nullable|array',
            'fecha_ingreso' => 'required|date',
            'estado' => 'required|in:disponible,en_clase,fuera_de_turno',
            'biografia' => 'nullable|string',
        ]);

        Entrenador::create($validated);

        return redirect()->route('admin.entrenadores')
            ->with('success', 'Entrenador agregado correctamente.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $entrenador = Entrenador::findOrFail($id);

        if ($request->filled('especialidades') && !is_array($request->especialidades)) {
            $especialidades = array_filter(array_map('trim', explode(',', $request->input('especialidades'))));
            $request->merge(['especialidades' => $especialidades]);
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:entrenadores,email,' . $id,
            'telefono' => 'nullable|string|max:20',
            'especialidades' => 'nullable|array',
            'fecha_ingreso' => 'required|date',
            'estado' => 'required|in:disponible,en_clase,fuera_de_turno',
            'biografia' => 'nullable|string',
        ]);

        $entrenador->update($validated);

        return redirect()->route('admin.entrenadores')
            ->with('success', 'Entrenador actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $entrenador = Entrenador::findOrFail($id);
        $entrenador->delete();

        return redirect()->route('admin.entrenadores')
            ->with('success', 'Entrenador eliminado correctamente.');
    }
}




