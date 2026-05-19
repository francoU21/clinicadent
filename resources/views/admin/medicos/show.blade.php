@extends('layouts.admin')

@section('contenido')

<div class="max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-4xl font-bold text-gray-800">
                Perfil del Médico
            </h1>

            <p class="text-gray-500 mt-2">
                Información profesional del especialista
            </p>

        </div>

        <div class="flex gap-3">

            <a href="/admin/medicos/{{ $medico->id }}/edit"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-3 rounded-2xl shadow-lg transition font-semibold">

                Editar Médico

            </a>

            <a href="{{ url()->previous() }}"
               class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-3 rounded-2xl shadow-lg transition font-semibold">

                Volver

            </a>

        </div>

    </div>



    <!-- TARJETA PRINCIPAL -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">

        <!-- CABECERA AZUL -->
        <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 p-10 text-white">

            <div class="flex flex-col md:flex-row items-center gap-6">

                <!-- FOTO -->
                <div class="w-28 h-28 rounded-full bg-white/20 flex items-center justify-center text-4xl font-bold border-4 border-white shadow-2xl">

                    {{ substr($medico->nombres,0,1) }}

                </div>

                <!-- INFO -->
                <div class="text-center md:text-left flex-1">

                    <h2 class="text-4xl font-bold leading-tight">
                        Dr. {{ $medico->nombres }}
                    </h2>

                    <h2 class="text-4xl font-bold leading-tight">
                        {{ $medico->apellidos }}
                    </h2>

                    <p class="text-blue-100 text-lg mt-3">
                        Especialista Médico
                    </p>

                    <div class="mt-5">

                        <span class="bg-green-500 text-white px-5 py-2 rounded-full text-sm font-bold shadow-lg">

                            {{ strtoupper($medico->estado) }}

                        </span>

                    </div>

                </div>

            </div>

        </div>



        <!-- CONTENIDO -->
        <div class="p-8">

            <!-- GRID SUPERIOR -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">

                <!-- DATOS PROFESIONALES -->
                <div class="bg-gray-50 rounded-3xl p-8 border border-gray-200 shadow-sm">

                    <div class="flex items-center justify-between mb-8">

                        <h3 class="text-2xl font-bold text-blue-900">
                            Datos Profesionales
                        </h3>

                        <div class="w-3 h-3 rounded-full bg-blue-700"></div>

                    </div>

                    <div class="space-y-5">

                        <!-- ITEM -->
                        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">

                            <div class="flex justify-between items-center">

                                <span class="text-gray-500 font-semibold">
                                    DNI
                                </span>

                                <span class="text-gray-900 font-bold text-lg">
                                    {{ $medico->dni }}
                                </span>

                            </div>

                        </div>

                        <!-- ITEM -->
                        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">

                            <div class="flex justify-between items-center">

                                <span class="text-gray-500 font-semibold">
                                    Teléfono
                                </span>

                                <span class="text-gray-900 font-bold text-lg">
                                    {{ $medico->telefono }}
                                </span>

                            </div>

                        </div>

                        <!-- ITEM -->
                        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">

                            <div class="flex justify-between items-start gap-5">

                                <span class="text-gray-500 font-semibold whitespace-nowrap">
                                    Correo
                                </span>

                                <span class="text-gray-900 font-bold text-right break-all">
                                    {{ $medico->correo_profesional }}
                                </span>

                            </div>

                        </div>

                        <!-- ITEM -->
                        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">

                            <div class="flex justify-between items-center">

                                <span class="text-gray-500 font-semibold">
                                    Sexo
                                </span>

                                <span class="text-gray-900 font-bold text-lg">
                                    {{ $medico->sexo }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- ESPECIALIDADES -->
                <div class="bg-gray-50 rounded-3xl p-8 border border-gray-200 shadow-sm">

                    <div class="flex justify-between items-center mb-8">

                        <h3 class="text-2xl font-bold text-blue-900">
                            Especialidades
                        </h3>

                        <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-bold shadow-sm">

                            {{ $medico->especialidades->count() }}

                        </span>

                    </div>

                    <div class="flex flex-wrap gap-4">

                        @foreach($medico->especialidades as $especialidad)

                            <div class="bg-blue-700 text-white px-6 py-4 rounded-2xl shadow-md font-semibold text-sm">

                                {{ $especialidad->nombre }}

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>



            <!-- HORARIOS -->
            <div class="bg-gray-50 rounded-3xl p-8 border border-gray-200 shadow-sm mt-8">

                <div class="flex justify-between items-center mb-8">

                    <h3 class="text-2xl font-bold text-blue-900">
                        Horarios Laborales
                    </h3>

                    <div class="w-3 h-3 rounded-full bg-blue-700"></div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- CARD -->
                    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover:shadow-lg transition">

                        <div class="flex justify-between items-start">

                            <div>

                                <p class="font-bold text-xl text-gray-800">
                                    Lunes
                                </p>

                                <p class="text-gray-500 mt-2">
                                    Atención Clínica
                                </p>

                            </div>

                            <div class="w-3 h-3 rounded-full bg-green-500 mt-2"></div>

                        </div>

                        <div class="mt-6">

                            <span class="bg-blue-100 text-blue-800 px-4 py-2 rounded-xl font-bold">

                                8 AM - 12 PM

                            </span>

                        </div>

                    </div>



                    <!-- CARD -->
                    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover:shadow-lg transition">

                        <div class="flex justify-between items-start">

                            <div>

                                <p class="font-bold text-xl text-gray-800">
                                    Miércoles
                                </p>

                                <p class="text-gray-500 mt-2">
                                    Atención Clínica
                                </p>

                            </div>

                            <div class="w-3 h-3 rounded-full bg-green-500 mt-2"></div>

                        </div>

                        <div class="mt-6">

                            <span class="bg-blue-100 text-blue-800 px-4 py-2 rounded-xl font-bold">

                                2 PM - 6 PM

                            </span>

                        </div>

                    </div>



                    <!-- CARD -->
                    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover:shadow-lg transition">

                        <div class="flex justify-between items-start">

                            <div>

                                <p class="font-bold text-xl text-gray-800">
                                    Viernes
                                </p>

                                <p class="text-gray-500 mt-2">
                                    Atención Clínica
                                </p>

                            </div>

                            <div class="w-3 h-3 rounded-full bg-green-500 mt-2"></div>

                        </div>

                        <div class="mt-6">

                            <span class="bg-blue-100 text-blue-800 px-4 py-2 rounded-xl font-bold">

                                9 AM - 1 PM

                            </span>

                        </div>

                    </div>

                </div>

            </div>



            <!-- CITAS -->
            <div class="bg-gray-50 rounded-3xl p-8 border border-gray-200 shadow-sm mt-8">

                <div class="flex justify-between items-center mb-8">

                    <h3 class="text-2xl font-bold text-blue-900">
                        Próximas Citas
                    </h3>

                    <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-bold shadow-sm">

                        1 pendiente

                    </span>

                </div>

                <!-- SCROLL -->
                <div class="space-y-5 overflow-y-auto max-h-96 pr-2">

                    <!-- CITA -->
                    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 hover:shadow-lg transition">

                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                            <!-- PACIENTE -->
                            <div>

                                <p class="text-xl font-bold text-gray-800">
                                    Juan Pérez
                                </p>

                                <p class="text-gray-500 mt-2">
                                    15/05/2026
                                </p>

                            </div>

                            <!-- HORA -->
                            <div class="text-center">

                                <p class="text-sm text-gray-500">
                                    Hora
                                </p>

                                <p class="text-2xl font-bold text-blue-700 mt-1">
                                    10:00 AM
                                </p>

                            </div>

                            <!-- ESTADO -->
                            <div>

                                <span class="bg-yellow-100 text-yellow-700 px-5 py-3 rounded-2xl text-sm font-bold shadow-sm">

                                    Pendiente

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection