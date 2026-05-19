@extends('layouts.admin')

@section('contenido')

<div class="max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-4xl font-bold text-gray-800">
                Gestión de Citas
            </h1>

            <p class="text-gray-500 mt-2">
                Administración de citas médicas y odontológicas
            </p>

        </div>

        <a href="/admin/citas/create"
           class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-3 rounded-2xl shadow-lg transition font-semibold">

            + Nueva Cita

        </a>

    </div>



    <!-- TABLA -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 border-b">

                    <tr>

                        <th class="px-6 py-5 text-left text-sm font-bold text-gray-700">
                            Paciente
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-bold text-gray-700">
                            Médico
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-bold text-gray-700">
                            Especialidad
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-bold text-gray-700">
                            Fecha
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-bold text-gray-700">
                            Hora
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

                    @forelse($citas as $cita)

                    <tr class="border-b hover:bg-gray-50 transition">

                        <!-- PACIENTE -->
                        <td class="px-6 py-5">

                            <div>

                                <h2 class="font-bold text-gray-800">

                                    {{ $cita->paciente->nombres }}
                                    {{ $cita->paciente->apellidos }}

                                </h2>

                                <p class="text-gray-500 text-sm">

                                    DNI:
                                    {{ $cita->paciente->dni }}

                                </p>

                            </div>

                        </td>



                        <!-- MEDICO -->
                        <td class="px-6 py-5">

                            <span class="font-semibold text-gray-700">

                                Dr. {{ $cita->medico->nombres }}

                            </span>

                        </td>



                        <!-- ESPECIALIDAD -->
                        <td class="px-6 py-5">

                            <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-xs font-bold">

                                {{ $cita->especialidad->nombre }}

                            </span>

                        </td>



                        <!-- FECHA -->
                        <td class="px-6 py-5 text-gray-700 font-semibold">

                            {{ $cita->fecha }}

                        </td>



                        <!-- HORA -->
                        <td class="px-6 py-5 text-gray-700 font-semibold">

                            {{ $cita->hora }}

                        </td>



                        <!-- ESTADO -->
                        <td class="px-6 py-5 text-center">

                            <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-xs font-bold">

                                {{ strtoupper($cita->estado) }}

                            </span>

                        </td>



                        <!-- BOTONES -->
                        <td class="px-6 py-5">

                            <div class="flex justify-center gap-2">

                                <a href="/admin/citas/{{ $cita->id }}"
                                   class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2 rounded-xl text-sm font-semibold transition">

                                    Ver

                                </a>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7"
                            class="text-center py-10 text-gray-500 font-semibold">

                            No hay citas registradas

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection