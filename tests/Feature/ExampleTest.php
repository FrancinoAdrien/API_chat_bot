<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_displays_the_api_login_interface(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('NovaCorp')
            ->assertSee('loginForm')
            ->assertSee('/api/v1/login')
            ->assertSee('dashboardScreen')
            ->assertSee('Catalogue produits');
    }
}
