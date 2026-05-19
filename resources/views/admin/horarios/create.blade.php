@extends('layouts.admin')

@section('contenido')

<div class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-3xl p-8 shadow-xl text-white mb-8">

        <div class="flex justify-between items-center">

            <div>

                <h1 class="text-4xl font-bold">
                    Nuevo Horario Médico
                </h1>

                <p class="text-blue-100 mt-2 text-lg">
                    Configuración semanal de disponibilidad médica
                </p>

            </div>

            <a href="/admin/horarios"
               class="bg-white text-blue-900 px-5 py-3 rounded-2xl font-bold shadow hover:bg-gray-100 transition">

                Volver

            </a>

        </div>

    </div>



    <!-- FORM -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

        <form action="/admin/horarios" method="POST">

            @csrf

            <div class="p-10">

                <!-- MEDICO -->
                <div class="mb-10">

                    <label class="block text-lg font-bold text-gray-800 mb-4">
                        Seleccionar Médico
                    </label>

                    <select name="medico_id"
                            class="w-full border border-gray-300 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-blue-500 outline-none text-lg">

                        @foreach($medicos as $medico)

                            <option value="{{ $medico->id }}">

                                Dr. {{ $medico->nombres }}
                                {{ $medico->apellidos }}

                            </option>

                        @endforeach

                    </select>

                </div>



                <!-- DIAS -->
                <div class="mb-10">

                    <label class="block text-lg font-bold text-gray-800 mb-5">
                        Días de Atención
                    </label>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-5">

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

                        <label class="border rounded-2xl p-5 flex items-center gap-4 hover:border-blue-500 hover:bg-blue-50 transition cursor-pointer">

                            <input type="checkbox"
                                   name="dias[]"
                                   value="{{ $dia }}"
                                   class="w-5 h-5 text-blue-600 rounded">

                            <span class="font-semibold text-gray-700 text-lg">

                                {{ $dia }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>



                <!-- HORAS -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">

                    <div>

                        <label class="block text-lg font-bold text-gray-800 mb-4">
                            Hora Inicio
                        </label>

                        <input type="time"
                               name="hora_inicio"
                               class="w-full border border-gray-300 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-blue-500 outline-none text-lg">

                    </div>

                    <div>

                        <label class="block text-lg font-bold text-gray-800 mb-4">
                            Hora Fin
                        </label>

                        <input type="time"
                               name="hora_fin"
                               class="w-full border border-gray-300 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-blue-500 outline-none text-lg">

                    </div>

                </div>



                <!-- INFO -->
                <div class="bg-blue-50 border border-blue-100 rounded-3xl p-6 mb-10">

                    <h3 class="text-xl font-bold text-blue-900 mb-3">
                        Información
                    </h3>

                    <p class="text-gray-700 leading-relaxed">

                        El sistema creará automáticamente horarios para todos
                        los días seleccionados. Más adelante estos horarios
                        podrán bloquearse automáticamente cuando existan citas
                        ocupadas.

                    </p>

                </div>



                <!-- BOTON -->
                <div class="flex justify-end">

                    <button type="submit"
                            class="bg-blue-900 hover:bg-blue-800 text-white px-10 py-4 rounded-2xl shadow-lg font-bold text-lg transition">

                        Guardar Horarios

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection