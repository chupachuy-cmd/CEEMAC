@extends('layouts.app')

@section('title', 'Editar curso')

@section('content')
    <h1>Editar curso</h1>

    <div class="card">
        <form method="POST" action="{{ route('courses.update', $course) }}">
            @csrf
            @method('PUT')
            <div class="grid">
                <div class="field">
                    <label for="group_id">Grupo</label>
                    <select id="group_id" name="group_id" required>
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}"
                                    @selected((int) old('group_id', $course->group_id) === $group->id)>
                                {{ $group->period->nombre }} · {{ $group->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="subject_id">Materia</label>
                    <select id="subject_id" name="subject_id" required>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                    @selected((int) old('subject_id', $course->subject_id) === $subject->id)>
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
                            <option value="{{ $teacher->id }}"
                                    @selected((int) old('teacher_id', $course->teacher_id) === $teacher->id)>
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Guardar cambios</button>
                <a class="btn secondary" href="{{ route('courses.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
