@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Mantenimientos</h2>
    <a href="{{ route('mantenimientos.create') }}" class="btn btn-primary">Nuevo Mantenimiento</a>
</div>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Equipo</th>
            <th>Tipo</th>
            <th>Descripción</th>
            <th>Acciones Realizadas</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($mantenimientos as $mantenimiento)
        <tr>
            <td>{{ $mantenimiento->id_mantenimiento }}</td>
            <td>{{ $mantenimiento->equipo->marca ?? 'Sin equipo' }} - {{ $mantenimiento->equipo->modelo ?? '' }}</td>
            <td>{{ $mantenimiento->tipo_mantenimiento }}</td>
            <td>{{ $mantenimiento->descripcion_falla }}</td>
            <td>{{ $mantenimiento->acciones_realizadas }}</td>
            <td>{{ $mantenimiento->fecha_mantenimiento }}</td>
            <td>
                <a href="{{ route('mantenimientos.edit', $mantenimiento->id_mantenimiento) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('mantenimientos.destroy', $mantenimiento->id_mantenimiento) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection