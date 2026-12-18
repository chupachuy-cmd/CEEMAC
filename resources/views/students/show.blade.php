@extends('layouts.app')

@section('title', $student->nombreCompleto())

@section('content')
    <div class="actions" style="justify-content:space-between;margin-bottom:14px;">
        <div>
            <h1 style="margin-bottom:4px;">{{ $student->nombreCompleto() }}</h1>
            <div class="muted">
                Matrícula <strong>{{ $student->matricula }}</strong> ·
                <span class="badge {{ $student->estatus }}">{{ $student->estatus }}</span>
            </div>
        </div>
        <div class="actions">
            <a class="btn secondary" href="{{ route('history.show', $student) }}">Ver kardex</a>
            <a class="btn secondary" href="{{ route('history.pdf', $student) }}">Kardex PDF</a>
            @role('admin')
                <a class="btn secondary" href="{{ route('students.edit', $student) }}">Editar</a>
                <form method="POST" action="{{ route('students.destroy', $student) }}"
                      onsubmit="return confirm('¿Dar de baja a este alumno?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn danger" type="submit">Dar de baja</button>
                </form>
            @endrole
            <a class="btn secondary" href="{{ route('students.index') }}">Volver</a>
        </div>
    </div>

    <div class="two-col">
        <div class="card">
            <h2>Ficha del alumno</h2>
            <div class="grid">
                <div><span class="muted">Nombres</span><br>{{ $student->nombres }}</div>
                <div><span class="muted">Apellidos</span><br>{{ $student->apellidos }}</div>
                <div><span class="muted">Fecha de nacimiento</span><br>{{ $student->fecha_nacimiento?->format('d/m/Y') }}</div>
                <div><span class="muted">CURP</span><br>{{ $student->curp ?: '—' }}</div>
                <div><span class="muted">Teléfono</span><br>{{ $student->telefono ?: '—' }}</div>
                <div><span class="muted">Correo</span><br>{{ $student->email ?: '—' }}</div>
                <div><span class="muted">Dirección</span><br>{{ $student->direccion ?: '—' }}</div>
                <div><span class="muted">Cuenta vinculada</span><br>{{ $student->user?->email ?: 'Sin cuenta' }}</div>
                <div><span class="muted">Tutor</span><br>{{ $student->tutor_nombre }}</div>
                <div><span class="muted">Teléfono del tutor</span><br>{{ $student->tutor_telefono }}</div>
                <div><span class="muted">Correo del tutor</span><br>{{ $student->tutor_email ?: '—' }}</div>
                <div><span class="muted">Parentesco</span><br>{{ $student->tutor_parentesco ?: '—' }}</div>
            </div>
            <p style="margin-top:16px;">
                <span class="muted">Promedio general acumulado</span><br>
                <span class="stat">{{ $promedio !== null ? number_format($promedio, 2) : '—' }}</span>
            </p>
        </div>

        <div class="card">
            <h2>Documentos</h2>

            @if ($requirements->isEmpty())
                <div class="empty">Control Escolar aún no ha definido documentos requeridos.</div>
            @else
                @foreach ($requirements as $requirement)
                    @php $document = $documentsPorRequisito->get($requirement->id); @endphp
                    <div style="border:1px solid var(--line);border-radius:8px;padding:14px;margin-bottom:12px;">
                        <div class="actions" style="justify-content:space-between;align-items:flex-start;">
                            <div>
                                <strong>{{ $requirement->nombre }}</strong>
                                <span class="badge {{ $requirement->obligatorio ? 'pendiente' : 'entregado' }}">
                                    {{ $requirement->obligatorio ? 'Obligatorio' : 'Opcional' }}
                                </span>
                                @if ($requirement->descripcion)
                                    <div class="muted">{{ $requirement->descripcion }}</div>
                                @endif
                            </div>
                            <div>
                                @if ($document)
                                    <span class="badge {{ $document->estatus }}">{{ $document->estatus }}</span>
                                @else
                                    <span class="badge pendiente">Falta cargar</span>
                                @endif
                            </div>
                        </div>

                        @if ($document)
                            <div class="actions" style="margin-top:10px;">
                                <span class="muted">{{ $document->nombre_original }} · {{ $document->tamano_legible }}</span>
                                <a class="btn secondary small" target="_blank"
                                   href="{{ route('documents.view', $document) }}">Ver</a>
                                <a class="btn secondary small"
                                   href="{{ route('documents.download', $document) }}">Descargar</a>
                            </div>
                            @if ($document->validado_at)
                                <div class="muted">Validado el {{ $document->validado_at->format('d/m/Y') }}</div>
                            @endif
                            @if ($document->observaciones)
                                <div class="muted">{{ $document->observaciones }}</div>
                            @endif

                            @can('validate', $document)
                                <form method="POST" action="{{ route('documents.validate', $document) }}"
                                      style="margin-top:6px;" class="actions">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="observaciones" value="{{ $document->observaciones }}">
                                    <select name="estatus" style="width:auto;">
                                        @foreach (['pendiente', 'entregado', 'validado'] as $estatus)
                                            <option value="{{ $estatus }}" @selected($document->estatus === $estatus)>
                                                {{ ucfirst($estatus) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn small" type="submit">Actualizar estatus</button>
                                </form>
                            @endcan

                            @can('delete', $document)
                                <form method="POST" action="{{ route('documents.destroy', $document) }}"
                                      style="margin-top:6px;"
                                      onsubmit="return confirm('¿Eliminar este documento?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger small" type="submit">Eliminar</button>
                                </form>
                            @endcan
                        @endif

                        @can('manageDocuments', $student)
                            @php
                                $archivoError = (string) old('document_requirement_id') === (string) $requirement->id
                                    ? $errors->first('archivo')
                                    : null;
                            @endphp
                            <form method="POST" action="{{ route('documents.store', $student) }}"
                                  enctype="multipart/form-data" style="margin-top:12px;"
                                  data-upload-form data-max-size="3145728"
                                  data-accept=".pdf,.jpg,.jpeg,.png">
                                @csrf
                                <input type="hidden" name="document_requirement_id" value="{{ $requirement->id }}">
                                <div class="field">
                                    <div class="dropzone {{ $archivoError ? 'is-error' : '' }}"
                                         data-dropzone
                                         data-existing="{{ $document ? '1' : '0' }}">
                                        <input id="archivo-{{ $requirement->id }}" type="file" name="archivo"
                                               accept=".pdf,.jpg,.jpeg,.png" required class="sr-only"
                                               data-dropzone-input
                                               aria-describedby="archivo-hint-{{ $requirement->id }} archivo-status-{{ $requirement->id }}">
                                        <label class="dropzone-trigger" for="archivo-{{ $requirement->id }}">
                                            <span class="dropzone-icon" aria-hidden="true">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                     stroke="currentColor" stroke-width="1.8"
                                                     stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 16V4"/>
                                                    <path d="m7 9 5-5 5 5"/>
                                                    <path d="M20 16v2a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2"/>
                                                </svg>
                                            </span>
                                            <span class="dropzone-body">
                                                <span class="dropzone-title">
                                                    {{ $document ? 'Arrastra aquí para reemplazar el documento actual' : 'Arrastra tu archivo aquí o haz clic para seleccionarlo' }}
                                                </span>
                                                <span class="dropzone-hint" id="archivo-hint-{{ $requirement->id }}">
                                                    PDF, JPG, JPEG o PNG · máx. 3 MB
                                                </span>
                                            </span>
                                        </label>
                                        <div class="dropzone-selected" data-dropzone-file hidden>
                                            <span class="dropzone-thumb" data-dropzone-thumb></span>
                                            <span class="dropzone-file-meta">
                                                <span class="dropzone-file-name" data-dropzone-name></span>
                                                <span class="dropzone-file-size" data-dropzone-size></span>
                                            </span>
                                            <span class="dropzone-actions">
                                                <label class="btn secondary small"
                                                       for="archivo-{{ $requirement->id }}">Cambiar</label>
                                                <button type="button" class="btn secondary small"
                                                        data-dropzone-remove>Quitar</button>
                                            </span>
                                        </div>
                                    </div>
                                    <p class="dropzone-error" id="archivo-status-{{ $requirement->id }}"
                                       data-dropzone-error role="status" aria-live="polite">{{ $archivoError }}</p>
                                </div>
                                <div class="field">
                                    <label for="observaciones-{{ $requirement->id }}">Observaciones</label>
                                    <input id="observaciones-{{ $requirement->id }}" name="observaciones"
                                           maxlength="1000"
                                           value="{{ old('document_requirement_id') == $requirement->id ? old('observaciones') : '' }}">
                                </div>
                                <div class="actions">
                                    <button class="btn" type="submit" data-upload-submit>
                                        {{ $document ? 'Reemplazar documento' : 'Subir documento' }}
                                    </button>
                                    @if ($document)
                                        <span class="muted">Al guardar, se reemplazará el archivo actual.</span>
                                    @endif
                                </div>
                            </form>
                        @endcan
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <div class="card">
        <h2>Materias cursadas</h2>
        @if ($student->enrollments->isEmpty())
            <div class="empty">El alumno no tiene inscripciones.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th>Periodo / Grupo</th>
                        <th>Promedio</th>
                        <th>Estatus</th>
                        <th>Docente</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($student->enrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->course->subject->nombre }}</td>
                            <td>
                                {{ $enrollment->course->group->period->nombre }}
                                · Grupo {{ $enrollment->course->group->nombre }}
                            </td>
                            <td>{{ $enrollment->promedio !== null ? number_format($enrollment->promedio, 2) : '—' }}</td>
                            <td><span class="badge {{ $enrollment->estatus }}">{{ $enrollment->estatus }}</span></td>
                            <td>{{ $enrollment->course->teacher?->name ?: '—' }}</td>
                            <td>
                                @if (auth()->user()->isAdmin() || ($enrollment->course->teacher_id === auth()->id()))
                                    <a class="btn secondary small"
                                       href="{{ route('grades.index', $enrollment->course) }}">Calificaciones</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @include('students._upload-script')
@endsection
