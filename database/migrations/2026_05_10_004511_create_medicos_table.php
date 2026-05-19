<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('medicos', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('nombres');

            $table->string('apellidos');

            $table->string('dni', 15)->unique();

            $table->enum('sexo', [
                'masculino',
                'femenino'
            ])->nullable();

            $table->string('telefono', 20)->nullable();

            $table->string('correo_profesional')->nullable();

            $table->enum('estado', [
                'activo',
                'inactivo'
            ])->default('activo');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicos');
    }
};