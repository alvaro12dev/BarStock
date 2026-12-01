<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic test example.
     */
    public function test_the_panel_requires_authentication(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_barstock_modules_require_authentication(): void
    {
        foreach ([
            '/productos', '/distribuidores', '/categorias', '/inventarios',
            '/inventarios/comparativa', '/profile',
            '/usuarios',
        ] as $uri) {
            $this->get($uri)->assertRedirect(route('login'));
        }

        $this->post('/inventarios/comparativa', [])->assertRedirect(route('login'));
    }
}
