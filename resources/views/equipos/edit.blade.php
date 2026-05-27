@extends('layout')

@section('content')
<h2>Editar Equipo</h2>
<form action="{{ route('equipos.update', $equipo->id_equipo) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Tipo de Equipo</label>
        <select name="tipo_equipo" class="form-control" required>
            <option value="">Seleccionar...</option>
            <option value="CPU" {{ $equipo->tipo_equipo == 'CPU' ? 'selected' : '' }}>CPU</option>
            <option value="Laptop" {{ $equipo->tipo_equipo == 'Laptop' ? 'selected' : '' }}>Laptop</option>
            <option value="Monitor" {{ $equipo->tipo_equipo == 'Monitor' ? 'selected' : '' }}>Monitor</option>
            <option value="Impresora" {{ $equipo->tipo_equipo == 'Impresora' ? 'selected' : '' }}>Impresora</option>
            <option value="Periférico" {{ $equipo->tipo_equipo == 'Periférico' ? 'selected' : '' }}>Periférico</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Número de Serie</label>
        <input type="text" name="num_serie" class="form-control" value="{{ $equipo->num_serie }}" required>
    </div>
    <div class="mb-3">
        <label>Marca</label>
        <input type="text" name="marca" class="form-control" value="{{ $equipo->marca }}" required>
    </div>
    <div class="mb-3">
        <label>Modelo</label>
        <input type="text" name="modelo" class="form-control" value="{{ $equipo->modelo }}" required>
    </div>
    <div class="mb-3">
        <label>Características</label>
        <textarea name="caracteristicas" class="form-control" rows="3" required>{{ $equipo->caracteristicas }}</textarea>
    </div>
    <div class="mb-3">
        <label>Estado</label>
        <select name="estado" class="form-control" required>
            <option value="">Seleccionar...</option>
            <option value="Disponible" {{ $equipo->estado == 'Disponible' ? 'selected' : '' }}>Disponible</option>
            <option value="En uso" {{ $equipo->estado == 'En uso' ? 'selected' : '' }}>En uso</option>
            <option value="En mantenimiento" {{ $equipo->estado == 'En mantenimiento' ? 'selected' : '' }}>En mantenimiento</option>
            <option value="Dado de baja" {{ $equipo->estado == 'Dado de baja' ? 'selected' : '' }}>Dado de baja</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Ubicación</label>
        <select name="ubicacion_id" class="form-control" required>
            <option value="">Seleccionar...</option>
            @foreach($ubicaciones as $ubicacion)
            <option value="{{ $ubicacion->id_ubicacion }}" {{ $equipo->ubicacion_id == $ubicacion->id_ubicacion ? 'selected' : '' }}>
                {{ $ubicacion->nombre_area }}
            </option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection