<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Especialidad;

class EspecialidadController extends Controller
{
    public function index()
    {
        $especialidades = Especialidad::all();

        return view('admin.especialidades.index', compact('especialidades'));
    }

    public function create()
    {
        return view('admin.especialidades.create');
    }

    public function store(Request $request)
    {
        Especialidad::create([

            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'estado' => 'activo'

        ]);

        return redirect('/admin/especialidades');
    }
}