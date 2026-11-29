@extends('layouts.app')

@section('contenido')
    <h1>Equipos Informáticos Registrados</h1>
    <p><a href="{{ route('equipos.create') }}">+ Registrar nuevo equipo</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Nombre</th>
                <th>Marca</th>
                <th>Fecha de adquisición</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->id }}</td>
                    <td>{{ $equipo->codigo }}</td>
                    <td>{{ $equipo->nombre }}</td>
                    <td>{{ $equipo->marca }}</td>
                    <td>{{ $equipo->fecha_adquisicion->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($equipo->estado) }}</td>
                    <td class="acciones">
                        <a href="{{ route('equipos.edit', $equipo->id) }}"><button type="button">Editar</button></a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay equipos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection