@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Equipos</h2>
    <a href="{{ route('equipos.create') }}" class="btn btn-primary">Nuevo Equipo</a>
</div>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>No. Serie</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Estado</th>
            <th>Ubicación</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($equipos as $equipo)
        <tr>
            <td>{{ $equipo->id_equipo }}</td>
            <td>{{ $equipo->tipo_equipo }}</td>
            <td>{{ $equipo->num_serie }}</td>
            <td>{{ $equipo->marca }}</td>
            <td>{{ $equipo->modelo }}</td>
            <td>{{ $equipo->estado }}</td>
            <td>{{ $equipo->ubicacion->nombre_area ?? 'Sin ubicación' }}</td>
            <td>
                <a href="{{ route('equipos.edit', $equipo->id_equipo) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST" style="display:inline">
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