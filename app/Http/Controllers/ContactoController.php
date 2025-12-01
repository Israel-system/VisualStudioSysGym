<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactoController extends Controller
{
    /**
     * Mostrar la página de contacto
     */
    public function index()
    {
        return view('Contacto');
    }

    /**
     * Procesar el formulario de contacto
     */
    public function store(ContactoRequest $request)
    {
        // Los datos ya están validados por ContactoRequest
        $datos = $request->validated();

        // Guardar en la base de datos
        \App\Models\Contacto::create($datos);

        // Aquí puedes agregar la lógica para enviar el email
        // Por ejemplo:
        // Mail::to('contacto@gimnasio.com')->send(new ContactoMail($datos));

        return redirect()->route('contacto')
            ->with('success', '¡Mensaje enviado correctamente! Nos pondremos en contacto contigo pronto.');
    }
}

