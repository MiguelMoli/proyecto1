@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Lista de Reservas</h1>
        <a href="{{ route('reservas.create') }}" class="btn btn-primary">Crear Reserva</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Espacio</th>
                <th>Solicitante</th>
                <th>Fecha</th>
                <th>Hora Inicio</th>
                <th>Hora Fin</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($reservas as $reserva)
                <tr>
                    <td>{{ $reserva->id }}</td>

                    <!-- Nombre del espacio usando la relación -->
                    <td>{{ $reserva->espacio->nombre }}</td>

                    <td>{{ $reserva->solicitante }}</td>
                    <td>{{ $reserva->fecha }}</td>
                    <td>{{ $reserva->hora_inicio }}</td>
                    <td>{{ $reserva->hora_fin }}</td>

                    <td class="d-flex gap-2">
                        <a href="{{ route('reservas.edit', $reserva->id) }}" class="btn btn-warning btn-sm">Editar</a>

                        <form action="{{ route('reservas.destroy', $reserva->id) }}" method="POST"
                              onsubmit="return confirm('¿Seguro que deseas eliminar esta reserva?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">No hay reservas registradas.</td></tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
