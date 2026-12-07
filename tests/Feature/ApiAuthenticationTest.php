<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_log_in_and_access_their_profile(): void
    {
        User::factory()->create([
            'email' => 'admin@novacorp.test',
            'password' => 'DemoPass123!',
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'admin@novacorp.test',
            'password' => 'DemoPass123!',
        ])->assertOk()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.email', 'admin@novacorp.test');

        $this->withToken($response->json('token'))
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('email', 'admin@novacorp.test');
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create(['email' => 'admin@novacorp.test']);

        $this->postJson('/api/v1/login', [
            'email' => 'admin@novacorp.test',
            'password' => 'wrong-password',
        ])->assertUnauthorized()
            ->assertJsonPath('message', 'Identifiants invalides.');
    }

    public function test_company_data_requires_authentication_and_logout_revokes_the_token(): void
    {
        $this->getJson('/api/v1/products')->assertUnauthorized();

        $user = User::factory()->create();
        $token = $user->createToken('test-client')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/v1/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->app['auth']->forgetGuards();
        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertUnauthorized();
    }
}
