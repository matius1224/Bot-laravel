@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Lista de ciudadanos</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Documento</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($citizens as $c)
            <tr>
                <td>{{ $c->nombre_completo }}</td>
                <td>{{ $c->documento_pasaporte }}</td>
                <td>{{ $c->correo }}</td>
                <td>{{ $c->telefono }}</td>
                <td>
                    <a href="{{ route('citizens.agendar', $c) }}" class="btn btn-primary">
                        Agendar cita
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
