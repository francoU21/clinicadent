<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Medico;
use App\Models\Especialidad;
use App\Models\Horario;

class CitaController extends Controller
{
    // =========================
    // LISTAR CITAS
    // =========================
    public function index()
    {
        $citas = Cita::with([
            'paciente',
            'medico',
            'especialidad'
        ])->get();

        return view('admin.citas.index', compact('citas'));
    }



    // =========================
    // FORM CREAR
    // =========================
    public function create()
    {
        $pacientes = Paciente::all();

        $medicos = Medico::all();

        $especialidades = Especialidad::all();

        return view('admin.citas.create', compact(
            'pacientes',
            'medicos',
            'especialidades'
        ));
    }



    // =========================
    // GUARDAR CITA
    // =========================
    public function store(Request $request)
    {

        // =========================
        // VALIDAR HORARIO DEL MEDICO
        // =========================

        // OBTENER DIA DE LA SEMANA
        $diaSemana = strtolower(date('l', strtotime($request->fecha)));

        // TRADUCIR AL ESPAÑOL
        $dias = [

            'monday' => 'lunes',
            'tuesday' => 'martes',
            'wednesday' => 'miercoles',
            'thursday' => 'jueves',
            'friday' => 'viernes',
            'saturday' => 'sabado',
            'sunday' => 'domingo'

        ];

        $diaSemana = $dias[$diaSemana];


        // BUSCAR HORARIO
        $horario = Horario::where('medico_id', $request->medico_id)
            ->where('dia', ucfirst($diaSemana))
            ->first();


        // SI NO EXISTE HORARIO
        if(!$horario){

            return redirect()->back()
                ->with('error', 'El médico no atiende ese día');

        }


        // VALIDAR HORA
        if(
            $request->hora < $horario->hora_inicio
            ||
            $request->hora > $horario->hora_fin
        ){

            return redirect()->back()
                ->with('error', 'La hora está fuera del horario del médico');

        }



        // =========================
        // VALIDAR SI YA EXISTE CITA
        // =========================

        $existeCita = Cita::where('medico_id', $request->medico_id)
            ->where('fecha', $request->fecha)
            ->where('hora', $request->hora)
            ->exists();

        // SI YA EXISTE
        if($existeCita){

            return redirect()->back()
                ->with('error', 'El médico ya tiene una cita en ese horario');

        }



        // =========================
        // GUARDAR CITA
        // =========================

        Cita::create([

            'paciente_id' => $request->paciente_id,
            'medico_id' => $request->medico_id,
            'especialidad_id' => $request->especialidad_id,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'motivo_consulta' => $request->motivo_consulta,
            'descripcion' => $request->descripcion,
            'estado' => 'pendiente'

        ]);



        return redirect('/admin/citas')
            ->with('success', 'Cita registrada correctamente');
    }



    // =========================
    // VER CITA
    // =========================
    public function show($id)
    {
        $cita = Cita::with([
            'paciente',
            'medico',
            'especialidad'
        ])->findOrFail($id);

        return view('admin.citas.show', compact('cita'));
    }



    // =========================
    // CONFIRMAR CITA
    // =========================
    public function confirmar($id)
    {
        $cita = Cita::findOrFail($id);

        $cita->estado = 'confirmada';

        $cita->save();

        return redirect()->back()
            ->with('success', 'Cita confirmada correctamente');
    }



    // =========================
    // CANCELAR CITA
    // =========================
    public function cancelar($id)
    {
        $cita = Cita::findOrFail($id);

        $cita->estado = 'cancelada';

        $cita->save();

        return redirect()->back()
            ->with('success', 'Cita cancelada correctamente');
    }



    // =========================
    // CITA ATENDIDA
    // =========================
    public function atendida($id)
    {
        $cita = Cita::findOrFail($id);

        $cita->estado = 'atendida';

        $cita->save();

        return redirect()->back()
            ->with('success', 'Cita marcada como atendida');
    }
}