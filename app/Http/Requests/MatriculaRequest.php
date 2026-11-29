<?php

namespace App\Http\Requests;

use App\Models\Curso;
use App\Models\Estudiante;
use App\Models\Matricula;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Validación y reglas de negocio para matricular a un estudiante.
 *
 * Reglas:
 *  - El estudiante debe estar activo.
 *  - Solo una matrícula por estudiante en cada año lectivo (la cancelada no cuenta).
 *  - El curso debe tener cupo disponible en ese año.
 */
class MatriculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // El permiso lo controla el middleware de rol en la ruta.
    }

    public function rules(): array
    {
        $anio = (int) now()->year;

        return [
            'estudiante_id' => ['required', 'integer', 'exists:estudiantes,id'],
            'curso_id' => ['required', 'integer', 'exists:cursos,id'],
            'anio_lectivo' => ['required', 'integer', 'between:'.($anio - 1).','.($anio + 1)],
            'fecha_matricula' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $anio = (int) $this->input('anio_lectivo');
                $estudiante = Estudiante::find($this->input('estudiante_id'));
                $curso = Curso::find($this->input('curso_id'));

                if ($estudiante->estado !== 'activo') {
                    $validator->errors()->add('estudiante_id', 'Solo se pueden matricular estudiantes activos.');
                }

                $yaMatriculado = Matricula::where('estudiante_id', $estudiante->id)
                    ->where('anio_lectivo', $anio)
                    ->where('estado', '!=', 'cancelada')
                    ->exists();

                if ($yaMatriculado) {
                    $validator->errors()->add('estudiante_id', "El estudiante ya tiene una matrícula en {$anio}.");
                }

                if ($curso->cuposDisponibles($anio) === 0) {
                    $validator->errors()->add('curso_id', "El curso {$curso->nombre} no tiene cupos disponibles en {$anio}.");
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'exists' => 'El :attribute seleccionado no existe.',
            'anio_lectivo.between' => 'El año lectivo debe estar entre :min y :max.',
            'fecha_matricula.before_or_equal' => 'La fecha de matrícula no puede ser futura.',
        ];
    }

    public function attributes(): array
    {
        return [
            'estudiante_id' => 'estudiante',
            'curso_id' => 'curso',
            'anio_lectivo' => 'año lectivo',
            'fecha_matricula' => 'fecha de matrícula',
        ];
    }
}