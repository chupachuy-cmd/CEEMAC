@extends('layouts.app')

@section('title', 'Editar grupo')

@section('content')
    <h1>Editar grupo · {{ $group->nombre }}</h1>

    <div class="card">
        <form method="POST" action="{{ route('groups.update', $group) }}">
            @csrf
            @method('PUT')
            <div class="grid">
                <div class="field">
                    <label for="school_period_id">Periodo</label>
                    <select id="school_period_id" name="school_period_id" required>
                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}"
                                    @selected((int) old('school_period_id', $group->school_period_id) === $period->id)>
                                {{ $period->nombre }} ({{ $period->codigo }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="nombre">Nombre del grupo</label>
                    <input id="nombre" name="nombre" value="{{ old('nombre', $group->nombre) }}" required>
                </div>
                <div class="field">
                    <label for="capacidad">Capacidad</label>
                    <input id="capacidad" type="number" name="capacidad" min="1" max="999"
                           value="{{ old('capacidad', $group->capacidad) }}">
                </div>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Guardar cambios</button>
                <a class="btn secondary" href="{{ route('groups.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
