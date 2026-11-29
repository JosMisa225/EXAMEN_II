@extends('layouts.app')

@section('contenido')
    <h1>Registrar Nuevo Equipo</h1>

    <form method="POST" action="{{ route('equipos.store') }}">
        @csrf

        <label for="codigo">Código (máximo 30 caracteres)</label>
        <input id="codigo" name="codigo" type="text" maxlength="30" value="{{ old('codigo') }}" required>

        <label for="nombre">Nombre del equipo</label>
        <input id="nombre" name="nombre" type="text" maxlength="100" value="{{ old('nombre') }}" required>

        <label for="marca">Marca</label>
        <input id="marca" name="marca" type="text" maxlength="80" value="{{ old('marca') }}" required>

        <label for="fecha_adquisicion">Fecha de adquisición</label>
        <input id="fecha_adquisicion" name="fecha_adquisicion" type="date" value="{{ old('fecha_adquisicion') }}" required>

        <label for="estado">Estado</label>
        <select id="estado" name="estado" required>
            <option value="">-- Seleccione un estado --</option>
            <option value="disponible" {{ old('estado') === 'disponible' ? 'selected' : '' }}>Disponible</option>
            <option value="asignado" {{ old('estado') === 'asignado' ? 'selected' : '' }}>Asignado</option>
            <option value="mantenimiento" {{ old('estado') === 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
        </select>

        <br><br>
        <button type="submit">Guardar equipo</button>
        <a href="{{ route('equipos.index') }}">Cancelar</a>
    </form>
@endsection