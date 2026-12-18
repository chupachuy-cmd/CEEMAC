@extends('layouts.app')

@section('title', 'Periodos escolares')

@section('content')
    <h1>Periodos escolares</h1>

    <div class="card">
        <h2>Nuevo periodo</h2>
        <form method="POST" action="{{ route('periods.store') }}">
            @csrf
            <div class="grid">
                <div class="field">
                    <label for="codigo">Código</label>
                    <input id="codigo" name="codigo" value="{{ old('codigo') }}" placeholder="2026-A" required>
                </div>
                <div class="field">
                    <label for="nombre">Nombre</label>
                    <input id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ciclo 2026-A" required>
                </div>
                <div class="field">
                    <label for="fecha_inicio">Fecha de inicio</label>
                    <input id="fecha_inicio" type="date" name="fecha_inicio" value="{{ old('fecha_inicio') }}" required>
                </div>
                <div class="field">
                    <label for="fecha_fin">Fecha de fin</label>
                    <input id="fecha_fin" type="date" name="fecha_fin" value="{{ old('fecha_fin') }}" required>
                </div>
            </div>
            <div class="field">
                <label style="display:flex;align-items:center;gap:8px;font-weight:500;">
                    <input type="checkbox" name="activo" value="1" style="width:auto;" @checked(old('activo', true))>
                    Activo
                </label>
            </div>
            <button class="btn" type="submit">Crear periodo</button>
        </form>
    </div>

    <div class="card">
        <h2>Periodos registrados</h2>
        @if ($periods->isEmpty())
            <div class="empty">Sin periodos registrados.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($periods as $period)
                        <tr>
                            <td class="nowrap">{{ $period->codigo }}</td>
                            <td>{{ $period->nombre }}</td>
                            <td>{{ $period->fecha_inicio->format('d/m/Y') }}</td>
                            <td>{{ $period->fecha_fin->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge {{ $period->activo ? 'activo' : 'inactivo' }}">
                                    {{ $period->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="actions">
                                <a class="btn secondary small" href="{{ route('periods.edit', $period) }}">Editar</a>
                                <form method="POST" action="{{ route('periods.destroy', $period) }}"
                                      onsubmit="return confirm('¿Eliminar el periodo y sus grupos/cursos?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger small" type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
