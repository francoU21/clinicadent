@extends('layouts.admin')

@section('contenido')

<div class="max-w-5xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-4xl font-bold text-gray-800">
                Detalle de la Cita
            </h1>

            <p class="text-gray-500 mt-2">
                Información completa de la atención médica
            </p>

        </div>

        <a href="/admin/citas"
           class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-3 rounded-2xl shadow-lg transition font-semibold">

            Volver

        </a>

    </div>



    <!-- CARD -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 p-8 text-white">

            <div class="flex items-center gap-5">

                <!-- FOTO -->
                <div class="w-24 h-24 rounded-full bg-white/20 border-4 border-white flex items-center justify-center text-4xl font-bold shadow-xl">

                    {{ substr($cita->paciente->nombres,0,1) }}

                </div>

                <!-- INFO -->
                <div>

                    <h2 class="text-4xl font-bold">

                        {{ $cita->paciente->nombres }}
                        {{ $cita->paciente->apellidos }}

                    </h2>

                    <p class="text-blue-100 mt-2 text-lg">

                        Cita médica programada

                    </p>

                </div>

            </div>

        </div>



        <!-- INFO -->
        <div class="p-10 grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- PACIENTE -->
            <div class="bg-gray-50 rounded-3xl p-7 border border-gray-100 shadow-sm">

                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    Paciente
                </h3>

                <div class="space-y-4 text-gray-700">

                    <div>

                        <p class="text-sm text-gray-500">
                            Nombre Completo
                        </p>

                        <p class="font-bold text-lg">

                            {{ $cita->paciente->nombres }}
                            {{ $cita->paciente->apellidos }}

                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500">
                            DNI
                        </p>

                        <p class="font-bold text-lg">

                            {{ $cita->paciente->dni }}

                        </p>

                    </div>

                </div>

            </div>



            <!-- MÉDICO -->
            <div class="bg-gray-50 rounded-3xl p-7 border border-gray-100 shadow-sm">

                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    Médico
                </h3>

                <div class="space-y-4 text-gray-700">

                    <div>

                        <p class="text-sm text-gray-500">
                            Doctor
                        </p>

                        <p class="font-bold text-lg">

                            Dr. {{ $cita->medico->nombres }}
                            {{ $cita->medico->apellidos }}

                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500">
                            Especialidad
                        </p>

                        <p class="font-bold text-lg">

                            {{ $cita->especialidad->nombre }}

                        </p>

                    </div>

                </div>

            </div>



            <!-- FECHA -->
            <div class="bg-gray-50 rounded-3xl p-7 border border-gray-100 shadow-sm">

                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    Fecha y Hora
                </h3>

                <div class="space-y-4 text-gray-700">

                    <div>

                        <p class="text-sm text-gray-500">
                            Fecha
                        </p>

                        <p class="font-bold text-lg">

                            {{ $cita->fecha }}

                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500">
                            Hora
                        </p>

                        <p class="font-bold text-lg">

                            {{ $cita->hora }}

                        </p>

                    </div>

                </div>

            </div>



            <!-- ESTADO -->
            <div class="bg-gray-50 rounded-3xl p-7 border border-gray-100 shadow-sm">

                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    Estado
                </h3>

                @php

                    $colorEstado = match($cita->estado){

                        'pendiente' => 'bg-yellow-100 text-yellow-700',

                        'confirmada' => 'bg-green-100 text-green-700',

                        'cancelada' => 'bg-red-100 text-red-700',

                        'atendida' => 'bg-blue-100 text-blue-700',

                        default => 'bg-gray-100 text-gray-700'

                    };

                @endphp


                <span class="{{ $colorEstado }} px-5 py-3 rounded-full text-sm font-bold shadow">

                    {{ strtoupper($cita->estado) }}

                </span>

            </div>



            <!-- MOTIVO -->
            <div class="md:col-span-2">

                <h3 class="text-xl font-bold text-gray-800 mb-5">
                    Motivo de Consulta
                </h3>

                <div class="bg-gray-50 border border-gray-100 rounded-3xl p-7 text-gray-700 shadow-sm leading-relaxed">

                    {{ $cita->motivo_consulta }}

                </div>

            </div>



            <!-- DESCRIPCION -->
            <div class="md:col-span-2">

                <h3 class="text-xl font-bold text-gray-800 mb-5">
                    Descripción
                </h3>

                <div class="bg-gray-50 border border-gray-100 rounded-3xl p-7 text-gray-700 shadow-sm leading-relaxed">

                    {{ $cita->descripcion }}

                </div>

            </div>

        </div>



        <!-- BOTONES -->
        <!-- BOTONES -->
         <!-- BOTONES -->
<div class="px-10 pb-10">

    <div class="flex flex-wrap gap-4 justify-end">

        {{-- PENDIENTE --}}
        @if($cita->estado == 'pendiente')

            <!-- CONFIRMAR -->
            <form action="/admin/citas/{{ $cita->id }}/confirmar"
                  method="POST">

                @csrf
                @method('PUT')

                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-2xl font-bold shadow-lg transition">

                    Confirmar

                </button>

            </form>



            <!-- CANCELAR -->
            <form action="/admin/citas/{{ $cita->id }}/cancelar"
                  method="POST">

                @csrf
                @method('PUT')

                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-2xl font-bold shadow-lg transition">

                    Cancelar

                </button>

            </form>

        @endif



        {{-- CONFIRMADA --}}
        @if($cita->estado == 'confirmada')

            <!-- ATENDIDA -->
            <form action="/admin/citas/{{ $cita->id }}/atendida"
                  method="POST">

                @csrf
                @method('PUT')

                <button type="submit"
                    class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-2xl font-bold shadow-lg transition">

                    Atendida

                </button>

            </form>



            <!-- CANCELAR -->
            <form action="/admin/citas/{{ $cita->id }}/cancelar"
                  method="POST">

                @csrf
                @method('PUT')

                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-2xl font-bold shadow-lg transition">

                    Cancelar

                </button>

            </form>

        @endif



        {{-- CANCELADA --}}
        @if($cita->estado == 'cancelada')

            <div class="bg-red-100 text-red-700 px-6 py-3 rounded-2xl font-bold">

                Esta cita fue cancelada

            </div>

        @endif



        {{-- ATENDIDA --}}
        @if($cita->estado == 'atendida')

            <div class="bg-blue-100 text-blue-700 px-6 py-3 rounded-2xl font-bold">

                Cita finalizada correctamente

            </div>

        @endif

    </div>

</div>

    </div>

</div>

@endsection

