@extends('layout')

@section('content')
<h2>Nuevo Mantenimiento</h2>
<form action="{{ route('mantenimientos.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Equipo</label>
        <select name="id_equipo" class="form-control" required>
            <option value="">Seleccionar...</option>
            @foreach($equipos as $equipo)
            <option value="{{ $equipo->id_equipo }}">{{ $equipo->marca }} - {{ $equipo->modelo }} ({{ $equipo->num_serie }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Tipo de Mantenimiento</label>
        <select name="tipo_mantenimiento" class="form-control" required>
            <option value="">Seleccionar...</option>
            <option value="Preventivo">Preventivo</option>
            <option value="Correctivo">Correctivo</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Descripción de la Falla</label>
        <textarea name="descripcion_falla" class="form-control" rows="3" required></textarea>
    </div>
    <div class="mb-3">
        <label>Acciones Realizadas</label>
        <textarea name="acciones_realizadas" class="form-control" rows="3" required></textarea>
    </div>
    <div class="mb-3">
        <label>Fecha de Mantenimiento</label>
        <input type="date" name="fecha_mantenimiento" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="{{ route('mantenimientos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection