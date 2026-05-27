@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Ubicaciones</h2>
    <a href="{{ route('ubicaciones.create') }}" class="btn btn-primary">Nueva Ubicación</a>
</div>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Área</th>
            <th>Capacidad</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ubicaciones as $ubicacion)
        <tr>
            <td>{{ $ubicacion->id_ubicacion }}</td>
            <td>{{ $ubicacion->nombre_area }}</td>
            <td>{{ $ubicacion->capacidad }}</td>
            <td>
                <a href="{{ route('ubicaciones.edit', $ubicacion->id_ubicacion) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('ubicaciones.destroy', $ubicacion->id_ubicacion) }}" method="POST" style="display:inline">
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