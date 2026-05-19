@extends('layouts.admin')

@section('contenido')

<h1 class="text-3xl font-bold mb-6">
    Nuevo Paciente
</h1>

<div class="bg-white p-8 rounded-xl shadow">

    <form action="/admin/pacientes" method="POST">

        @csrf

        <div class="grid grid-cols-2 gap-6">

            <div>
                <label class="block mb-2 font-semibold">
                    Nombres
                </label>

                <input type="text"
                       name="nombres"
                       class="w-full border rounded-lg p-3">
            </div>


            <div>
                <label class="block mb-2 font-semibold">
                    Apellidos
                </label>

                <input type="text"
                       name="apellidos"
                       class="w-full border rounded-lg p-3">
            </div>


            <div>
                <label class="block mb-2 font-semibold">
                    DNI
                </label>

                <input type="text"
                       name="dni"
                       class="w-full border rounded-lg p-3">
            </div>


            <div>
                <label class="block mb-2 font-semibold">
                    Teléfono
                </label>

                <input type="text"
                       name="telefono"
                       class="w-full border rounded-lg p-3">
            </div>


            <div>
                <label class="block mb-2 font-semibold">
                    Fecha Nacimiento
                </label>

                <input type="date"
                       name="fecha_nacimiento"
                       class="w-full border rounded-lg p-3">
            </div>


            <div>
                <label class="block mb-2 font-semibold">
                    Sexo
                </label>

                <select name="sexo"
                        class="w-full border rounded-lg p-3">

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
                    Correo
                </label>

                <input type="email"
                       name="correo"
                       class="w-full border rounded-lg p-3">
            </div>


            <div>
                <label class="block mb-2 font-semibold">
                    Ciudad
                </label>

                <input type="text"
                       name="ciudad"
                       class="w-full border rounded-lg p-3">
            </div>


            <div>
                <label class="block mb-2 font-semibold">
                    Nombre Apoderado
                </label>

                <input type="text"
                       name="nombre_apoderado"
                       class="w-full border rounded-lg p-3">
            </div>


            <div>
                <label class="block mb-2 font-semibold">
                    Teléfono Apoderado
                </label>

                <input type="text"
                       name="telefono_apoderado"
                       class="w-full border rounded-lg p-3">
            </div>

        </div>


        <div class="mt-6">

            <label class="block mb-2 font-semibold">
                Dirección
            </label>

            <textarea name="direccion"
                      class="w-full border rounded-lg p-3"></textarea>

        </div>


        <button class="mt-6 bg-blue-900 text-white px-6 py-3 rounded-lg">
            Guardar Paciente
        </button>

    </form>

</div>

@endsection