<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Matrículas: inscripción de un estudiante en un curso para un año lectivo.
 * Un estudiante solo puede tener una matrícula por año.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->restrictOnDelete();
            $table->foreignId('curso_id')->constrained('cursos')->restrictOnDelete();
            $table->unsignedSmallInteger('anio_lectivo');
            $table->date('fecha_matricula');
            $table->enum('estado', ['activa', 'cancelada', 'finalizada'])->default('activa');
            $table->foreignId('registrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['estudiante_id', 'anio_lectivo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};