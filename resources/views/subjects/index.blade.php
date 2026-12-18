@extends('layouts.app')

@section('title', 'Materias')

@section('content')
    <h1>Materias</h1>

    <div class="card">
        <h2>Nueva materia</h2>
        <form method="POST" action="{{ route('subjects.store') }}">
            @csrf
            <div class="grid">
                <div class="field">
                    <label for="clave">Clave</label>
                    <input id="clave" name="clave" value="{{ old('clave') }}" placeholder="MAT-01" required>
                </div>
                <div class="field">
                    <label for="nombre">Nombre</label>
                    <input id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                </div>
                <div class="field">
                    <label for="creditos">Créditos</label>
                    <input id="creditos" type="number" name="creditos" min="0" max="20" value="{{ old('creditos', 0) }}" required>
                </div>
            </div>
            <div class="field">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="2">{{ old('descripcion') }}</textarea>
            </div>
            <div class="field">
                <label style="display:flex;align-items:center;gap:8px;font-weight:500;">
                    <input type="checkbox" name="activo" value="1" style="width:auto;" @checked(old('activo', true))>
                    Activa
                </label>
            </div>
            <button class="btn" type="submit">Crear materia</button>
        </form>
    </div>

    <div class="card">
        <h2>Materias registradas</h2>
        @if ($subjects->isEmpty())
            <div class="empty">Sin materias registradas.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Clave</th>
                        <th>Nombre</th>
                        <th>Créditos</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subjects as $subject)
                        <tr>
                            <td class="nowrap">{{ $subject->clave }}</td>
                            <td>{{ $subject->nombre }}</td>
                            <td>{{ $subject->creditos }}</td>
                            <td>
                                <span class="badge {{ $subject->activo ? 'activo' : 'inactivo' }}">
                                    {{ $subject->activo ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td class="actions">
                                <a class="btn secondary small" href="{{ route('subjects.edit', $subject) }}">Editar</a>
                                <form method="POST" action="{{ route('subjects.destroy', $subject) }}"
                                      onsubmit="return confirm('¿Eliminar la materia?');">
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
