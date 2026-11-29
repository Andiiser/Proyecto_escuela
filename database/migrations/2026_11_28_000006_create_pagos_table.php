<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pagos: abonos hechos sobre una matrícula (matrícula, pensión u otros conceptos).
 * Se enlaza con la matrícula, como en el diagrama de clases; el estudiante se obtiene a través de ella.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matricula_id')->constrained('matriculas')->restrictOnDelete();
            $table->enum('concepto', ['matricula', 'pension', 'otro']);
            $table->string('periodo', 30)->nullable();
            $table->decimal('valor', 10, 2);
            $table->date('fecha_pago');
            $table->enum('metodo_pago', ['efectivo', 'transferencia', 'tarjeta']);
            $table->string('referencia', 50)->nullable();
            $table->text('notas')->nullable();
            $table->foreignId('registrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};