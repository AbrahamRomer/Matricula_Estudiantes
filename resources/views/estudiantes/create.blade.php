@extends('layouts.app')

@section('title', 'Registrar Estudiante')

@section('content')
<h2>Registrar Nuevo Estudiante</h2>

<form action="{{ route('estudiantes.store') }}" method="POST" enctype="multipart/form-data" class="p-4 border rounded bg-white shadow-sm">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Apellido</label>
        <input type="text" name="apellido" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Edad</label>
        <input type="number" name="edad" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Grado Estudiantil</label>
        <input type="text" name="grado" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Foto</label>
        <input type="file" name="foto" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
