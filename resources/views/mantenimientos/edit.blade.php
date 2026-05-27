@extends('layout')

@section('content')
<h2>Editar Mantenimiento</h2>
<form action="{{ route('mantenimientos.update', $mantenimiento->id_mantenimiento) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Equipo</label>
        <select name="id_equipo" class="form-control" required>
            <option value="">Seleccionar...</option>
            @foreach($equipos as $equipo)
            <option value="{{ $equipo->id_equipo }}" {{ $mantenimiento->id_equipo == $equipo->id_equipo ? 'selected' : '' }}>
                {{ $equipo->marca }} - {{ $equipo->modelo }} ({{ $equipo->num_serie }})
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Tipo de Mantenimiento</label>
        <select name="tipo_mantenimiento" class="form-control" required>
            <option value="">Seleccionar...</option>
            <option value="Preventivo" {{ $mantenimiento->tipo_mantenimiento == 'Preventivo' ? 'selected' : '' }}>Preventivo</option>
            <option value="Correctivo" {{ $mantenimiento->tipo_mantenimiento == 'Correctivo' ? 'selected' : '' }}>Correctivo</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Descripción de la Falla</label>
        <textarea name="descripcion_falla" class="form-control" rows="3" required>{{ $mantenimiento->descripcion_falla }}</textarea>
    </div>
    <div class="mb-3">
        <label>Acciones Realizadas</label>
        <textarea name="acciones_realizadas" class="form-control" rows="3" required>{{ $mantenimiento->acciones_realizadas }}</textarea>
    </div>
    <div class="mb-3">
        <label>Fecha de Mantenimiento</label>
        <input type="date" name="fecha_mantenimiento" class="form-control" value="{{ $mantenimiento->fecha_mantenimiento }}" required>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="{{ route('mantenimientos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection