@extends('layouts.app')

@section('title', 'Lista de Estudiantes')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Lista de Estudiantes</h2>

    <a href="{{ route('estudiantes.create') }}" class="btn btn-success mb-3">Agregar Estudiante</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Edad</th>
                <th>Grado Estudiantil</th>
                <th>Teléfono</th>
                <th>Foto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estudiantes as $est)
            <tr>
                <td>{{ $est->id }}</td>
                <td>{{ $est->nombre }}</td>
                <td>{{ $est->apellido }}</td>
                <td>{{ $est->edad }}</td>
                <td>{{ $est->grado }}</td>
                <td>{{ $est->telefono }}</td>
                <td>
                    @if($est->foto)
                        <img src="{{ asset('storage/'.$est->foto) }}" width="80" class="rounded">
                    @else
                        <span>No hay foto</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('estudiantes.edit', $est->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('estudiantes.destroy', $est->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar estudiante?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
