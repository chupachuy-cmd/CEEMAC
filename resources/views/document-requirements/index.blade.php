@extends('layouts.app')

@section('title', 'Documentos requeridos')

@section('content')
    <h1>Documentos requeridos</h1>

    <div class="card">
        <h2>Nuevo documento requerido</h2>
        <form method="POST" action="{{ route('document-requirements.store') }}">
            @csrf
            <div class="field">
                <label for="nombre">Nombre del documento</label>
                <input id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Acta de nacimiento" required>
            </div>
            <div class="field">
                <label for="descripcion">Descripción o indicaciones</label>
                <textarea id="descripcion" name="descripcion" rows="2"
                          placeholder="Indica al alumno qué debe entregar o cómo debe ser el archivo.">{{ old('descripcion') }}</textarea>
            </div>
            <div class="grid">
                <div class="field">
                    <label style="display:flex;align-items:center;gap:8px;font-weight:500;">
                        <input type="checkbox" name="obligatorio" value="1" style="width:auto;"
                               @checked(old('obligatorio', true))>
                        Obligatorio
                    </label>
                </div>
                <div class="field">
                    <label style="display:flex;align-items:center;gap:8px;font-weight:500;">
                        <input type="checkbox" name="activo" value="1" style="width:auto;"
                               @checked(old('activo', true))>
                        Activo (visible para los alumnos)
                    </label>
                </div>
            </div>
            <button class="btn" type="submit">Crear documento requerido</button>
        </form>
    </div>

    <div class="card">
        <h2>Documentos configurados</h2>
        @if ($requirements->isEmpty())
            <div class="empty">Sin documentos requeridos registrados.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Obligatorio</th>
                        <th>Estado</th>
                        <th>Archivos</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requirements as $requirement)
                        <tr>
                            <td>{{ $requirement->nombre }}</td>
                            <td>{{ $requirement->descripcion ?: '—' }}</td>
                            <td>
                                <span class="badge {{ $requirement->obligatorio ? 'pendiente' : 'entregado' }}">
                                    {{ $requirement->obligatorio ? 'Obligatorio' : 'Opcional' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $requirement->activo ? 'activo' : 'inactivo' }}">
                                    {{ $requirement->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>{{ $requirement->documents_count }}</td>
                            <td class="actions">
                                <a class="btn secondary small"
                                   href="{{ route('document-requirements.edit', $requirement) }}">Editar</a>
                                <form method="POST"
                                      action="{{ route('document-requirements.destroy', $requirement) }}"
                                      onsubmit="return confirm('¿Eliminar el documento requerido?');">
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
