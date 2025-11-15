@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear Reserva</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reservas.store') }}" method="POST">
        @csrf
        @include('reservas.partials.form')
    </form>
</div>
@endsection
