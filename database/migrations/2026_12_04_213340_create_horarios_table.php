<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('dia_semana')->unique();
            $table->time('hora_apertura');
            $table->time('hora_cierre');
            $table->boolean('abierto')->default(false);
            $table->timestamps();
        });

        $dias = [];

        for ($dia = 0; $dia <= 6; $dia++) {
            $dias[] = [
                'dia_semana' => $dia,
                'hora_apertura' => '09:00:00',
                'hora_cierre' => '18:00:00',
                'abierto' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('horarios')->insert($dias);
    }

    public function down(): void
    {
        Schema::dropIfExists('horarios');
    }
};
