<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación de los datos de un curso (grado, grupo, jornada y cupo).
 */
class CursoRequest extends FormRequest
{
    public const GRADOS = ['Transición', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11'];
    public const JORNADAS = ['mañana', 'tarde', 'única'];

    public function authorize(): bool
    {
        return true; // El permiso lo controla el middleware de rol en la ruta.
    }

    public function rules(): array
    {
        $curso = $this->route('curso');
        $minimo = $curso ? max(1, $curso->matriculadosEn((int) now()->year)) : 1;

        return [
            'grado' => ['required', Rule::in(self::GRADOS)],
            'grupo' => ['required', 'string', 'max:5', 'regex:/^[A-Za-z0-9]+$/',
                Rule::unique('cursos')
                    ->where('grado', $this->input('grado'))
                    ->where('jornada', $this->input('jornada'))
                    ->ignore($curso)],
            'jornada' => ['required', Rule::in(self::JORNADAS)],
            // El cupo no puede quedar por debajo de los estudiantes ya matriculados este año.
            'cupo' => ['required', 'integer', "min:{$minimo}", 'max:60'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['grupo' => strtoupper(trim((string) $this->input('grupo')))]);
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'grupo.unique' => 'Ya existe un curso con ese grado, grupo y jornada.',
            'grupo.regex' => 'El grupo solo puede tener letras y números.',
            'cupo.min' => 'El cupo no puede ser menor a :min (estudiantes ya matriculados este año).',
            'cupo.max' => 'El cupo no puede ser mayor a :max.',
            'in' => 'El valor de :attribute no es válido.',
        ];
    }
}