@extends('layouts.app')

@section('title', 'Editar periodo')

@section('content')
    <h1>Editar periodo · {{ $period->codigo }}</h1>

    <div class="card">
        <form method="POST" action="{{ route('periods.update', $period) }}">
            @csrf
            @method('PUT')
            <div class="grid">
                <div class="field">
                    <label for="codigo">Código</label>
                    <input id="codigo" name="codigo" value="{{ old('codigo', $period->codigo) }}" required>
                </div>
                <div class="field">
                    <label for="nombre">Nombre</label>
                    <input id="nombre" name="nombre" value="{{ old('nombre', $period->nombre) }}" required>
                </div>
                <div class="field">
                    <label for="fecha_inicio">Fecha de inicio</label>
                    <input id="fecha_inicio" type="date" name="fecha_inicio"
                           value="{{ old('fecha_inicio', $period->fecha_inicio->format('Y-m-d')) }}" required>
                </div>
                <div class="field">
                    <label for="fecha_fin">Fecha de fin</label>
                    <input id="fecha_fin" type="date" name="fecha_fin"
                           value="{{ old('fecha_fin', $period->fecha_fin->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="field">
                <label style="display:flex;align-items:center;gap:8px;font-weight:500;">
                    <input type="checkbox" name="activo" value="1" style="width:auto;"
                           @checked(old('activo', $period->activo))>
                    Activo
                </label>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Guardar cambios</button>
                <a class="btn secondary" href="{{ route('periods.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
