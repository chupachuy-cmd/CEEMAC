@extends('layouts.app')

@section('title', 'Panel')

@section('content')
    @if (! empty($sinExpediente))
        <div class="card">
            <h1>Mi expediente</h1>
            <p class="muted">Tu cuenta no tiene un expediente de alumno vinculado. Contacta a Control Escolar.</p>
        </div>
    @else
        <h1>Panel de Control Escolar</h1>

        @unless (auth()->user()->isAlumno())
            <div class="grid" style="margin-bottom:20px;">
                <div class="card" style="margin:0;">
                    <div class="muted">Alumnos registrados</div>
                    <div class="stat">{{ $totalAlumnos }}</div>
                </div>
                <div class="card" style="margin:0;">
                    <div class="muted">Alumnos activos</div>
                    <div class="stat">{{ $alumnosActivos }}</div>
                </div>
                <div class="card" style="margin:0;">
                    <div class="muted">Documentos sin validar</div>
                    <div class="stat">{{ $documentosPendientes }}</div>
                </div>
                <div class="card" style="margin:0;">
                    <div class="muted">Inscripciones</div>
                    <div class="stat">{{ $inscripciones }}</div>
                </div>
            </div>
        @endunless

        <div class="two-col">
            <div class="card">
                <h2>Alumnos recientes</h2>
                @if ($alumnosRecientes->isEmpty())
                    <div class="empty">Aún no hay alumnos registrados.</div>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Matrícula</th>
                                <th>Nombre</th>
                                <th>Estatus</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($alumnosRecientes as $alumno)
                                <tr>
                                    <td class="nowrap">{{ $alumno->matricula }}</td>
                                    <td>{{ $alumno->nombreCompleto() }}</td>
                                    <td><span class="badge {{ $alumno->estatus }}">{{ $alumno->estatus }}</span></td>
                                    <td><a href="{{ route('students.show', $alumno) }}">Ver</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="card">
                <h2>Periodo activo</h2>
                @if ($periodoActivo)
                    <p><strong>{{ $periodoActivo->nombre }}</strong><br>
                        <span class="muted">{{ $periodoActivo->codigo }}</span></p>
                    <p class="muted">
                        {{ $periodoActivo->fecha_inicio->format('d/m/Y') }} al
                        {{ $periodoActivo->fecha_fin->format('d/m/Y') }}
                    </p>
                    @role('admin')
                        <a class="btn secondary small" href="{{ route('periods.index') }}">Administrar periodos</a>
                    @endrole
                @else
                    <div class="empty">No hay periodo activo.</div>
                @endif

                @role('docente')
                    <h2 style="margin-top:18px;">Mis cursos</h2>
                    @forelse ($cursosDocente as $curso)
                        <p style="margin:0 0 8px;">
                            <a href="{{ route('grades.index', $curso) }}">
                                {{ $curso->subject->nombre }}
                            </a>
                            <br><span class="muted">{{ $curso->group->period->nombre }} · Grupo {{ $curso->group->nombre }}</span>
                        </p>
                    @empty
                        <div class="empty">Sin cursos asignados.</div>
                    @endforelse
                @endrole
            </div>
        </div>
    @endif
@endsection
