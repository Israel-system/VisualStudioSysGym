<?php

namespace App\Http\Controllers;

use App\Models\Clase;
use App\Models\Entrenador;
use App\Models\Miembro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar el panel principal de administración
     */
    public function index()
    {
        $missingTables = [];

        $stats = [
            'miembros_activos' => 0,
            'clases_hoy' => 0,
            'nuevos_miembros' => 0,
            'entrenadores' => 0,
        ];

        if (Schema::hasTable('miembros')) {
            $stats['miembros_activos'] = Miembro::where('estado', 'activo')->count();
            $stats['nuevos_miembros'] = Miembro::whereMonth('created_at', now()->month)->count();
        } else {
            $missingTables[] = 'miembros';
        }

        if (Schema::hasTable('clases')) {
            $stats['clases_hoy'] = Clase::where('activa', true)->count();
        } else {
            $missingTables[] = 'clases';
        }

        if (Schema::hasTable('entrenadores')) {
            $stats['entrenadores'] = Entrenador::where('estado', 'disponible')->count();
        } else {
            $missingTables[] = 'entrenadores';
        }

        return view('paneladmin', [
            'stats' => $stats,
            'missingTables' => $missingTables,
        ]);
    }

    // Los métodos miembros(), clases() y entrenadores() 
    // ahora están en sus respectivos controladores:
    // - MiembroController
    // - ClaseController  
    // - EntrenadorController

    /**
     * Mostrar el panel de reportes
     */
    public function reportes()
    {
        return view('panelAdminReportes');
    }

    /**
     * Mostrar el panel de configuración
     */
    public function configuracion()
    {
        return view('panelAdminConfiguracion');
    }
}

