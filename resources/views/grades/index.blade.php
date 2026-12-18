@extends('layouts.app')

@section('title', 'Calificaciones')

@section('content')
    <div class="actions" style="justify-content:space-between;margin-bottom:14px;">
        <div>
            <h1 style="margin-bottom:4px;">{{ $course->subject->nombre }}</h1>
            <div class="muted">
                {{ $course->group->period->nombre }} · Grupo {{ $course->group->nombre }} ·
                Docente: {{ $course->teacher?->name ?: 'Sin asignar' }}
            </div>
        </div>
        <a class="btn secondary" href="{{ route('courses.index') }}">Volver a cursos</a>
    </div>

    <div class="card">
        <h2>Inscribir alumno</h2>
        @if ($alumnosDisponibles->isEmpty())
            <div class="empty">Todos los alumnos registrados ya están inscritos en este curso.</div>
        @else
            <form method="POST" action="{{ route('enrollments.store', $course) }}" class="filters">
                @csrf
                <div class="field">
                    <label for="student_id">Alumno</label>
                    <select id="student_id" name="student_id" required>
                        @foreach ($alumnosDisponibles as $alumno)
                            <option value="{{ $alumno->id }}">
                                {{ $alumno->matricula }} · {{ $alumno->nombreCompleto() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button class="btn" type="submit">Inscribir</button>
            </form>
        @endif
    </div>

    <div class="card">
        <h2>Captura de calificaciones</h2>

        @if ($enrollments->isEmpty())
            <div class="empty">No hay alumnos inscritos en este curso.</div>
        @else
            <form method="POST" action="{{ route('grades.store', $course) }}">
                @csrf
                <table>
                    <thead>
                        <tr>
                            <th>Alumno</th>
                            <th>Parcial 1</th>
                            <th>Parcial 2</th>
                            <th>Parcial 3</th>
                            <th>Final</th>
                            <th>Promedio</th>
                            <th>Estatus</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($enrollments as $enrollment)
                            @php
                                $g1 = $enrollment->grades->first(fn ($g) => $g->tipo === 'parcial' && (int) $g->parcial === 1);
                                $g2 = $enrollment->grades->first(fn ($g) => $g->tipo === 'parcial' && (int) $g->parcial === 2);
                                $g3 = $enrollment->grades->first(fn ($g) => $g->tipo === 'parcial' && (int) $g->parcial === 3);
                                $gf = $enrollment->grades->first(fn ($g) => $g->tipo === 'final');
                                $prefix = 'grades.'.$enrollment->id;
                            @endphp
                            <tr>
                                <td>
                                    {{ $enrollment->student->nombreCompleto() }}<br>
                                    <span class="muted">{{ $enrollment->student->matricula }}</span>
                                    <br><a class="muted" href="{{ route('history.show', $enrollment->student) }}">Ver kardex</a>
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" max="10"
                                           name="grades[{{ $enrollment->id }}][p1]"
                                           value="{{ old($prefix.'.p1', $g1?->calificacion) }}">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" max="10"
                                           name="grades[{{ $enrollment->id }}][p2]"
                                           value="{{ old($prefix.'.p2', $g2?->calificacion) }}">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" max="10"
                                           name="grades[{{ $enrollment->id }}][p3]"
                                           value="{{ old($prefix.'.p3', $g3?->calificacion) }}">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" max="10"
                                           name="grades[{{ $enrollment->id }}][final]"
                                           value="{{ old($prefix.'.final', $gf?->calificacion) }}">
                                </td>
                                <td>{{ $enrollment->promedio !== null ? number_format($enrollment->promedio, 2) : '—' }}</td>
                                <td><span class="badge {{ $enrollment->estatus }}">{{ $enrollment->estatus }}</span></td>
                                <td>
                                    <button class="btn danger small" type="submit" form="delete-enrollment-{{ $enrollment->id }}"
                                            onclick="return confirm('¿Quitar la inscripción de este alumno?');">
                                        Quitar
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <p class="muted" style="margin-top:12px;">
                    El promedio parcial se pondera al 100% cada evaluación. La calificación final, si se captura,
                    prevalece sobre los parciales. Aprueba con 6.00.
                </p>

                <button class="btn" type="submit">Guardar calificaciones</button>
            </form>

            @foreach ($enrollments as $enrollment)
                <form id="delete-enrollment-{{ $enrollment->id }}" method="POST"
                      action="{{ route('enrollments.destroy', [$course, $enrollment]) }}" style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @endif
    </div>
@endsection
