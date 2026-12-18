@extends('layouts.app')

@section('title', 'Mi perfil')

@section('content')
    <h1>Mi perfil</h1>

    <div class="two-col">
        <div class="card">
            <h2>Mis datos</h2>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <div class="field">
                    <label for="name">Nombre</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="255" required>
                </div>
                <div class="field">
                    <label for="email">Correo electrónico</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}"
                           maxlength="255" required>
                </div>
                <button class="btn" type="submit">Guardar cambios</button>
            </form>
        </div>

        <div class="card">
            <h2>Información de la cuenta</h2>
            <p>
                <span class="muted">Rol</span><br>
                @forelse ($user->getRoleNames() as $role)
                    <span class="badge entregado">{{ ucfirst($role) }}</span>
                @empty
                    Sin rol asignado
                @endforelse
            </p>

            @if ($student)
                <p>
                    <span class="muted">Matrícula</span><br>
                    <strong>{{ $student->matricula }}</strong>
                    <span class="badge {{ $student->estatus }}">{{ $student->estatus }}</span>
                </p>
                <a class="btn secondary small" href="{{ route('students.show', $student) }}">Mis documentos</a>
            @endif

            @if ($user->hasRole('docente'))
                <h3 style="margin-top:16px;">Mis cursos</h3>
                @forelse ($cursosDocente as $curso)
                    <p style="margin:0 0 8px;">
                        <a href="{{ route('grades.index', $curso) }}">{{ $curso->subject->nombre }}</a>
                        <br><span class="muted">
                            {{ $curso->group->period->nombre }} · Grupo {{ $curso->group->nombre }}
                        </span>
                    </p>
                @empty
                    <div class="empty">Sin cursos asignados.</div>
                @endforelse
            @endif
        </div>
    </div>

    <div class="card">
        <h2>Cambiar contraseña</h2>
        <form method="POST" action="{{ route('profile.password.update') }}">
            @csrf
            @method('PUT')
            <div class="grid">
                <div class="field">
                    <label for="current_password">Contraseña actual</label>
                    <input id="current_password" type="password" name="current_password" required
                           autocomplete="current-password">
                </div>
                <div class="field">
                    <label for="password">Nueva contraseña (mín. 8 caracteres)</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password">
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirmar nueva contraseña</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           autocomplete="new-password">
                </div>
            </div>
            <button class="btn" type="submit">Actualizar contraseña</button>
        </form>
    </div>

    <a class="btn secondary" href="{{ route('dashboard') }}">Volver al panel</a>
@endsection
