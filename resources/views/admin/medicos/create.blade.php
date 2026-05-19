@extends('layouts.admin')

@section('contenido')

<h1 class="text-3xl font-bold mb-6">
    Nuevo Médico
</h1>

<div class="bg-white p-8 rounded-2xl shadow">

    <form action="/admin/medicos" method="POST">

        @csrf

        <div class="grid grid-cols-2 gap-6">

            <div>

                <label class="block mb-2 font-semibold">
                    Nombres
                </label>

                <input type="text"
                       name="nombres"
                       class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-800">

            </div>


            <div>

                <label class="block mb-2 font-semibold">
                    Apellidos
                </label>

                <input type="text"
                       name="apellidos"
                       class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-800">

            </div>


            <div>

                <label class="block mb-2 font-semibold">
                    DNI
                </label>

                <input type="text"
                       name="dni"
                       class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-800">

            </div>


            <div>

                <label class="block mb-2 font-semibold">
                    Sexo
                </label>

                <select name="sexo"
                        class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-800">

                    <option value="Masculino">
                        Masculino
                    </option>

                    <option value="Femenino">
                        Femenino
                    </option>

                </select>

            </div>


            <div>

                <label class="block mb-2 font-semibold">
                    Teléfono
                </label>

                <input type="text"
                       name="telefono"
                       class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-800">

            </div>


            <div>

                <label class="block mb-2 font-semibold">
                    Correo Profesional
                </label>

                <input type="email"
                       name="correo_profesional"
                       class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-800">

            </div>

        </div>


        <!-- ESPECIALIDADES -->

        <div class="mt-8">

            <h2 class="text-xl font-bold mb-4">
                Especialidades
            </h2>

            <div class="grid grid-cols-2 gap-4">

                @foreach($especialidades as $especialidad)

                <label class="flex items-center gap-3 border rounded-xl p-4 hover:bg-gray-50 cursor-pointer">

                    <input type="checkbox"
                           name="especialidades[]"
                           value="{{ $especialidad->id }}"
                           class="w-5 h-5">

                    <span class="font-medium">
                        {{ $especialidad->nombre }}
                    </span>

                </label>

                @endforeach

            </div>

        </div>


        <button type="submit"
                class="mt-8 bg-blue-900 text-white px-6 py-3 rounded-xl shadow hover:bg-blue-800 transition">

            Guardar Médico

        </button>

    </form>

</div>

@endsection