<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Feature\Concerns\CreatesAcademicData;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use CreatesAcademicData, RefreshDatabase;

    public function test_invitado_redirige_al_login(): void
    {
        $this->get(route('profile.edit'))
            ->assertRedirect(route('login'));
    }

    public function test_usuario_ve_su_perfil_y_el_boton_en_la_barra_superior(): void
    {
        $admin = $this->crearUsuario('admin', ['name' => 'Admin Prueba', 'email' => 'admin@example.com']);

        $this->actingAs($admin)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Admin Prueba')
            ->assertSee('admin@example.com')
            ->assertSee('Mi perfil');
    }

    public function test_alumno_ve_su_matricula_y_docente_sus_cursos(): void
    {
        $alumno = $this->crearUsuario('alumno');
        $estudiante = $this->crearEstudiante(['user_id' => $alumno->id]);

        $this->actingAs($alumno)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee($estudiante->matricula);

        $docente = $this->crearUsuario('docente');
        $periodo = $this->crearPeriodo();
        $grupo = $this->crearGrupo($periodo);
        $materia = $this->crearMateria();
        $this->crearCurso($grupo, $materia, $docente);

        $this->actingAs($docente)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee($materia->nombre);
    }

    public function test_actualiza_nombre_y_correo(): void
    {
        $usuario = $this->crearUsuario('alumno', [
            'name' => 'Nombre Anterior',
            'email' => 'anterior@example.com',
        ]);

        $this->actingAs($usuario)
            ->put(route('profile.update'), [
                'name' => 'Nombre Nuevo',
                'email' => 'nuevo@example.com',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        $usuario->refresh();
        $this->assertSame('Nombre Nuevo', $usuario->name);
        $this->assertSame('nuevo@example.com', $usuario->email);
    }

    public function test_no_permite_correo_de_otro_usuario_pero_si_conservar_el_propio(): void
    {
        User::factory()->create(['email' => 'ocupado@example.com']);
        $usuario = $this->crearUsuario('alumno', ['email' => 'propio@example.com']);

        $this->actingAs($usuario)
            ->put(route('profile.update'), [
                'name' => $usuario->name,
                'email' => 'ocupado@example.com',
            ])
            ->assertSessionHasErrors('email');

        $this->actingAs($usuario)
            ->put(route('profile.update'), [
                'name' => 'Mismo Correo',
                'email' => 'propio@example.com',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('propio@example.com', $usuario->fresh()->email);
    }

    public function test_cambia_contrasena_con_actual_correcta(): void
    {
        $usuario = $this->crearUsuario('alumno', ['password' => 'Actual1234!']);

        $this->actingAs($usuario)
            ->put(route('profile.password.update'), [
                'current_password' => 'Actual1234!',
                'password' => 'Nueva1234!',
                'password_confirmation' => 'Nueva1234!',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('Nueva1234!', $usuario->fresh()->password));
    }

    public function test_rechaza_contrasena_actual_incorrecta_y_confirmacion_invalida(): void
    {
        $usuario = $this->crearUsuario('alumno', ['password' => 'Actual1234!']);

        $this->actingAs($usuario)
            ->put(route('profile.password.update'), [
                'current_password' => 'Incorrecta1234!',
                'password' => 'Nueva1234!',
                'password_confirmation' => 'Nueva1234!',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('Actual1234!', $usuario->fresh()->password));

        $this->actingAs($usuario)
            ->put(route('profile.password.update'), [
                'current_password' => 'Actual1234!',
                'password' => 'Nueva1234!',
                'password_confirmation' => 'Otra1234!',
            ])
            ->assertSessionHasErrors('password');

        $this->actingAs($usuario)
            ->put(route('profile.password.update'), [
                'current_password' => 'Actual1234!',
                'password' => 'corta',
                'password_confirmation' => 'corta',
            ])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('Actual1234!', $usuario->fresh()->password));
    }
}
