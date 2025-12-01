<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entrenador extends Model
{
    use HasFactory;
    protected $table = 'entrenadores';


    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'especialidades',
        'fecha_ingreso',
        'estado',
        'foto',
        'biografia',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'especialidades' => 'array',
    ];

    /**
     * Relación con las clases
     */
    public function clases()
    {
        return $this->hasMany(Clase::class);
    }

    /**
     * Verificar si está disponible
     */
    public function estaDisponible()
    {
        return $this->estado === 'disponible';
    }
}




