<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    protected $table = 'especialidades';

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado'
    ];

    // Relación con médicos
    public function medicos()
    {
        return $this->belongsToMany(
            Medico::class,
            'medico_especialidad'
        );
    }

    // Relación con citas
    public function citas()
    {
        return $this->hasMany(Cita::class);
    }
}