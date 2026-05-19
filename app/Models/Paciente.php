<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $table = 'pacientes';

    protected $fillable = [
    'user_id',
    'nombres',
    'apellidos',
    'dni',
    'telefono',
    'direccion',
    'fecha_nacimiento',
    'sexo',
    'correo',
    'ciudad',
    'nombre_apoderado',
    'telefono_apoderado',
    'estado'
];

    // Relación con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con citas
    public function citas()
    {
        return $this->hasMany(Cita::class);
    }
    
}