@extends('layouts.admin')

@section('contenido')

<h1 class="text-3xl font-bold mb-6">
    Nueva Especialidad
</h1>

<div class="bg-white p-8 rounded-2xl shadow">

    <form action="/admin/especialidades" method="POST">

        @csrf

        <div class="grid grid-cols-1 gap-6">

            <div>

                <label class="block mb-2 font-semibold">
                    Nombre Especialidad
                </label>

                <input type="text"
                       name="nombre"
                       class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-800">

            </div>


            <div>

                <label class="block mb-2 font-semibold">
                    Descripción
                </label>

                <textarea name="descripcion"
                          rows="4"
                          class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-800"></textarea>

            </div>

        </div>


        <button type="submit"
                class="mt-6 bg-blue-900 text-white px-6 py-3 rounded-xl shadow hover:bg-blue-800 transition">

            Guardar Especialidad

        </button>

    </form>

</div>

@endsection