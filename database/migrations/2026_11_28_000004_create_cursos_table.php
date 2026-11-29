<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Cursos: grado + grupo + jornada que ofrece la institución (ej. 6°A jornada mañana).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('grado', 20);
            $table->string('grupo', 5);
            $table->enum('jornada', ['mañana', 'tarde', 'única']);
            $table->unsignedSmallInteger('cupo')->default(40);
            $table->timestamps();

            $table->unique(['grado', 'grupo', 'jornada']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};