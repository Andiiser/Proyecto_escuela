<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación de los datos del estudiante y de su acudiente.
 * Se usa al registrar y al editar.
 */
class EstudianteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // El permiso lo controla el middleware de rol en la ruta.
    }

    public function rules(): array
    {
        $estudiante = $this->route('estudiante');

        return [
            // Estudiante
            'tipo_documento' => ['required', Rule::in(['RC', 'TI', 'CC', 'CE', 'PA'])],
            'numero_documento' => ['required', 'string', 'max:20', 'regex:/^[0-9A-Za-z]+$/',
                Rule::unique('estudiantes', 'numero_documento')->ignore($estudiante)],
            'nombres' => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:80'],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
            'genero' => ['required', Rule::in(['F', 'M', 'O'])],
            'direccion' => ['nullable', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'eps' => ['nullable', 'string', 'max:80'],
            'observaciones' => ['nullable', 'string', 'max:1000'],

            // Acudiente
            'acudiente.tipo_documento' => ['required', Rule::in(['CC', 'CE', 'PA', 'TI'])],
            'acudiente.numero_documento' => ['required', 'string', 'max:20', 'regex:/^[0-9A-Za-z]+$/'],
            'acudiente.nombres' => ['required', 'string', 'max:80'],
            'acudiente.apellidos' => ['required', 'string', 'max:80'],
            'acudiente.parentesco' => ['required', 'string', 'max:30'],
            'acudiente.telefono' => ['required', 'string', 'max:20'],
            'acudiente.email' => ['nullable', 'email', 'max:120'],
            'acudiente.direccion' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function attributes(): array
    {
        return [
            'tipo_documento' => 'tipo de documento',
            'numero_documento' => 'número de documento',
            'fecha_nacimiento' => 'fecha de nacimiento',
            'genero' => 'género',
            'direccion' => 'dirección',
            'telefono' => 'teléfono',
            'acudiente.tipo_documento' => 'tipo de documento del acudiente',
            'acudiente.numero_documento' => 'número de documento del acudiente',
            'acudiente.nombres' => 'nombres del acudiente',
            'acudiente.apellidos' => 'apellidos del acudiente',
            'acudiente.parentesco' => 'parentesco',
            'acudiente.telefono' => 'teléfono del acudiente',
            'acudiente.email' => 'correo del acudiente',
            'acudiente.direccion' => 'dirección del acudiente',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'unique' => 'Ya existe un estudiante con ese :attribute.',
            'regex' => 'El :attribute solo puede tener letras y números.',
            'before' => 'La :attribute debe ser anterior a hoy.',
            'email' => 'El :attribute no es válido.',
            'max' => 'El :attribute no puede tener más de :max caracteres.',
            'in' => 'El valor de :attribute no es válido.',
            'date' => 'La :attribute no es una fecha válida.',
        ];
    }
}