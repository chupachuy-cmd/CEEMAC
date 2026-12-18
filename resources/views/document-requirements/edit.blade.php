@extends('layouts.app')

@section('title', 'Editar documento requerido')

@section('content')
    <h1>Editar documento requerido</h1>

    <div class="card">
        <form method="POST" action="{{ route('document-requirements.update', $requirement) }}">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="nombre">Nombre del documento</label>
                <input id="nombre" name="nombre" value="{{ old('nombre', $requirement->nombre) }}" required>
            </div>
            <div class="field">
                <label for="descripcion">Descripción o indicaciones</label>
                <textarea id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $requirement->descripcion) }}</textarea>
            </div>
            <div class="grid">
                <div class="field">
                    <label style="display:flex;align-items:center;gap:8px;font-weight:500;">
                        <input type="checkbox" name="obligatorio" value="1" style="width:auto;"
                               @checked(old('obligatorio', $requirement->obligatorio))>
                        Obligatorio
                    </label>
                </div>
                <div class="field">
                    <label style="display:flex;align-items:center;gap:8px;font-weight:500;">
                        <input type="checkbox" name="activo" value="1" style="width:auto;"
                               @checked(old('activo', $requirement->activo))>
                        Activo (visible para los alumnos)
                    </label>
                </div>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Guardar cambios</button>
                <a class="btn secondary" href="{{ route('document-requirements.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
