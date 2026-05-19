@extends('layouts.admin')

@section('contenido')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold">
        Médicos
    </h1>

    <a href="/admin/medicos/create"
       class="bg-blue-900 text-white px-5 py-3 rounded-lg shadow hover:bg-blue-800 transition">

        + Nuevo Médico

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
                    Nombres
                </th>

                <th class="px-6 py-4 text-center font-semibold">
                    Apellidos
                </th>

                <th class="px-6 py-4 text-center font-semibold">
                    DNI
                </th>

                <th class="px-6 py-4 text-center font-semibold">
                    Especialidades
                </th>

                <th class="px-6 py-4 text-center font-semibold">
                    Teléfono
                </th>

                <th class="px-6 py-4 text-center font-semibold">
                    Estado
                </th>

                <th class="px-6 py-4 text-center font-semibold">
                    Acciones
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($medicos as $medico)

            <tr class="border-t hover:bg-gray-50 transition">

                <td class="px-6 py-4 text-center">
                    {{ $medico->id }}
                </td>

                <td class="px-6 py-4 text-center">
                    {{ $medico->nombres }}
                </td>

                <td class="px-6 py-4 text-center">
                    {{ $medico->apellidos }}
                </td>

                <td class="px-6 py-4 text-center">
                    {{ $medico->dni }}
                </td>

                <td class="px-6 py-4 text-center">

                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">

                        {{ $medico->especialidades->count() }} especialidad(es)

                    </span>

                </td>

                <td class="px-6 py-4 text-center">
                    {{ $medico->telefono }}
                </td>

                <td class="px-6 py-4 text-center">

                    <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">

                        {{ $medico->estado }}

                    </span>

                </td>

                <td class="px-6 py-4 text-center">

    <div class="flex justify-center items-center gap-2">

        <a href="/admin/medicos/{{ $medico->id }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg text-xs hover:bg-blue-700 transition w-20 text-center">

            Ver

        </a>

        <a href="/admin/medicos/{{ $medico->id }}/edit"
   class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-xs hover:bg-yellow-600 transition w-20 text-center">

    Editar

</a>

        <a href="#"
           class="bg-red-600 text-white px-4 py-2 rounded-lg text-xs hover:bg-red-700 transition w-20 text-center">

            Eliminar

        </a>

    </div>

</td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection