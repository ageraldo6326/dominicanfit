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

    public function test_la_pagina_de_privacidad_es_publica_y_conserva_el_layout(): void
    {
        $response = $this->withoutVite()->get(route('privacidad'));

        $response->assertOk()
            ->assertSeeText('Tus datos son')
            ->assertSeeText('confidenciales.')
            ->assertSeeText('Qué datos tratamos')
            ->assertSeeText('Tú decides qué autorizas')
            ->assertSeeText('Puedes consultar, corregir o solicitar la eliminación de tus datos')
            ->assertSeeText('Quién puede acceder a tu información')
            ->assertSeeText('Solicitudes de privacidad')
            ->assertSee('rel="canonical"', false)
            ->assertSee(route('home'))
            ->assertSee(route('login'))
            ->assertSee('https://wa.me/18297639977', false)
            ->assertSee('referrerpolicy="no-referrer"', false)
            ->assertSee('target="_blank"', false);
    }

    public function test_la_portada_integra_los_enlaces_de_privacidad_y_contacto(): void
    {
        $this->withoutVite()
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('privacidad'))
            ->assertSeeText('Tus datos son confidenciales')
            ->assertSeeText('Privacidad');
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

    public function test_el_acceso_usa_la_envoltura_futuristic_y_el_control_de_clave(): void
    {
        $this->withoutVite()
            ->get(route('login'))
            ->assertOk()
            ->assertSee('class="dfa login"', false)
            ->assertSee('class="auth-primary"', false)
            ->assertSee('x-bind:type="visible ? \'text\' : \'password\'"', false)
            ->assertSeeText('Tus datos son confidenciales')
            ->assertSee(route('privacidad'));
    }

    public function test_el_registro_conserva_todos_los_campos_y_usa_la_envoltura_futuristic(): void
    {
        $this->withoutVite()
            ->get(route('register'))
            ->assertOk()
            ->assertSee('class="dfa register"', false)
            ->assertSeeText('Crea tu cuenta')
            ->assertSeeText('Datos de acceso')
            ->assertSeeText('Datos de tu perfil')
            ->assertSee('name="name"', false)
            ->assertSee('name="username"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('name="displayName"', false)
            ->assertSee('name="birthDate"', false)
            ->assertSee('name="weightUnit"', false)
            ->assertSee('name="heightFeet"', false)
            ->assertSee('name="heightInches"', false)
            ->assertSee('class="auth-primary"', false)
            ->assertSee(route('privacidad'));
    }

    public function test_el_acceso_no_repite_el_enlace_para_crear_cuenta(): void
    {
        $response = $this->withoutVite()->get(route('login'));

        expect(substr_count($response->getContent(), '¿Aún no tienes cuenta?'))->toBe(1);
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
