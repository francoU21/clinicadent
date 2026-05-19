<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Horario;
use App\Models\Medico;

class HorarioController extends Controller
{
    // LISTA HORARIOS
    // LISTA HORARIOS
public function index()
{
    $horarios = Horario::with('medico')
        ->orderBy('medico_id')
        ->get()
        ->groupBy('medico_id');

    return view('admin.horarios.index', compact('horarios'));
}



    // FORM CREAR
    public function create()
    {
        $medicos = Medico::all();

        return view('admin.horarios.create', compact('medicos'));
    }



    // GUARDAR HORARIO
    public function store(Request $request)
{
    foreach($request->dias as $dia){

        Horario::create([

            'medico_id' => $request->medico_id,
            'dia' => $dia,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin,
            'estado' => 'disponible'

        ]);

    }

    return redirect('/admin/horarios')
        ->with('success', 'Horarios creados correctamente');
}
// FORM EDITAR
public function edit($id)
{
    $horario = Horario::findOrFail($id);

    $medicos = Medico::all();

    return view('admin.horarios.edit', compact(
        'horario',
        'medicos'
    ));
}



// ACTUALIZAR HORARIO
public function update(Request $request, $id)
{
    $horario = Horario::findOrFail($id);

    $horario->update([

        'medico_id' => $request->medico_id,
        'dia' => $request->dia,
        'hora_inicio' => $request->hora_inicio,
        'hora_fin' => $request->hora_fin

    ]);

    return redirect('/admin/horarios')
        ->with('success', 'Horario actualizado correctamente');
}
}