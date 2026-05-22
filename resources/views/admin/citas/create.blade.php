@extends('layouts.admin')



@section('contenido')

@if(session('error'))

    <div class="bg-red-100 border border-red-300 text-red-700 px-6 py-4 rounded-2xl mb-6 shadow">

        {{ session('error') }}

    </div>

@endif



@if(session('success'))

    <div class="bg-green-100 border border-green-300 text-green-700 px-6 py-4 rounded-2xl mb-6 shadow">

        {{ session('success') }}

    </div>

@endif


<div class="max-w-5xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-4xl font-bold text-gray-800">
                Nueva Cita Médica
            </h1>

            <p class="text-gray-500 mt-2">
                Registrar nueva atención para paciente
            </p>

        </div>

        <a href="/admin/citas"
           class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-3 rounded-2xl shadow-lg transition font-semibold">

            Volver

        </a>

    </div>



    <!-- CARD -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">

        <!-- HEADER AZUL -->
        <div class="bg-gradient-to-r from-blue-900 to-blue-700 p-8 text-white">

            <h2 class="text-3xl font-bold">
                Registro de Cita
            </h2>

            <p class="text-blue-100 mt-2 text-lg">
                Gestión profesional de agenda médica
            </p>

        </div>



        <!-- FORM -->
        <div class="p-10">

            <form action="/admin/citas"
                  method="POST">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    <!-- PACIENTE -->
                    <div>

                        <label class="block font-bold text-gray-700 mb-3">
                            Paciente
                        </label>

                        <select name="paciente_id"
                                class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-blue-500 focus:ring-0">

                            @foreach($pacientes as $paciente)

                                <option value="{{ $paciente->id }}">

                                    {{ $paciente->nombres }}
                                    {{ $paciente->apellidos }}

                                </option>

                            @endforeach

                        </select>

                    </div>



                    <!-- MEDICO -->
                    <div>

                        <label class="block font-bold text-gray-700 mb-3">
                            Médico
                        </label>

                        <select name="medico_id"
                                class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-blue-500 focus:ring-0">

                            @foreach($medicos as $medico)

                                <option value="{{ $medico->id }}">

                                    Dr. {{ $medico->nombres }}
                                    {{ $medico->apellidos }}

                                </option>

                            @endforeach

                        </select>

                    </div>



                    <!-- ESPECIALIDAD -->
                    <div>

                        <label class="block font-bold text-gray-700 mb-3">
                            Especialidad
                        </label>

                        <select name="especialidad_id"
                                class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-blue-500 focus:ring-0">

                            @foreach($especialidades as $especialidad)

                                <option value="{{ $especialidad->id }}">

                                    {{ $especialidad->nombre }}

                                </option>

                            @endforeach

                        </select>

                    </div>



                    <!-- FECHA -->
                    <div>

                        <label class="block font-bold text-gray-700 mb-3">
                            Fecha
                        </label>

                        <input type="date"
                               name="fecha"
                               class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-blue-500 focus:ring-0">

                    </div>



                    <!-- HORA -->
                    <div>

                        <label class="block font-bold text-gray-700 mb-3">
                            Hora
                        </label>

                        <input type="time"
                               name="hora"
                               class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-blue-500 focus:ring-0">

                    </div>



                    <!-- MOTIVO -->
                    <div>

                        <label class="block font-bold text-gray-700 mb-3">
                            Motivo Consulta
                        </label>

                        <input type="text"
                               name="motivo_consulta"
                               placeholder="Ej: Dolor dental"
                               class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-blue-500 focus:ring-0">

                    </div>

                </div>



                <!-- DESCRIPCIÓN -->
                <div class="mt-8">

                    <label class="block font-bold text-gray-700 mb-3">
                        Descripción
                    </label>

                    <textarea name="descripcion"
                              rows="5"
                              placeholder="Detalle de síntomas o consulta..."
                              class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-blue-500 focus:ring-0"></textarea>

                </div>



                <!-- BOTÓN -->
                <div class="mt-10 flex justify-end">

                    <button type="submit"
                            class="bg-blue-900 hover:bg-blue-800 text-white px-8 py-4 rounded-2xl shadow-xl transition font-bold text-lg">

                        Registrar Cita

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection