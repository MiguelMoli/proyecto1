@extends('layouts.app')

@section('content')
<div class="container">

    <h1>Editar Espacio</h1>

    {{-- FORMULARIO GUARDAR --}}
    <form action="{{ route('espacios.update', $espacio->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nombre:</label>
            <input type="text" name="nombre" class="form-control"
                   value="{{ $espacio->nombre }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo:</label>
            <input type="text" name="tipo" class="form-control"
                   value="{{ $espacio->tipo }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Capacidad:</label>
            <input type="number" name="capacidad" class="form-control"
                   value="{{ $espacio->capacidad }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ubicación:</label>
            <input type="text" name="ubicacion" class="form-control"
                   value="{{ $espacio->ubicacion }}" required>
        </div>

        <button type="submit" class="btn btn-success">
            Guardar Cambios
        </button>
    </form>
    {{-- FIN FORM GUARDAR --}}

    <div class="d-flex gap-3 mt-3">

        {{-- FORM ELIMINAR, SOLO SI NO TIENE RESERVAS --}}
        @if(!$tieneReservas)
            <form action="{{ route('espacios.destroy', $espacio->id) }}" method="POST"
                  onsubmit="return confirm('¿Seguro que deseas eliminar este espacio?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    Eliminar Espacio
                </button>
            </form>
        @else
            <button class="btn btn-secondary" disabled>
                No se puede eliminar (tiene reservas)
            </button>
        @endif

        <a href="{{ route('espacios.index') }}" class="btn btn-outline-dark">
            Volver
        </a>

    </div>

</div>
@endsection
