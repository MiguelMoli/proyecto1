<div class="mb-3">
    <label for="espacio_id" class="form-label">Espacio</label>
    <select name="espacio_id" id="espacio_id" class="form-control" required>
        <option value="">Seleccione un espacio</option>

        @foreach($espacios as $e)
            <option value="{{ $e->id }}"
                {{ old('espacio_id', $reserva->espacio_id ?? '') == $e->id ? 'selected' : '' }}>
                {{ $e->nombre }} ({{ $e->ubicacion }})
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Solicitante</label>
    <input type="text" name="solicitante"
           class="form-control"
           value="{{ old('solicitante', $reserva->solicitante ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Fecha</label>
    <input type="date" name="fecha"
           class="form-control"
           value="{{ old('fecha', $reserva->fecha ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Hora Inicio</label>
    <input type="time" name="hora_inicio"
           class="form-control"
           value="{{ old('hora_inicio', isset($reserva) ? \Carbon\Carbon::parse($reserva->hora_inicio)->format('H:i') : '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Hora Fin</label>
    <input type="time" name="hora_fin"
           class="form-control"
           value="{{ old('hora_fin', isset($reserva) ? \Carbon\Carbon::parse($reserva->hora_fin)->format('H:i') : '') }}"
           required>
</div>


<div class="mb-3">
    <label class="form-label">Motivo</label>
    <textarea name="motivo" class="form-control" rows="3">{{ old('motivo', $reserva->motivo ?? '') }}</textarea>
</div>

<button type="submit" class="btn btn-primary">
    Guardar
</button>
<a href="{{ route('reservas.index') }}" class="btn btn-secondary">Cancelar</a>
