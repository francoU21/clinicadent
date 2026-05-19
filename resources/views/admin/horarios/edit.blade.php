@extends('layouts.admin')

@section('contenido')

<div class="max-w-5xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-4xl font-bold text-gray-800">
                Editar Horario Médico
            </h1>

            <p class="text-gray-500 mt-2">
                Modificar disponibilidad semanal del especialista
            </p>

        </div>

        <a href="/admin/horarios"
           class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-3 rounded-2xl shadow-lg transition font-semibold">

            Volver

        </a>

    </div>



    <!-- CARD -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">

        <!-- HEADER NARANJA -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-400 p-8 text-white">

            <div class="flex items-center gap-5">

                <div class="w-24 h-24 rounded-full bg-white/20 border-4 border-white flex items-center justify-center text-4xl font-bold shadow-xl">

                    {{ substr($horario->medico->nombres,0,1) }}

                </div>

                <div>

                    <h2 class="text-3xl font-bold">

                        Dr. {{ $horario->medico->nombres }}
                        {{ $horario->medico->apellidos }}

                    </h2>

                    <p class="text-orange-100 mt-2 text-lg">

                        Configuración de horario laboral

                    </p>

                </div>

            </div>

        </div>



        <!-- FORM -->
        <div class="p-10">

            <form action="/admin/horarios/{{ $horario->id }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    <!-- MÉDICO -->
                    <div>

                        <label class="block font-bold text-gray-700 mb-3">
                            Médico
                        </label>

                        <select name="medico_id"
                                class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-orange-400 focus:ring-0">

                            @foreach($medicos as $medico)

                                <option value="{{ $medico->id }}"
                                    {{ $horario->medico_id == $medico->id ? 'selected' : '' }}>

                                    Dr. {{ $medico->nombres }}
                                    {{ $medico->apellidos }}

                                </option>

                            @endforeach

                        </select>

                    </div>



                    <!-- DIA -->
                    <div>

                        <label class="block font-bold text-gray-700 mb-3">
                            Día
                        </label>

                        <select name="dia"
                                class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-orange-400 focus:ring-0">

                            @php
                                $dias = [
                                    'Lunes',
                                    'Martes',
                                    'Miercoles',
                                    'Jueves',
                                    'Viernes',
                                    'Sabado'
                                ];
                            @endphp

                            @foreach($dias as $dia)

                                <option value="{{ $dia }}"
                                    {{ $horario->dia == $dia ? 'selected' : '' }}>

                                    {{ $dia }}

                                </option>

                            @endforeach

                        </select>

                    </div>



                    <!-- HORA INICIO -->
                    <div>

                        <label class="block font-bold text-gray-700 mb-3">
                            Hora Inicio
                        </label>

                        <input type="time"
                               name="hora_inicio"
                               value="{{ $horario->hora_inicio }}"
                               class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-orange-400 focus:ring-0">

                    </div>



                    <!-- HORA FIN -->
                    <div>

                        <label class="block font-bold text-gray-700 mb-3">
                            Hora Fin
                        </label>

                        <input type="time"
                               name="hora_fin"
                               value="{{ $horario->hora_fin }}"
                               class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-orange-400 focus:ring-0">

                    </div>

                </div>

                



                <!-- BOTÓN -->
                <div class="mt-10 flex justify-end">

                    <button type="submit"
                            class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-2xl shadow-xl transition font-bold text-lg">

                        Actualizar Horario

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection