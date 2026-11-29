{{-- Campos compartidos por los formularios de registrar y editar --}}
@php($acudiente = $estudiante->acudiente)

@if ($errors->any())
    <div class="alerta alerta-error">Revise los campos marcados en rojo.</div>
@endif

<div class="panel">
    <h3>Datos del estudiante</h3>
    <div class="rejilla">
        <div class="campo">
            <label for="tipo_documento">Tipo de documento</label>
            <select id="tipo_documento" name="tipo_documento" required>
                @foreach (['RC' => 'Registro civil', 'TI' => 'Tarjeta de identidad', 'CC' => 'Cédula de ciudadanía', 'CE' => 'Cédula de extranjería', 'PA' => 'Pasaporte'] as $valor => $texto)
                    <option value="{{ $valor }}" @selected(old('tipo_documento', $estudiante->tipo_documento ?? 'TI') === $valor)>{{ $texto }}</option>
                @endforeach
            </select>
            @error('tipo_documento') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="numero_documento">Número de documento</label>
            <input id="numero_documento" name="numero_documento" value="{{ old('numero_documento', $estudiante->numero_documento) }}" required>
            @error('numero_documento') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="nombres">Nombres</label>
            <input id="nombres" name="nombres" value="{{ old('nombres', $estudiante->nombres) }}" required>
            @error('nombres') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="apellidos">Apellidos</label>
            <input id="apellidos" name="apellidos" value="{{ old('apellidos', $estudiante->apellidos) }}" required>
            @error('apellidos') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="fecha_nacimiento">Fecha de nacimiento</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $estudiante->fecha_nacimiento?->format('Y-m-d')) }}" required>
            @error('fecha_nacimiento') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="genero">Género</label>
            <select id="genero" name="genero" required>
                @foreach (['F' => 'Femenino', 'M' => 'Masculino', 'O' => 'Otro'] as $valor => $texto)
                    <option value="{{ $valor }}" @selected(old('genero', $estudiante->genero) === $valor)>{{ $texto }}</option>
                @endforeach
            </select>
            @error('genero') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="direccion">Dirección</label>
            <input id="direccion" name="direccion" value="{{ old('direccion', $estudiante->direccion) }}">
            @error('direccion') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="telefono">Teléfono</label>
            <input id="telefono" name="telefono" value="{{ old('telefono', $estudiante->telefono) }}">
            @error('telefono') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="eps">EPS</label>
            <input id="eps" name="eps" value="{{ old('eps', $estudiante->eps) }}">
            @error('eps') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo campo-ancho">
            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="3">{{ old('observaciones', $estudiante->observaciones) }}</textarea>
            @error('observaciones') <span class="error">{{ $message }}</span> @enderror
        </div>
    </div>
</div>

<div class="panel">
    <h3>Datos del acudiente</h3>
    <p style="margin-top:-8px;color:var(--gris-texto);font-size:14px">Si el acudiente ya está registrado (mismo documento), se reutiliza y se actualizan sus datos.</p>
    <div class="rejilla">
        <div class="campo">
            <label for="acudiente_tipo_documento">Tipo de documento</label>
            <select id="acudiente_tipo_documento" name="acudiente[tipo_documento]" required>
                @foreach (['CC' => 'Cédula de ciudadanía', 'CE' => 'Cédula de extranjería', 'PA' => 'Pasaporte', 'TI' => 'Tarjeta de identidad'] as $valor => $texto)
                    <option value="{{ $valor }}" @selected(old('acudiente.tipo_documento', $acudiente?->tipo_documento ?? 'CC') === $valor)>{{ $texto }}</option>
                @endforeach
            </select>
            @error('acudiente.tipo_documento') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="acudiente_numero_documento">Número de documento</label>
            <input id="acudiente_numero_documento" name="acudiente[numero_documento]" value="{{ old('acudiente.numero_documento', $acudiente?->numero_documento) }}" required>
            @error('acudiente.numero_documento') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="acudiente_nombres">Nombres</label>
            <input id="acudiente_nombres" name="acudiente[nombres]" value="{{ old('acudiente.nombres', $acudiente?->nombres) }}" required>
            @error('acudiente.nombres') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="acudiente_apellidos">Apellidos</label>
            <input id="acudiente_apellidos" name="acudiente[apellidos]" value="{{ old('acudiente.apellidos', $acudiente?->apellidos) }}" required>
            @error('acudiente.apellidos') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="acudiente_parentesco">Parentesco</label>
            <input id="acudiente_parentesco" name="acudiente[parentesco]" list="parentescos" value="{{ old('acudiente.parentesco', $acudiente?->parentesco) }}" required>
            <datalist id="parentescos">
                <option value="Madre"><option value="Padre"><option value="Abuelo(a)"><option value="Tío(a)"><option value="Hermano(a)"><option value="Otro">
            </datalist>
            @error('acudiente.parentesco') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="acudiente_telefono">Teléfono</label>
            <input id="acudiente_telefono" name="acudiente[telefono]" value="{{ old('acudiente.telefono', $acudiente?->telefono) }}" required>
            @error('acudiente.telefono') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="acudiente_email">Correo</label>
            <input type="email" id="acudiente_email" name="acudiente[email]" value="{{ old('acudiente.email', $acudiente?->email) }}">
            @error('acudiente.email') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="acudiente_direccion">Dirección</label>
            <input id="acudiente_direccion" name="acudiente[direccion]" value="{{ old('acudiente.direccion', $acudiente?->direccion) }}">
            @error('acudiente.direccion') <span class="error">{{ $message }}</span> @enderror
        </div>
    </div>
</div>