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
        Schema::table('horarios', function (Blueprint $table) {

            $table->string('dia')->after('medico_id');

            $table->time('hora_inicio')->after('dia');

            $table->time('hora_fin')->after('hora_inicio');

            $table->string('estado')->default('disponible')->after('hora_fin');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('horarios', function (Blueprint $table) {

            $table->dropColumn([
                'dia',
                'hora_inicio',
                'hora_fin',
                'estado'
            ]);

        });
    }
};