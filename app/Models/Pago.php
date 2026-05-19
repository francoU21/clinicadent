<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table = 'pagos';

    protected $fillable = [
        'cita_id',
        'monto',
        'metodo_pago',
        'estado_pago',
        'fecha_pago'
    ];

    // Relación con cita
    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }
}