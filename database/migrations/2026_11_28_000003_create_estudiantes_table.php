<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Estudiantes: datos personales del estudiante.
 * El acudiente se guarda en su propia tabla (normalización) y se enlaza con acudiente_id.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo_documento', ['RC', 'TI', 'CC', 'CE', 'PA']);
            $table->string('numero_documento', 20)->unique();
            $table->string('nombres', 80);
            $table->string('apellidos', 80);
            $table->date('fecha_nacimiento');
            $table->enum('genero', ['F', 'M', 'O']);
            $table->string('direccion', 150)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('eps', 80)->nullable();
            $table->text('observaciones')->nullable();
            $table->enum('estado', ['activo', 'inactivo', 'retirado'])->default('activo');
            $table->foreignId('acudiente_id')->constrained('acudientes')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};