@extends('layouts.app')

@section('title', 'Editar Estudiante')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">
        <h4>Editar Estudiante</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('estudiantes.update', $estudiante->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" value="{{ $estudiante->nombre }}" required>
            </div>

            <div class="mb-3">
                <label>Apellido</label>
                <input type="text" name="apellido" class="form-control" value="{{ $estudiante->apellido }}" required>
            </div>

            <div class="mb-3">
                <label>Edad</label>
                <input type="number" name="edad" class="form-control" value="{{ $estudiante->edad }}" required>
            </div>

            <div class="mb-3">
                <label>Grado Estudiantil</label>
                <input type="text" name="grado" class="form-control" value="{{ $estudiante->gradoestudiantil }}" required>
            </div>

            <div class="mb-3">
                <label>Teléfono</label>
                <input type="text" name="telefono" class="form-control" value="{{ $estudiante->telefono }}" required>
            </div>

            <div class="mb-3">
                <label>Foto</label><br>
                @if($estudiante->foto)
                    <img src="{{ asset('storage/'.$estudiante->foto) }}" width="80" class="mb-2 rounded">
                @endif
                <input type="file" name="foto" class="form-control">
            </div>

            <button type="submit" class="btn btn-warning">Actualizar</button>
            <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
