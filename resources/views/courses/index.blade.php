@extends('layouts.app')

@section('title', 'Cursos')

@section('content')
    <h1>Cursos</h1>

    <div class="card">
        <h2>Nuevo curso</h2>
        <form method="POST" action="{{ route('courses.store') }}">
            @csrf
            <div class="grid">
                <div class="field">
                    <label for="group_id">Grupo</label>
                    <select id="group_id" name="group_id" required>
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}" @selected((int) old('group_id') === $group->id)>
                                {{ $group->period->nombre }} · {{ $group->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="subject_id">Materia</label>
                    <select id="subject_id" name="subject_id" required>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" @selected((int) old('subject_id') === $subject->id)>
                                {{ $subject->clave }} · {{ $subject->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="teacher_id">Docente</label>
                    <select id="teacher_id" name="teacher_id">
                        <option value="">Sin asignar</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected((int) old('teacher_id') === $teacher->id)>
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button class="btn" type="submit">Crear curso</button>
        </form>
    </div>

    <div class="card">
        <h2>Cursos registrados</h2>
        @if ($courses->isEmpty())
            <div class="empty">Sin cursos registrados.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th>Periodo / Grupo</th>
                        <th>Docente</th>
                        <th>Inscritos</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($courses as $course)
                        <tr>
                            <td>{{ $course->subject->nombre }}</td>
                            <td>{{ $course->group->period->nombre }} · {{ $course->group->nombre }}</td>
                            <td>{{ $course->teacher?->name ?: 'Sin asignar' }}</td>
                            <td>{{ $course->enrollments_count }}</td>
                            <td class="actions">
                                <a class="btn secondary small" href="{{ route('grades.index', $course) }}">Calificaciones</a>
                                <a class="btn secondary small" href="{{ route('courses.edit', $course) }}">Editar</a>
                                <form method="POST" action="{{ route('courses.destroy', $course) }}"
                                      onsubmit="return confirm('¿Eliminar el curso y sus inscripciones?');">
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
