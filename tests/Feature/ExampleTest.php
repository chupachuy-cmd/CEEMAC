<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_el_invitado_es_redirigido_al_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }
}
