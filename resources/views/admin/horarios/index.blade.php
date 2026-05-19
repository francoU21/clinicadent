@extends('layouts.admin')

@section('contenido')

<div class="max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-4xl font-bold text-gray-800">
                Horarios Médicos
            </h1>

            <p class="text-gray-500 mt-2">
                Gestión compacta de disponibilidad médica
            </p>

        </div>

        <a href="/admin/horarios/create"
           class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-3 rounded-2xl shadow-lg transition font-semibold">

            + Nuevo Horario

        </a>

    </div>



    <!-- TABLA -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 border-b">

                    <tr>

                        <th class="px-6 py-5 text-left text-sm font-bold text-gray-700">
                            Médico
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-bold text-gray-700">
                            Horarios
                        </th>

                        <th class="px-6 py-5 text-center text-sm font-bold text-gray-700">
                            Estado
                        </th>

                        <th class="px-6 py-5 text-center text-sm font-bold text-gray-700">
                            Acciones
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($horarios as $grupo)

                        @php
                            $medico = $grupo->first()->medico;
                        @endphp

                        <tr class="border-b hover:bg-gray-50 transition">

                            <!-- MÉDICO -->
                            <td class="px-6 py-5">

                                <div class="flex items-center gap-4">

                                    <div class="w-14 h-14 rounded-full bg-blue-900 text-white flex items-center justify-center font-bold text-xl">

                                        {{ substr($medico->nombres,0,1) }}

                                    </div>

                                    <div>

                                        <h2 class="font-bold text-gray-800 text-lg">

                                            Dr. {{ $medico->nombres }}

                                        </h2>

                                        <p class="text-gray-500 text-sm">

                                            {{ $medico->apellidos }}

                                        </p>

                                    </div>

                                </div>

                            </td>



                            <!-- HORARIOS -->
                            <td class="px-6 py-5">

                                <div class="flex flex-wrap gap-2 max-w-xl">

                                    @foreach($grupo as $horario)

                                        <div class="bg-blue-50 border border-blue-100 rounded-xl px-3 py-2 text-sm">

                                            <span class="font-bold text-blue-800">

                                                {{ strtoupper(substr($horario->dia,0,3)) }}

                                            </span>

                                            <span class="text-gray-700">

                                                {{ substr($horario->hora_inicio,0,5) }}
                                                -
                                                {{ substr($horario->hora_fin,0,5) }}

                                            </span>

                                        </div>

                                    @endforeach

                                </div>

                            </td>



                            <!-- ESTADO -->
                            <td class="px-6 py-5 text-center">

                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-xs font-bold">

                                    ACTIVO

                                </span>

                            </td>



                            <!-- BOTONES -->
                            <td class="px-6 py-5">

                                <div class="flex justify-center gap-2">

                                    <a href="/admin/horarios/{{ $grupo->first()->id }}/edit"
   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-xl text-sm font-semibold transition">

    Editar

</a>

                                    <a href="/admin/medicos/{{ $medico->id }}"
                                       class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2 rounded-xl text-sm font-semibold transition">

                                        Ver

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection