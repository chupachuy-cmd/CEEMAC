@extends('layouts.app')

@section('title', 'Historial académico')

@section('content')
    <h1>Historial académico</h1>

    <div class="card">
        <form method="GET" action="{{ route('history.index') }}" class="filters">
            <div class="field">
                <label for="q">Búsqueda rápida por matrícula, nombres o apellidos</label>
                <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Ej. IE-2026-0001" autofocus>
            </div>
            <button class="btn" type="submit">Buscar</button>
        </form>
    </div>

    <div class="card">
        @if ($q === '')
            <div class="empty">Ingresa una matrícula o un nombre para consultar el kardex.</div>
        @elseif ($students->isEmpty())
            <div class="empty">No se encontraron coincidencias para “{{ $q }}”.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Alumno</th>
                        <th>Estatus</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td class="nowrap">{{ $student->matricula }}</td>
                            <td>{{ $student->nombreCompleto() }}</td>
                            <td><span class="badge {{ $student->estatus }}">{{ $student->estatus }}</span></td>
                            <td class="actions">
                                <a class="btn secondary small" href="{{ route('history.show', $student) }}">Ver kardex</a>
                                <a class="btn secondary small" href="{{ route('history.pdf', $student) }}">PDF</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
