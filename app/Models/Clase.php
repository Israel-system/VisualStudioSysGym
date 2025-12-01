<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clase extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'entrenador_id',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'capacidad_maxima',
        'capacidad_actual',
        'tipo',
        'activa',
    ];

    protected $casts = [
        'hora_inicio' => 'datetime',
        'hora_fin' => 'datetime',
        'activa' => 'boolean',
        'capacidad_maxima' => 'integer',
        'capacidad_actual' => 'integer',
    ];

    /**
     * Relación con el entrenador
     */
    public function entrenador()
    {
        return $this->belongsTo(Entrenador::class);
    }

    /**
     * Verificar si hay cupos disponibles
     */
    public function tieneCuposDisponibles()
    {
        return $this->capacidad_actual < $this->capacidad_maxima;
    }

    /**
     * Obtener cupos disponibles
     */
    public function cuposDisponibles()
    {
        return $this->capacidad_maxima - $this->capacidad_actual;
    }

    /**
     * Relación con las inscripciones
     */
    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }
}

