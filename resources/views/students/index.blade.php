@extends('layouts.app')

@section('title', 'Alumnos')

@section('content')
    <h1>Alumnos</h1>

    <div class="card">
        <form method="GET" action="{{ route('students.index') }}" class="filters">
            <div class="field">
                <label for="q">Buscar por matrícula o nombre</label>
                <input id="q" type="search" name="q" value="{{ $q }}" placeholder="IE-2026-0001, apellidos, nombres">
            </div>
            <button class="btn" type="submit">Buscar</button>
            @role('admin')
                <a class="btn secondary" href="{{ route('students.create') }}">Nuevo alumno</a>
            @endrole
        </form>
    </div>

    <div class="card">
        @if ($students->isEmpty())
            <div class="empty">No se encontraron alumnos.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Nombre</th>
                        <th>Estatus</th>
                        <th>Documentos</th>
                        <th>Tutor</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td class="nowrap">{{ $student->matricula }}</td>
                            <td>{{ $student->nombreCompleto() }}</td>
                            <td><span class="badge {{ $student->estatus }}">{{ $student->estatus }}</span></td>
                            <td>{{ $student->documents_count }}</td>
                            <td>
                                {{ $student->tutor_nombre }}<br>
                                <span class="muted">{{ $student->tutor_telefono }}</span>
                            </td>
                            <td class="actions">
                                <a class="btn secondary small" href="{{ route('students.show', $student) }}">Expediente</a>
                                <a class="btn secondary small" href="{{ route('history.show', $student) }}">Kardex</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($students->hasPages())
                <div class="pager">
                    @if ($students->previousPageUrl())
                        <a href="{{ $students->previousPageUrl() }}">Anterior</a>
                    @endif
                    <span class="muted">Página {{ $students->currentPage() }} de {{ $students->lastPage() }}
                        · {{ $students->total() }} registros</span>
                    @if ($students->nextPageUrl())
                        <a href="{{ $students->nextPageUrl() }}">Siguiente</a>
                    @endif
                </div>
            @endif
        @endif
    </div>
@endsection
