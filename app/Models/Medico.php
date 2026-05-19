<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    protected $table = 'medicos';

    protected $fillable = [
        'user_id',
        'nombres',
        'apellidos',
        'dni',
        'sexo',
        'telefono',
        'correo_profesional',
        'estado'
    ];

    // Relación con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con horarios
    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }

    // Relación con citas
    public function citas()
    {
        return $this->hasMany(Cita::class);
    }

    // Relación con especialidades
    public function especialidades()
    {
        return $this->belongsToMany(
            Especialidad::class,
            'medico_especialidad'
        );
    }
}