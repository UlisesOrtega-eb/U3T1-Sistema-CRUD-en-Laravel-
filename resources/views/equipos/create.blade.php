@extends('layout')

@section('content')
<h2>Nuevo Equipo</h2>
<form action="{{ route('equipos.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Tipo de Equipo</label>
        <select name="tipo_equipo" class="form-control" required>
            <option value="">Seleccionar...</option>
            <option value="CPU">CPU</option>
            <option value="Laptop">Laptop</option>
            <option value="Monitor">Monitor</option>
            <option value="Impresora">Impresora</option>
            <option value="Periférico">Periférico</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Número de Serie</label>
        <input type="text" name="num_serie" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Marca</label>
        <input type="text" name="marca" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Modelo</label>
        <input type="text" name="modelo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Características</label>
        <textarea name="caracteristicas" class="form-control" rows="3" required></textarea>
    </div>
    <div class="mb-3">
        <label>Estado</label>
        <select name="estado" class="form-control" required>
            <option value="">Seleccionar...</option>
            <option value="Disponible">Disponible</option>
            <option value="En uso">En uso</option>
            <option value="En mantenimiento">En mantenimiento</option>
            <option value="Dado de baja">Dado de baja</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Ubicación</label>
        <select name="ubicacion_id" class="form-control" required>
            <option value="">Seleccionar...</option>
            @foreach($ubicaciones as $ubicacion)
            <option value="{{ $ubicacion->id_ubicacion }}">{{ $ubicacion->nombre_area }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection