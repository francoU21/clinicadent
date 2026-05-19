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
        Schema::create('pacientes', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('nombres');

            $table->string('apellidos');

            $table->string('dni', 15)->unique();

            $table->string('telefono', 20)->nullable();

            $table->string('direccion')->nullable();

            $table->date('fecha_nacimiento')->nullable();

            $table->enum('sexo', [
                'masculino',
                'femenino'
            ])->nullable();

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
        Schema::dropIfExists('pacientes');
    }
};