<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesAcademicData;
use Tests\TestCase;

class LoginThrottleTest extends TestCase
{
    use CreatesAcademicData, RefreshDatabase;

    public function test_bloquea_intentos_de_inicio_de_sesion_tras_cinco_fallos(): void
    {
        $this->crearUsuario('admin', ['email' => 'admin@ceemac.test']);

        for ($intento = 0; $intento < 5; $intento++) {
            $this->post(route('login.store'), [
                'email' => 'admin@ceemac.test',
                'password' => 'incorrecta',
            ])->assertRedirect();
        }

        $this->post(route('login.store'), [
            'email' => 'admin@ceemac.test',
            'password' => 'incorrecta',
        ])->assertTooManyRequests();

        $this->assertGuest();
    }
}
