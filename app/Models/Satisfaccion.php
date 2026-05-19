<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Satisfaccion extends Model
{
    protected $table = 'satisfacciones';

    protected $fillable = [
        'cita_id',
        'calificacion',
        'tiempo_espera',
        'recomendaria_clinica',
        'comentario'
    ];

    // Relación con cita
    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }
}