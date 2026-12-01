<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resultado_escala', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('escala_id')->nullable()->constrained('escala')->nullOnDelete();
            $t->string('escala_nombre');          // copia: se conserva si la escala se elimina
            $t->string('rol_usuario');            // copia del rol al contestar
            $t->integer('puntaje');
            $t->integer('puntaje_maximo');
            $t->integer('rango_minimo')->nullable(); // copia del rango obtenido
            $t->integer('rango_maximo')->nullable();
            $t->text('rango_texto')->nullable();
            $t->timestamp('creado_en')->nullable()->index();
            $t->timestamp('actualizado_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resultado_escala');
    }
};