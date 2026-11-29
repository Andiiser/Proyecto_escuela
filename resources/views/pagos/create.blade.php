@extends('layouts.app')

@section('titulo', 'Registrar pago')

@section('contenido')
    <div class="encabezado">
        <div class="persona">
            <div class="avatar">{{ mb_substr($matricula->estudiante->nombres, 0, 1) }}{{ mb_substr($matricula->estudiante->apellidos, 0, 1) }}</div>
            <div>
                <h2>Registrar pago</h2>
                <p class="subtitulo">{{ $matricula->estudiante->nombre_completo }} · {{ $matricula->curso->nombre }} · {{ $matricula->anio_lectivo }}</p>
            </div>
        </div>
        <a href="{{ route('matriculas.show', $matricula) }}" class="btn btn-secundario"><span class="material-symbols-outlined">arrow_back</span> Volver</a>
    </div>

    <div class="panel">
        <h3>Estado de cuenta</h3>
        @include('pagos._estado_cuenta')
    </div>

    @if ($errors->any())
        <div class="alerta alerta-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('pagos.store') }}">
        @csrf
        <input type="hidden" name="matricula_id" value="{{ $matricula->id }}">
        <div class="panel">
            <h3>Datos del pago</h3>
            <div class="rejilla">
                <div class="campo">
                    <label for="concepto">Concepto</label>
                    <select id="concepto" name="concepto" required>
                        <option value="pension" @selected(old('concepto', 'pension') === 'pension')>Pensión</option>
                        <option value="matricula" @selected(old('concepto') === 'matricula')>Matrícula</option>
                        <option value="otro" @selected(old('concepto') === 'otro')>Otro</option>
                    </select>
                    @error('concepto') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="campo">
                    <label for="periodo">Mes (pensión) o descripción (otro)</label>
                    <input id="periodo" name="periodo" list="meses" value="{{ old('periodo', $cuenta['meses_pendientes'][0] ?? '') }}">
                    <datalist id="meses">
                        @foreach ($cuenta['meses_pendientes'] as $mes)
                            <option value="{{ $mes }}">
                        @endforeach
                    </datalist>
                    @error('periodo') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="campo">
                    <label for="valor">Valor</label>
                    <input type="number" id="valor" name="valor" min="1000" step="100" value="{{ old('valor', config('colegio.valor_pension')) }}" required>
                    @error('valor') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="campo">
                    <label for="fecha_pago">Fecha de pago</label>
                    <input type="date" id="fecha_pago" name="fecha_pago" value="{{ old('fecha_pago', now()->format('Y-m-d')) }}" required>
                    @error('fecha_pago') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="campo">
                    <label for="metodo_pago">Método de pago</label>
                    <select id="metodo_pago" name="metodo_pago" required>
                        @foreach (['efectivo' => 'Efectivo', 'transferencia' => 'Transferencia', 'tarjeta' => 'Tarjeta'] as $valor => $texto)
                            <option value="{{ $valor }}" @selected(old('metodo_pago', 'efectivo') === $valor)>{{ $texto }}</option>
                        @endforeach
                    </select>
                    @error('metodo_pago') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="campo">
                    <label for="referencia">Referencia (transferencia o tarjeta)</label>
                    <input id="referencia" name="referencia" value="{{ old('referencia') }}">
                    @error('referencia') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="campo campo-ancho">
                    <label for="notas">Notas</label>
                    <textarea id="notas" name="notas" rows="2">{{ old('notas') }}</textarea>
                    @error('notas') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>
        <div class="pie-formulario">
            <a href="{{ route('matriculas.show', $matricula) }}" class="btn btn-secundario">Cancelar</a>
            <button type="submit" class="btn btn-primario"><span class="material-symbols-outlined">payments</span> Registrar pago</button>
        </div>
    </form>

    <script>
        // Sugiere el valor según el concepto elegido.
        document.getElementById('concepto').addEventListener('change', function () {
            const valores = { matricula: {{ config('colegio.valor_matricula') }}, pension: {{ config('colegio.valor_pension') }} };
            if (valores[this.value]) document.getElementById('valor').value = valores[this.value];
            document.getElementById('periodo').value = this.value === 'pension' ? @json($cuenta['meses_pendientes'][0] ?? '') : '';
        });
    </script>
@endsection