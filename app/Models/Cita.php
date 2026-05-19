<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $table = 'citas';

    protected $fillable = [

        'paciente_id',
        'medico_id',
        'especialidad_id',
        'fecha',
        'hora',
        'motivo_consulta',
        'descripcion',
        'estado'

    ];



    // =========================
    // RELACIÓN PACIENTE
    // =========================
    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }



    // =========================
    // RELACIÓN MÉDICO
    // =========================
    public function medico()
    {
        return $this->belongsTo(Medico::class);
    }



    // =========================
    // RELACIÓN ESPECIALIDAD
    // =========================
    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class);
    }



    // =========================
    // RELACIÓN HISTORIAL CLÍNICO
    // =========================
    public function historialClinico()
    {
        return $this->hasOne(HistorialClinico::class);
    }



    // =========================
    // RELACIÓN PAGO
    // =========================
    public function pago()
    {
        return $this->hasOne(Pago::class);
    }



    // =========================
    // RELACIÓN SATISFACCIÓN
    // =========================
    public function satisfaccion()
    {
        return $this->hasOne(Satisfaccion::class);
    }
}