<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {

            $table->string('correo')->nullable();
            $table->string('ciudad')->nullable();

            $table->string('nombre_apoderado')->nullable();
            $table->string('telefono_apoderado')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {

            $table->dropColumn([
                'correo',
                'ciudad',
                'nombre_apoderado',
                'telefono_apoderado'
            ]);

        });
    }
};