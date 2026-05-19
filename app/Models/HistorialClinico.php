<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialClinico extends Model
{
    protected $table = 'historial_clinico';

    protected $fillable = [
        'cita_id',
        'diagnostico',
        'tratamiento',
        'observaciones'
    ];

    // Relación con cita
    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }
}