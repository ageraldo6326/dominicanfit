<?php

namespace Tests\Feature;

use App\Livewire\DominicanFit\PreguntasPublicas;
use Livewire\Livewire;
use Tests\TestCase;

class DominicanFitPublicoTest extends TestCase
{
    public function test_la_portada_publica_muestra_la_marca_y_el_acceso(): void
    {
        $this->withoutVite()
            ->get('/')
            ->assertOk()
            ->assertSeeText('Tu cuerpo,')
            ->assertSeeText('tu progreso.')
            ->assertSee(route('login'))
            ->assertSeeLivewire(PreguntasPublicas::class);
    }

    public function test_el_acceso_muestra_el_formulario_y_el_regreso(): void
    {
        $this->withoutVite()
            ->get(route('login'))
            ->assertOk()
            ->assertSeeText('Inicia sesión')
            ->assertSeeText('Volver al inicio')
            ->assertSee('autocomplete="username"', false)
            ->assertSee('autocomplete="current-password"', false);
    }

    public function test_las_preguntas_se_abren_cambian_y_cierran(): void
    {
        Livewire::test(PreguntasPublicas::class)
            ->assertSet('abierta', null)
            ->call('alternar', 0)->assertSet('abierta', 0)
            ->call('alternar', 2)->assertSet('abierta', 2)
            ->call('alternar', 999)->assertSet('abierta', 2)
            ->call('alternar', 2)->assertSet('abierta', null);
    }
}
