<div class="card">
    <form method="POST"
          action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">
        @csrf
        @if ($student->exists)
            @method('PUT')
        @endif

        @if ($student->exists)
            <div class="field">
                <label>Matrícula</label>
                <input type="text" value="{{ $student->matricula }}" readonly>
                <p class="muted">La matrícula se genera automáticamente y no puede modificarse.</p>
            </div>
        @else
            <p class="muted">La matrícula se generará automáticamente al guardar el alumno.</p>
        @endif

        <h2>Datos del alumno</h2>
        <div class="grid">
            <div class="field">
                <label for="nombres">Nombres</label>
                <input id="nombres" name="nombres" value="{{ old('nombres', $student->nombres) }}" required>
            </div>
            <div class="field">
                <label for="apellidos">Apellidos</label>
                <input id="apellidos" name="apellidos" value="{{ old('apellidos', $student->apellidos) }}" required>
            </div>
            <div class="field">
                <label for="fecha_nacimiento">Fecha de nacimiento</label>
                <input id="fecha_nacimiento" type="date" name="fecha_nacimiento"
                       value="{{ old('fecha_nacimiento', $student->fecha_nacimiento?->format('Y-m-d')) }}" required>
            </div>
            <div class="field">
                <label for="curp">CURP (opcional)</label>
                <input id="curp" name="curp" maxlength="18" value="{{ old('curp', $student->curp) }}">
            </div>
            <div class="field">
                <label for="telefono">Teléfono</label>
                <input id="telefono" name="telefono" value="{{ old('telefono', $student->telefono) }}">
            </div>
            <div class="field">
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email', $student->email) }}">
            </div>
            <div class="field">
                <label for="estatus">Estatus</label>
                <select id="estatus" name="estatus" required>
                    @foreach (['activo', 'inactivo', 'egresado'] as $estatus)
                        <option value="{{ $estatus }}" @selected(old('estatus', $student->estatus) === $estatus)>
                            {{ ucfirst($estatus) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="user_id">Cuenta de usuario vinculada (opcional)</label>
                <select id="user_id" name="user_id">
                    <option value="">Sin cuenta</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected((int) old('user_id', $student->user_id) === $user->id)>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="field">
            <label for="direccion">Dirección</label>
            <input id="direccion" name="direccion" value="{{ old('direccion', $student->direccion) }}">
        </div>

        <h2>Tutor / responsable</h2>
        <div class="grid">
            <div class="field">
                <label for="tutor_nombre">Nombre del tutor</label>
                <input id="tutor_nombre" name="tutor_nombre" value="{{ old('tutor_nombre', $student->tutor_nombre) }}" required>
            </div>
            <div class="field">
                <label for="tutor_telefono">Teléfono del tutor</label>
                <input id="tutor_telefono" name="tutor_telefono" value="{{ old('tutor_telefono', $student->tutor_telefono) }}" required>
            </div>
            <div class="field">
                <label for="tutor_email">Correo del tutor</label>
                <input id="tutor_email" type="email" name="tutor_email" value="{{ old('tutor_email', $student->tutor_email) }}">
            </div>
            <div class="field">
                <label for="tutor_parentesco">Parentesco</label>
                <input id="tutor_parentesco" name="tutor_parentesco" value="{{ old('tutor_parentesco', $student->tutor_parentesco) }}">
            </div>
        </div>

        <div class="actions">
            <button class="btn" type="submit">{{ $student->exists ? 'Guardar cambios' : 'Registrar alumno' }}</button>
            <a class="btn secondary" href="{{ $student->exists ? route('students.show', $student) : route('students.index') }}">Cancelar</a>
        </div>
    </form>
</div>
