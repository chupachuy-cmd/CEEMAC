@extends('layouts.app')

@section('title', 'Kardex · '.$student->matricula)

@section('content')
    <div class="actions" style="justify-content:space-between;margin-bottom:14px;">
        <div>
            <h1 style="margin-bottom:4px;">Kardex académico</h1>
            <div class="muted">
                <strong>{{ $student->nombreCompleto() }}</strong> · Matrícula {{ $student->matricula }}
            </div>
        </div>
        <div class="actions">
            <a class="btn" href="{{ route('history.pdf', $student) }}">Descargar PDF</a>
            @role('admin')
                <a class="btn secondary" href="{{ route('students.show', $student) }}">Expediente</a>
            @endrole
            @if (auth()->id() === $student->user_id)
                <a class="btn secondary" href="{{ route('students.show', $student) }}">Mis documentos</a>
            @endif
            <a class="btn secondary" href="{{ route('history.index') }}">Volver</a>
        </div>
    </div>

    <div class="two-col">
        <div class="card">
            <h2>Datos del alumno</h2>
            <div class="grid">
                <div><span class="muted">Estatus</span><br><span class="badge {{ $student->estatus }}">{{ $student->estatus }}</span></div>
                <div><span class="muted">Fecha de nacimiento</span><br>{{ $student->fecha_nacimiento?->format('d/m/Y') }}</div>
                <div><span class="muted">CURP</span><br>{{ $student->curp ?: '—' }}</div>
                <div><span class="muted">Tutor</span><br>{{ $student->tutor_nombre }}</div>
                <div><span class="muted">Teléfono del tutor</span><br>{{ $student->tutor_telefono }}</div>
                <div><span class="muted">Correo</span><br>{{ $student->email ?: '—' }}</div>
            </div>
        </div>

        <div class="card">
            <h2>Promedio general</h2>
            <div class="stat">{{ $promedio !== null ? number_format($promedio, 2) : '—' }}</div>
            <p class="muted">Ponderado por créditos de cada materia.</p>
        </div>
    </div>

    <div class="card">
        <h2>Estatus de documentos</h2>
        @if ($student->documents->isEmpty())
            <div class="empty">Sin documentos registrados.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Archivo</th>
                        <th>Estatus</th>
                        <th>Validado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($student->documents as $document)
                        <tr>
                            <td>{{ $document->tipo_legible }}</td>
                            <td>{{ $document->nombre_original }}</td>
                            <td><span class="badge {{ $document->estatus }}">{{ $document->estatus }}</span></td>
                            <td>{{ $document->validado_at?->format('d/m/Y') ?: '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card">
        <h2>Materias y calificaciones</h2>
        @if ($student->enrollments->isEmpty())
            <div class="empty">Sin materias cursadas.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th>Periodo / Grupo</th>
                        <th>P1</th>
                        <th>P2</th>
                        <th>P3</th>
                        <th>Final</th>
                        <th>Promedio</th>
                        <th>Estatus</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($student->enrollments as $enrollment)
                        @php
                            $p1 = $enrollment->grades->first(fn ($g) => $g->tipo === 'parcial' && (int) $g->parcial === 1);
                            $p2 = $enrollment->grades->first(fn ($g) => $g->tipo === 'parcial' && (int) $g->parcial === 2);
                            $p3 = $enrollment->grades->first(fn ($g) => $g->tipo === 'parcial' && (int) $g->parcial === 3);
                            $final = $enrollment->grades->first(fn ($g) => $g->tipo === 'final');
                        @endphp
                        <tr>
                            <td>{{ $enrollment->course->subject->nombre }}</td>
                            <td>
                                {{ $enrollment->course->group->period->nombre }}
                                · Grupo {{ $enrollment->course->group->nombre }}
                            </td>
                            <td>{{ $p1 ? number_format($p1->calificacion, 2) : '—' }}</td>
                            <td>{{ $p2 ? number_format($p2->calificacion, 2) : '—' }}</td>
                            <td>{{ $p3 ? number_format($p3->calificacion, 2) : '—' }}</td>
                            <td>{{ $final ? number_format($final->calificacion, 2) : '—' }}</td>
                            <td><strong>{{ $enrollment->promedio !== null ? number_format($enrollment->promedio, 2) : '—' }}</strong></td>
                            <td><span class="badge {{ $enrollment->estatus }}">{{ $enrollment->estatus }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
