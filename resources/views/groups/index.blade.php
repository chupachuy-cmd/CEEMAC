@extends('layouts.app')

@section('title', 'Grupos')

@section('content')
    <h1>Grupos</h1>

    <div class="card">
        <h2>Nuevo grupo</h2>
        <form method="POST" action="{{ route('groups.store') }}">
            @csrf
            <div class="grid">
                <div class="field">
                    <label for="school_period_id">Periodo</label>
                    <select id="school_period_id" name="school_period_id" required>
                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}" @selected((int) old('school_period_id') === $period->id)>
                                {{ $period->nombre }} ({{ $period->codigo }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="nombre">Nombre del grupo</label>
                    <input id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="A" required>
                </div>
                <div class="field">
                    <label for="capacidad">Capacidad</label>
                    <input id="capacidad" type="number" name="capacidad" min="1" max="999" value="{{ old('capacidad') }}">
                </div>
            </div>
            <button class="btn" type="submit">Crear grupo</button>
        </form>
    </div>

    <div class="card">
        <h2>Grupos registrados</h2>
        @if ($groups->isEmpty())
            <div class="empty">Sin grupos registrados.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Grupo</th>
                        <th>Periodo</th>
                        <th>Capacidad</th>
                        <th>Cursos</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($groups as $group)
                        <tr>
                            <td>{{ $group->nombre }}</td>
                            <td>{{ $group->period->nombre }}</td>
                            <td>{{ $group->capacidad ?? '—' }}</td>
                            <td>{{ $group->courses_count }}</td>
                            <td class="actions">
                                <a class="btn secondary small" href="{{ route('groups.edit', $group) }}">Editar</a>
                                <form method="POST" action="{{ route('groups.destroy', $group) }}"
                                      onsubmit="return confirm('¿Eliminar el grupo y sus cursos?');">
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
