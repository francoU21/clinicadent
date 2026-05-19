@extends('layouts.admin')

@section('contenido')

<h1 class="text-3xl font-bold mb-6">
    Dashboard Admin
</h1>

<div class="grid grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold">
            Pacientes
        </h2>

        <p class="text-3xl mt-4">
            120
        </p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold">
            Médicos
        </h2>

        <p class="text-3xl mt-4">
            8
        </p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold">
            Citas Hoy
        </h2>

        <p class="text-3xl mt-4">
            25
        </p>
    </div>

</div>

@endsection