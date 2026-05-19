@extends('layouts.admin')

@section('contenido')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold">
        Especialidades
    </h1>

    <a href="/admin/especialidades/create"
       class="bg-blue-900 text-white px-5 py-3 rounded-lg shadow hover:bg-blue-800 transition">

        + Nueva Especialidad

    </a>

</div>


<div class="bg-white rounded-2xl shadow overflow-hidden">

    <table class="w-full table-fixed text-sm">

        <thead class="bg-gray-100">

            <tr>

                <th class="px-6 py-4 text-center font-semibold">
                    ID
                </th>

                <th class="px-6 py-4 text-center font-semibold">
                    Nombre
                </th>

                <th class="px-6 py-4 text-center font-semibold">
                    Descripción
                </th>

                <th class="px-6 py-4 text-center font-semibold">
                    Estado
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($especialidades as $especialidad)

            <tr class="border-t hover:bg-gray-50 transition">

                <td class="px-6 py-4 text-center">
                    {{ $especialidad->id }}
                </td>

                <td class="px-6 py-4 text-center">
                    {{ $especialidad->nombre }}
                </td>

                <td class="px-6 py-4 text-center">
                    {{ $especialidad->descripcion }}
                </td>

                <td class="px-6 py-4 text-center">

                    <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">

                        {{ $especialidad->estado }}

                    </span>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection