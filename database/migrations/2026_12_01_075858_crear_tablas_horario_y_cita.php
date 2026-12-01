<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('horario_especialista', function (Blueprint $t) {
            $t->id();
            $t->foreignId('especialista_id')->constrained('especialista')->cascadeOnDelete();
            $t->unsignedTinyInteger('dia_semana');           // 1 = lunes ... 7 = domingo
            $t->string('hora_inicio', 5);                    // "09:00"
            $t->string('hora_fin', 5);                       // "14:00"
            $t->unsignedSmallInteger('duracion_minutos')->default(30);
            $t->timestamp('creado_en')->nullable();
            $t->timestamp('actualizado_en')->nullable();
        });

        Schema::create('cita', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('especialista_id')->nullable()->constrained('especialista')->nullOnDelete();
            $t->string('especialista_nombre');               // copia, por si se elimina el especialista
            $t->dateTime('fecha_hora')->index();
            $t->unsignedSmallInteger('duracion_minutos');
            $t->string('estado')->default('agendada');       // agendada | cancelada
            $t->string('clave_unica')->nullable()->unique(); // "especialista|fecha": evita doble reserva; null al cancelar
            $t->timestamp('creado_en')->nullable();
            $t->timestamp('actualizado_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cita');
        Schema::dropIfExists('horario_especialista');
    }
};