<div style="margin-bottom: 10px;">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="{{ old('nombre', $espacio->nombre ?? '') }}" required>
</div>

<div style="margin-bottom: 10px;">
    <label>Tipo:</label><br>
    <input type="text" name="tipo" value="{{ old('tipo', $espacio->tipo ?? '') }}" required>
</div>

<div style="margin-bottom: 10px;">
    <label>Capacidad:</label><br>
    <input type="number" name="capacidad" value="{{ old('capacidad', $espacio->capacidad ?? '') }}" required min="1">
</div>

<div style="margin-bottom: 10px;">
    <label>Ubicación:</label><br>
    <input type="text" name="ubicacion" value="{{ old('ubicacion', $espacio->ubicacion ?? '') }}" required>
</div>
