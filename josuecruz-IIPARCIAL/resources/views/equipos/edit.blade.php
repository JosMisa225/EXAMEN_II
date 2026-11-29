@extends('layouts.app')

@section('contenido')
    <h1>Editar Equipo #{{ $equipo->id }}</h1>

    <form method="POST" action="{{ route('equipos.update', $equipo->id) }}">
        @csrf
        @method('PUT')

        <label for="codigo">Código (máximo 30 caracteres)</label>
        <input id="codigo" name="codigo" type="text" maxlength="30" value="{{ old('codigo', $equipo->codigo) }}" required>

        <label for="nombre">Nombre del equipo</label>
        <input id="nombre" name="nombre" type="text" maxlength="100" value="{{ old('nombre', $equipo->nombre) }}" required>

        <label for="marca">Marca</label>
        <input id="marca" name="marca" type="text" maxlength="80" value="{{ old('marca', $equipo->marca) }}" required>

        <label for="fecha_adquisicion">Fecha de adquisición</label>
        <input id="fecha_adquisicion" name="fecha_adquisicion" type="date" value="{{ old('fecha_adquisicion', $equipo->fecha_adquisicion->format('Y-m-d')) }}" required>

        <label for="estado">Estado</label>
        <select id="estado" name="estado" required>
            <option value="disponible" {{ old('estado', $equipo->estado) === 'disponible' ? 'selected' : '' }}>Disponible</option>
            <option value="asignado" {{ old('estado', $equipo->estado) === 'asignado' ? 'selected' : '' }}>Asignado</option>
            <option value="mantenimiento" {{ old('estado', $equipo->estado) === 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
        </select>

        <br><br>
        <button type="submit">Actualizar equipo</button>
        <a href="{{ route('equipos.index') }}">Cancelar</a>
    </form>
@endsection