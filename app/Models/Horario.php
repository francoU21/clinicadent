<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $table = 'horarios';

    protected $fillable = [

        'medico_id',
        'dia',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'estado'

    ];



    // RELACIÓN CON MÉDICO
    public function medico()
    {
        return $this->belongsTo(Medico::class);
    }
}