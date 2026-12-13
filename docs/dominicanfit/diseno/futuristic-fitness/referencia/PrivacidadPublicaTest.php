<?php

namespace Tests\Feature;

use Tests\TestCase;

class PrivacidadPublicaTest extends TestCase
{
    public function test_aviso_es_publico_y_muestra_contacto(): void
    {
        $this->withoutVite()->get(route('privacidad'))
            ->assertOk()
            ->assertSeeText('confidenciales.')
            ->assertSeeText('Tú decides qué autorizas')
            ->assertSeeText('Solicitudes de privacidad')
            ->assertSee('https://wa.me/18297639977?text=', false)
            ->assertSee('noreferrer', false);
    }

    public function test_portada_tiene_dos_accesos_al_aviso(): void
    {
        $response = $this->withoutVite()->get('/')->assertOk()
            ->assertSeeText('Tus datos son confidenciales')
            ->assertSeeText('Privacidad');

        $this->assertGreaterThanOrEqual(2, substr_count(
            $response->getContent(), 'href="'.route('privacidad').'"'
        ));
    }
}
