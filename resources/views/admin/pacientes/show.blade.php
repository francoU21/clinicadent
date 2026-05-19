@extends('layouts.admin')

@section('contenido')

<h1 class="text-3xl font-bold mb-6">
    Ficha del Paciente
</h1>

<div class="bg-white p-8 rounded-xl shadow">

    <div class="grid grid-cols-2 gap-6">

        <div>
            <p class="text-gray-500">Nombres</p>
            <p class="font-bold">{{ $paciente->nombres }}</p>
        </div>

        <div>
            <p class="text-gray-500">Apellidos</p>
            <p class="font-bold">{{ $paciente->apellidos }}</p>
        </div>

        <div>
            <p class="text-gray-500">DNI</p>
            <p class="font-bold">{{ $paciente->dni }}</p>
        </div>

        <div>
            <p class="text-gray-500">Teléfono</p>
            <p class="font-bold">{{ $paciente->telefono }}</p>
        </div>

        <div>
            <p class="text-gray-500">Fecha Nacimiento</p>
            <p class="font-bold">{{ $paciente->fecha_nacimiento }}</p>
        </div>

        <div>
            <p class="text-gray-500">Sexo</p>
            <p class="font-bold">{{ $paciente->sexo }}</p>
        </div>

        <div>
            <p class="text-gray-500">Correo</p>
            <p class="font-bold">{{ $paciente->correo }}</p>
        </div>

        <div>
            <p class="text-gray-500">Ciudad</p>
            <p class="font-bold">{{ $paciente->ciudad }}</p>
        </div>

        <div>
            <p class="text-gray-500">Apoderado</p>
            <p class="font-bold">{{ $paciente->nombre_apoderado }}</p>
        </div>

        <div>
            <p class="text-gray-500">Teléfono Apoderado</p>
            <p class="font-bold">{{ $paciente->telefono_apoderado }}</p>
        </div>

    </div>

    <div class="mt-6">
        <p class="text-gray-500">Dirección</p>
        <p class="font-bold">{{ $paciente->direccion }}</p>
    </div>

</div>

@endsection