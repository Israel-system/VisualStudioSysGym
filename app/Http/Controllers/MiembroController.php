<?php

namespace App\Http\Controllers;

use App\Models\Miembro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MiembroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!Schema::hasTable('miembros')) {
            return view('panelAdminMiembros', [
                'miembros' => collect(),
                'tablaFaltante' => true,
            ]);
        }

        $query = Miembro::query();

        // Búsqueda
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('id_membresia', 'like', '%' . $request->search . '%');
            });
        }

        // Filtro por estado
        if ($request->has('estado') && $request->estado) {
            $query->where('estado', $request->estado);
        }

        $miembros = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('panelAdminMiembros', compact('miembros'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function show($id)
    {
        $miembro = Miembro::findOrFail($id);
        return response()->json($miembro);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:miembros,email',
            'telefono' => 'nullable|string|max:20',
            'fecha_ingreso' => 'required|date',
            'fecha_expiracion' => 'nullable|date|after:fecha_ingreso',
            'estado' => 'required|in:activo,inactivo,expirado',
        ]);

        // Generar ID de membresía único
        $validated['id_membresia'] = 'GG-' . strtoupper(Str::random(5));

        Miembro::create($validated);

        return redirect()->route('admin.miembros')
            ->with('success', 'Miembro agregado correctamente.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $miembro = Miembro::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:miembros,email,' . $id,
            'telefono' => 'nullable|string|max:20',
            'fecha_ingreso' => 'required|date',
            'fecha_expiracion' => 'nullable|date|after:fecha_ingreso',
            'estado' => 'required|in:activo,inactivo,expirado',
        ]);

        $miembro->update($validated);

        return redirect()->route('admin.miembros')
            ->with('success', 'Miembro actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $miembro = Miembro::findOrFail($id);
        $miembro->delete();

        return redirect()->route('admin.miembros')
            ->with('success', 'Miembro eliminado correctamente.');
    }
}

