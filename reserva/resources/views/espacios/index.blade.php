@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Lista de Espacios</h1>
        <a href="{{ route('espacios.create') }}" class="btn btn-primary">Crear Espacio</a>
    </div>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Espacio</th>
                <th>Capacidad</th>
                <th>Ubicación</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($espacios as $espacio)
                @php
                    // Verificar si el espacio tiene reservas
                    $tieneReservas = $espacio->reservas()->exists();
                @endphp

                <tr>
                    <td>{{ $espacio->id }}</td>
                    <td>{{ $espacio->nombre }}</td>
                    <td>{{ $espacio->capacidad }}</td>
                    <td>{{ $espacio->ubicacion }}</td>

                    <td class="d-flex gap-2">

                        {{-- BOTÓN EDITAR --}}
                        <a href="{{ route('espacios.edit', $espacio->id) }}" class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        {{-- BOTÓN ELIMINAR --}}
                        <form action="{{ route('espacios.destroy', $espacio->id) }}" method="POST"
                              onsubmit="return confirm('¿Seguro que deseas eliminar este espacio?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                    type="submit"
                                    {{ $tieneReservas ? 'disabled' : '' }}>
                                Eliminar
                            </button>
                        </form>

                        {{-- Texto indicando que tiene reservas --}}
                        @if($tieneReservas)
                            <small class="text-danger d-block">Tiene reservas</small>
                        @endif

                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="5" class="text-center">No hay espacios registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
