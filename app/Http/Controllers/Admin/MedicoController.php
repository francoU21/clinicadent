<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Medico;
use App\Models\Especialidad;

class MedicoController extends Controller
{
    public function index()
    {
        $medicos = Medico::all();

        return view('admin.medicos.index', compact('medicos'));
    }

    public function create()
    {
        $especialidades = Especialidad::all();

        return view('admin.medicos.create', compact('especialidades'));
    }

    public function store(Request $request)
    {
        $medico = Medico::create([

            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'dni' => $request->dni,
            'sexo' => $request->sexo,
            'telefono' => $request->telefono,
            'correo_profesional' => $request->correo_profesional,
            'estado' => 'activo'

        ]);

        // GUARDAR ESPECIALIDADES
        $medico->especialidades()->attach($request->especialidades);

        return redirect('/admin/medicos');
    }

    public function show($id)
    {
        $medico = Medico::findOrFail($id);

        return view('admin.medicos.show', compact('medico'));
    }

    public function edit($id)
    {
        $medico = Medico::findOrFail($id);

        $especialidades = Especialidad::all();

        return view('admin.medicos.edit', compact(
            'medico',
            'especialidades'
        ));
    }


    // 👇 PEGA ESTO AQUÍ
    public function update(Request $request, $id)
    {
        $medico = Medico::findOrFail($id);

        $medico->update([

            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'dni' => $request->dni,
            'telefono' => $request->telefono,
            'correo_profesional' => $request->correo_profesional,
            'sexo' => $request->sexo

        ]);

        // ACTUALIZAR ESPECIALIDADES
        $medico->especialidades()->sync($request->especialidades);

        return redirect('/admin/medicos')
        ->with('success', 'Médico actualizado correctamente');
    }

}