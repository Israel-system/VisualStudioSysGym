<?php

namespace App\Http\Controllers;

use App\Models\Clase;
use App\Models\Entrenador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    /**
     * Mostrar la página de inicio
     */
    public function index()
    {
        return view('Inicio');
    }

    /**
     * Mostrar la página de registro/inicio de sesión
     */
    public function registroIniSesion()
    {
        return view('RegistroIniSesion');
    }

    /**
     * Mostrar la página de contacto
     */
    public function contacto()
    {
        return view('Contacto');
    }

    /**
     * Mostrar la página de entrenadores
     */
    public function entrenadores()
    {
        $entrenadores = Schema::hasTable('entrenadores')
            ? Entrenador::orderBy('nombre')->get()
            : collect();

        return view('Entrenadores', compact('entrenadores'));
    }

    /**
     * Mostrar la página de entrenador 1
     */
    public function entrenador1()
    {
        return view('Entrenadores1');
    }

    /**
     * Mostrar la página de entrenador 2
     */
    public function entrenador2()
    {
        return view('Entrenadores2');
    }

    /**
     * Mostrar la página de entrenador 3
     */
    public function entrenador3()
    {
        return view('Entrenadores3');
    }

    /**
     * Mostrar la página de entrenador 4
     */
    public function entrenador4()
    {
        return view('Entrenadores4');
    }

    /**
     * Mostrar la página de entrenador 5
     */
    public function entrenador5()
    {
        return view('Entrenadores5');
    }

    /**
     * Mostrar la página de espacios
     */
    public function espacios()
    {
        return view('Espacios');
    }

    /**
     * Mostrar la página de membresía
     */
    public function membresia()
    {
        return view('Membresia');
    }

    /**
     * Mostrar la página de clases
     */
    public function clases()
    {
        $clases = Schema::hasTable('clases')
            ? Clase::with('entrenador')->where('activa', true)->orderBy('dia_semana')->orderBy('hora_inicio')->get()
            : collect();

        return view('Clases', compact('clases'));
    }
}




