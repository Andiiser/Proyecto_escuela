<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Acudientes: persona responsable del estudiante ante la institución.
 * Un acudiente puede tener a cargo varios estudiantes (por ejemplo, hermanos).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('acudientes', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo_documento', ['CC', 'CE', 'PA', 'TI']);
            $table->string('numero_documento', 20)->unique();
            $table->string('nombres', 80);
            $table->string('apellidos', 80);
            $table->string('parentesco', 30);
            $table->string('telefono', 20);
            $table->string('email', 120)->nullable();
            $table->string('direccion', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acudientes');
    }
};