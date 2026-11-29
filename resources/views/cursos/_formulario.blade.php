@if ($errors->any())
    <div class="alerta alerta-error">Revise los campos marcados en rojo.</div>
@endif

<div class="panel">
    <h3>Datos del curso</h3>
    <div class="rejilla">
        <div class="campo">
            <label for="grado">Grado</label>
            <select id="grado" name="grado" required>
                @foreach (\App\Http\Requests\CursoRequest::GRADOS as $grado)
                    <option value="{{ $grado }}" @selected(old('grado', $curso->grado) === $grado)>{{ $grado }}</option>
                @endforeach
            </select>
            @error('grado') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="grupo">Grupo</label>
            <input id="grupo" name="grupo" value="{{ old('grupo', $curso->grupo) }}" maxlength="5" placeholder="Ej. A" required>
            @error('grupo') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="jornada">Jornada</label>
            <select id="jornada" name="jornada" required>
                @foreach (\App\Http\Requests\CursoRequest::JORNADAS as $jornada)
                    <option value="{{ $jornada }}" @selected(old('jornada', $curso->jornada) === $jornada)>{{ ucfirst($jornada) }}</option>
                @endforeach
            </select>
            @error('jornada') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
            <label for="cupo">Cupo</label>
            <input type="number" id="cupo" name="cupo" min="1" max="60" value="{{ old('cupo', $curso->cupo) }}" required>
            @error('cupo') <span class="error">{{ $message }}</span> @enderror
        </div>
    </div>
</div>