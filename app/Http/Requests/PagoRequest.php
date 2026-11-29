<?php

namespace App\Http\Requests;

use App\Models\Matricula;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validación y reglas de negocio para registrar un pago.
 *
 * Reglas:
 *  - Solo se reciben pagos de matrículas activas.
 *  - La matrícula se paga una sola vez por año y no puede superar su valor.
 *  - Cada mes de pensión se paga una sola vez y el valor no supera la mensualidad.
 *  - Transferencia y tarjeta exigen número de referencia.
 */
class PagoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // El permiso lo controla el middleware de rol en la ruta.
    }

    public function rules(): array
    {
        return [
            'matricula_id' => ['required', 'integer', 'exists:matriculas,id'],
            'concepto' => ['required', Rule::in(['matricula', 'pension', 'otro'])],
            'periodo' => ['nullable', 'string', 'max:30',
                Rule::requiredIf(fn () => in_array($this->input('concepto'), ['pension', 'otro'], true)),
                Rule::when($this->input('concepto') === 'pension', [Rule::in(config('colegio.meses_pension'))])],
            'valor' => ['required', 'numeric', 'min:1000', 'max:99999999'],
            'fecha_pago' => ['required', 'date', 'before_or_equal:today'],
            'metodo_pago' => ['required', Rule::in(['efectivo', 'transferencia', 'tarjeta'])],
            'referencia' => ['nullable', 'string', 'max:50', 'required_unless:metodo_pago,efectivo'],
            'notas' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $matricula = Matricula::with('pagos')->find($this->input('matricula_id'));
                $valor = (float) $this->input('valor');

                if ($matricula->estado !== 'activa') {
                    $validator->errors()->add('matricula_id', 'Solo se pueden registrar pagos de matrículas activas.');

                    return;
                }

                if ($this->input('concepto') === 'matricula') {
                    $pagado = (float) $matricula->pagos->where('concepto', 'matricula')->sum('valor');
                    $pendiente = (float) config('colegio.valor_matricula') - $pagado;

                    if ($pendiente <= 0) {
                        $validator->errors()->add('concepto', 'La matrícula de este año ya está pagada.');
                    } elseif ($valor > $pendiente) {
                        $validator->errors()->add('valor', 'El valor supera lo pendiente de la matrícula ($'.number_format($pendiente, 0, ',', '.').').');
                    }
                }

                if ($this->input('concepto') === 'pension') {
                    if ($matricula->pagos->where('concepto', 'pension')->contains('periodo', $this->input('periodo'))) {
                        $validator->errors()->add('periodo', "La pensión de {$this->input('periodo')} ya fue pagada.");
                    }

                    if ($valor > (float) config('colegio.valor_pension')) {
                        $validator->errors()->add('valor', 'El valor supera la mensualidad ($'.number_format(config('colegio.valor_pension'), 0, ',', '.').').');
                    }
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'periodo.required' => 'Indique el mes (pensión) o la descripción del pago (otro).',
            'periodo.in' => 'Seleccione un mes de pensión válido.',
            'referencia.required_unless' => 'La referencia es obligatoria para transferencias y pagos con tarjeta.',
            'valor.min' => 'El valor mínimo es $1.000.',
            'valor.numeric' => 'El valor debe ser un número.',
            'fecha_pago.before_or_equal' => 'La fecha de pago no puede ser futura.',
            'in' => 'El valor de :attribute no es válido.',
            'exists' => 'La :attribute seleccionada no existe.',
        ];
    }

    public function attributes(): array
    {
        return [
            'matricula_id' => 'matrícula',
            'metodo_pago' => 'método de pago',
            'fecha_pago' => 'fecha de pago',
        ];
    }
}