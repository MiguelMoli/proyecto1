@extends('layouts.app')

@section('content')
<div class="container">

    <h1>Crear Espacio</h1>

    <form action="{{ route('espacios.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre:</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo:</label>
            <input type="text" name="tipo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Capacidad:</label>
            <input type="number" name="capacidad" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ubicación:</label>
            <input type="text" name="ubicacion" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Guardar Espacio</button>
        <a href="{{ route('espacios.index') }}" class="btn btn-secondary">Volver</a>

    </form>

</div>
@endsection
