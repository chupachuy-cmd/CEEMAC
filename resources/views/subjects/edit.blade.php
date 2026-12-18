@extends('layouts.app')

@section('title', 'Editar materia')

@section('content')
    <h1>Editar materia · {{ $subject->clave }}</h1>

    <div class="card">
        <form method="POST" action="{{ route('subjects.update', $subject) }}">
            @csrf
            @method('PUT')
            <div class="grid">
                <div class="field">
                    <label for="clave">Clave</label>
                    <input id="clave" name="clave" value="{{ old('clave', $subject->clave) }}" required>
                </div>
                <div class="field">
                    <label for="nombre">Nombre</label>
                    <input id="nombre" name="nombre" value="{{ old('nombre', $subject->nombre) }}" required>
                </div>
                <div class="field">
                    <label for="creditos">Créditos</label>
                    <input id="creditos" type="number" name="creditos" min="0" max="20"
                           value="{{ old('creditos', $subject->creditos) }}" required>
                </div>
            </div>
            <div class="field">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="2">{{ old('descripcion', $subject->descripcion) }}</textarea>
            </div>
            <div class="field">
                <label style="display:flex;align-items:center;gap:8px;font-weight:500;">
                    <input type="checkbox" name="activo" value="1" style="width:auto;"
                           @checked(old('activo', $subject->activo))>
                    Activa
                </label>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Guardar cambios</button>
                <a class="btn secondary" href="{{ route('subjects.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
