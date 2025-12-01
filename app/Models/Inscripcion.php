<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    use HasFactory;

    protected $fillable = [
        'miembro_id',
        'clase_id',
        'fecha_inscripcion',
        'estado',
    ];

    protected $casts = [
        'fecha_inscripcion' => 'date',
    ];

    /**
     * Relación con el miembro
     */
    public function miembro()
    {
        return $this->belongsTo(Miembro::class);
    }

    /**
     * Relación con la clase
     */
    public function clase()
    {
        return $this->belongsTo(Clase::class);
    }
}




