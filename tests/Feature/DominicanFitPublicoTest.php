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
            ->assertSeeText('Organiza tus rutinas, disfruta un menú con sabor dominicano y sigue tu progreso en un solo lugar')
            ->assertSee(route('login'))
            ->assertSeeLivewire(PreguntasPublicas::class);
    }

    public function test_la_portada_conserva_seo_y_presenta_la_demostracion_interactiva(): void
    {
        $this->withoutVite()
            ->get('/')
            ->assertOk()
            ->assertSee('lang="es-DO"', false)
            ->assertSee('property="og:type"', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('aria-controls="df-demo-panel"', false)
            ->assertSeeText('Rutinas')
            ->assertSeeText('Alimentación')
            ->assertSeeText('Progreso')
            ->assertSeeText('Ejemplo de demostración');
    }

    public function test_la_navegacion_movil_esta_cerrada_y_tiene_controles_accesibles(): void
    {
        $this->withoutVite()
            ->get('/')
            ->assertOk()
            ->assertSee('aria-expanded="false"', false)
            ->assertSee('aria-controls="df-mobile-navigation"', false)
            ->assertSeeText('¿Puedo crear y ordenar mis rutinas?')
            ->assertSeeText('¿La alimentación incluye un plan dominicano?');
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
