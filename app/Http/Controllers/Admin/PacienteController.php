<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Paciente;

class PacienteController extends Controller
{
    public function index()
    {
        $pacientes = Paciente::all();

        return view('admin.pacientes.index', compact('pacientes'));
    }

    public function create()
    {
        return view('admin.pacientes.create');
    }

    public function store(Request $request)
    {
        
        Paciente::create([

            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'dni' => $request->dni,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'sexo' => $request->sexo,
            'correo' => $request->correo,
            'ciudad' => $request->ciudad,
            'nombre_apoderado' => $request->nombre_apoderado,
            'telefono_apoderado' => $request->telefono_apoderado,
            'estado' => 'activo'

        ]);

        return redirect('/admin/pacientes');
    }
    public function show($id)
    {
    $paciente = Paciente::findOrFail($id);

    return view('admin.pacientes.show', compact('paciente'));
    }
}