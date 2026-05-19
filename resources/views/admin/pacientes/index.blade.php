@extends('layouts.admin')

@section('contenido')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold">
        Lista de Pacientes
    </h1>

    <a href="/admin/pacientes/create"
       class="bg-blue-900 text-white px-5 py-3 rounded-lg shadow hover:bg-blue-800 transition">

        + Nuevo Paciente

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

            @foreach($pacientes as $paciente)

            <tr class="border-t hover:bg-gray-50 transition">

                <td class="px-6 py-4 text-center align-middle">
                    {{ $paciente->id }}
                </td>

                <td class="px-6 py-4 text-center align-middle">
                    {{ $paciente->nombres }}
                </td>

                <td class="px-6 py-4 text-center align-middle">
                    {{ $paciente->apellidos }}
                </td>

                <td class="px-6 py-4 text-center align-middle">
                    {{ $paciente->dni }}
                </td>

                <td class="px-6 py-4 text-center align-middle">
                    {{ $paciente->telefono }}
                </td>

                <td class="px-6 py-4 text-center align-middle">

                    <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">

                        {{ $paciente->estado }}

                    </span>

                </td>

                <td class="px-6 py-4 text-center align-middle">

                    <button
                        onclick="abrirModal(
                            '{{ $paciente->nombres }}',
                            '{{ $paciente->apellidos }}',
                            '{{ $paciente->dni }}',
                            '{{ $paciente->telefono }}',
                            '{{ $paciente->correo }}',
                            '{{ $paciente->direccion }}',
                            '{{ $paciente->fecha_nacimiento }}',
                            '{{ $paciente->sexo }}',
                            '{{ $paciente->ciudad }}'
                        )"
                        class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg text-xs hover:bg-blue-700 transition">

                        Ver

                    </button>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>



<!-- MODAL PACIENTE -->

<div id="modalPaciente"
     class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">

    <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl p-8 relative">

        <!-- BOTON CERRAR -->

        <button onclick="cerrarModal()"
                class="absolute top-5 right-5 text-3xl text-gray-500 hover:text-black">

            ×

        </button>


        <!-- TITULO -->

        <div class="border-b pb-4 mb-6">

            <h2 class="text-3xl font-bold text-blue-900">
                Ficha Clínica del Paciente
            </h2>

            <p class="text-gray-500 mt-1">
                Información general del paciente
            </p>

        </div>


        <!-- DATOS -->

        <div class="grid grid-cols-2 gap-6">

            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-gray-500 text-sm">
                    Nombres
                </p>

                <p id="m_nombres" class="font-bold text-lg mt-1"></p>
            </div>


            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-gray-500 text-sm">
                    Apellidos
                </p>

                <p id="m_apellidos" class="font-bold text-lg mt-1"></p>
            </div>


            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-gray-500 text-sm">
                    DNI
                </p>

                <p id="m_dni" class="font-bold text-lg mt-1"></p>
            </div>


            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-gray-500 text-sm">
                    Teléfono
                </p>

                <p id="m_telefono" class="font-bold text-lg mt-1"></p>
            </div>


            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-gray-500 text-sm">
                    Correo
                </p>

                <p id="m_correo" class="font-bold text-lg mt-1"></p>
            </div>


            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-gray-500 text-sm">
                    Fecha Nacimiento
                </p>

                <p id="m_fecha" class="font-bold text-lg mt-1"></p>
            </div>


            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-gray-500 text-sm">
                    Sexo
                </p>

                <p id="m_sexo" class="font-bold text-lg mt-1"></p>
            </div>


            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-gray-500 text-sm">
                    Ciudad
                </p>

                <p id="m_ciudad" class="font-bold text-lg mt-1"></p>
            </div>

        </div>


        <!-- DIRECCION -->

        <div class="bg-gray-50 rounded-xl p-4 mt-6">

            <p class="text-gray-500 text-sm">
                Dirección
            </p>

            <p id="m_direccion" class="font-bold text-lg mt-1"></p>

        </div>

    </div>

</div>



<script>

function abrirModal(
    nombres,
    apellidos,
    dni,
    telefono,
    correo,
    direccion,
    fecha,
    sexo,
    ciudad
) {

    document.getElementById('m_nombres').innerText = nombres;
    document.getElementById('m_apellidos').innerText = apellidos;
    document.getElementById('m_dni').innerText = dni;
    document.getElementById('m_telefono').innerText = telefono;
    document.getElementById('m_correo').innerText = correo;
    document.getElementById('m_direccion').innerText = direccion;
    document.getElementById('m_fecha').innerText = fecha;
    document.getElementById('m_sexo').innerText = sexo;
    document.getElementById('m_ciudad').innerText = ciudad;

    document.getElementById('modalPaciente').classList.remove('hidden');
    document.getElementById('modalPaciente').classList.add('flex');
}


function cerrarModal() {

    document.getElementById('modalPaciente').classList.remove('flex');
    document.getElementById('modalPaciente').classList.add('hidden');

}

</script>

@endsection