<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Miembro extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'fecha_ingreso',
        'fecha_expiracion',
        'estado',
        'id_membresia',
        'foto',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'fecha_expiracion' => 'date',
    ];

    /**
     * Obtener el estado del miembro
     */
    public function getEstadoAttribute($value)
    {
        if ($this->fecha_expiracion && $this->fecha_expiracion->isPast()) {
            return 'expirado';
        }
        return $value ?? 'activo';
    }

    /**
     * Verificar si el miembro está activo
     */
    public function estaActivo()
    {
        return $this->estado === 'activo' && 
               (!$this->fecha_expiracion || $this->fecha_expiracion->isFuture());
    }

    /**
     * Relación con las inscripciones
     */
    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }
}

