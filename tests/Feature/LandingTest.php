<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingTest extends TestCase
{
    public function test_landing_page_renders_with_key_content_and_seo_tags(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(config('barbearia.nome'), false);
        $response->assertSee('Barboterapia', false);
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('<link rel="canonical"', false);
        $response->assertSee('property="og:title"', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"@type":"BarberShop"', false);
        $response->assertSee('id="servicos"', false);
        $response->assertSee('id="barboterapia"', false);
        $response->assertSee('id="galeria"', false);
        $response->assertSee('id="depoimentos"', false);
        $response->assertSee('id="agendamento"', false);
        $response->assertSee('https://wa.me/', false);
    }
}
