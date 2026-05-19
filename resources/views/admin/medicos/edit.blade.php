@extends('layouts.admin')

@section('contenido')

<div class="max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">
                Editar Médico
            </h1>

            <p class="text-gray-500 mt-1">
                Actualiza la información profesional del médico
            </p>

        </div>

        <a href="/admin/medicos"
           class="bg-gray-700 hover:bg-gray-800 text-white px-6 py-3 rounded-xl shadow transition font-semibold">

            ← Volver

        </a>

    </div>



    <form action="/admin/medicos/{{ $medico->id }}" method="POST">

        @csrf
        @method('PUT')

        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">

            <!-- PERFIL -->
            <div class="bg-orange-50 border-b px-10 py-10">

                <div class="flex flex-col items-center justify-center text-center">

                    <div class="w-28 h-28 rounded-full bg-orange-100 text-orange-700 flex items-center justify-center text-5xl font-bold shadow-md">

                        {{ substr($medico->nombres,0,1) }}

                    </div>

                    <h2 class="text-3xl font-bold text-gray-800 mt-5">

                        Dr. {{ $medico->nombres }} {{ $medico->apellidos }}

                    </h2>

                    <p class="text-gray-500 mt-2 text-lg">

                        Editando perfil profesional

                    </p>

                </div>

            </div>



            <!-- FORMULARIO -->
            <div class="p-8">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                    <!-- DATOS -->
                    <div class="border rounded-2xl overflow-hidden shadow-sm">

                        <div class="bg-orange-500 text-white px-6 py-4">

                            <h3 class="text-xl font-bold">
                                Datos Profesionales
                            </h3>

                        </div>

                        <div class="p-6 space-y-5">

                            <!-- NOMBRES -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nombres
                                </label>

                                <input type="text"
                                       name="nombres"
                                       value="{{ $medico->nombres }}"
                                       class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-400 outline-none">

                            </div>



                            <!-- APELLIDOS -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Apellidos
                                </label>

                                <input type="text"
                                       name="apellidos"
                                       value="{{ $medico->apellidos }}"
                                       class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-400 outline-none">

                            </div>



                            <!-- DNI -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    DNI
                                </label>

                                <input type="text"
                                       name="dni"
                                       value="{{ $medico->dni }}"
                                       class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-400 outline-none">

                            </div>



                            <!-- TELEFONO -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Teléfono
                                </label>

                                <input type="text"
                                       name="telefono"
                                       value="{{ $medico->telefono }}"
                                       class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-400 outline-none">

                            </div>



                            <!-- CORREO -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Correo Profesional
                                </label>

                                <input type="email"
                                       name="correo_profesional"
                                       value="{{ $medico->correo_profesional }}"
                                       class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-400 outline-none">

                            </div>



                            <!-- SEXO -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Sexo
                                </label>

                                <select name="sexo"
                                        class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-400 outline-none">

                                    <option value="Masculino"
                                        {{ $medico->sexo == 'Masculino' ? 'selected' : '' }}>
                                        Masculino
                                    </option>

                                    <option value="Femenino"
                                        {{ $medico->sexo == 'Femenino' ? 'selected' : '' }}>
                                        Femenino
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>



                    <!-- ESPECIALIDADES -->
                    <div class="border rounded-2xl overflow-hidden shadow-sm">

                        <div class="bg-orange-500 text-white px-6 py-4">

                            <h3 class="text-xl font-bold">
                                Especialidades Médicas
                            </h3>

                        </div>

                        <div class="p-6">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                @foreach($especialidades as $especialidad)

                                    <label class="border rounded-xl p-4 flex items-center gap-3 hover:bg-orange-50 transition cursor-pointer">

                                        <input type="checkbox"
                                               name="especialidades[]"
                                               value="{{ $especialidad->id }}"

                                               {{ $medico->especialidades->contains($especialidad->id) ? 'checked' : '' }}

                                               class="w-5 h-5 text-orange-500 rounded">

                                        <span class="font-semibold text-gray-700">

                                            {{ $especialidad->nombre }}

                                        </span>

                                    </label>

                                @endforeach

                            </div>

                        </div>

                    </div>

                </div>



                <!-- BOTONES -->
                <div class="flex justify-end gap-4 mt-10">

                    <a href="/admin/medicos"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-xl font-semibold transition">

                        Cancelar

                    </a>

                    <button type="submit"
                            class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-xl shadow-lg font-semibold transition">

                        Actualizar Médico

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection