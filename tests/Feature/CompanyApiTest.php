<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoCompanySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CompanyApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_company_resources_are_available_to_authenticated_users(): void
    {
        $this->seed(DemoCompanySeeder::class);
        Sanctum::actingAs(User::where('email', 'admin@novacorp.test')->firstOrFail());

        $this->getJson('/api/v1')
            ->assertOk()
            ->assertJsonPath('name', 'NovaCorp API');

        $this->getJson('/api/v1/departments')
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $this->getJson('/api/v1/products?per_page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('per_page', 2);

        $this->getJson('/api/v1/customers')
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $this->getJson('/api/v1/orders?per_page=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.order_number', 'NC-2026-003')
            ->assertJsonPath('data.0.customer.company_name', 'Studio Azur')
            ->assertJsonPath('data.0.items.0.product.sku', 'NC-LAP-001');
    }

    public function test_pagination_size_is_limited(): void
    {
        $this->seed(DemoCompanySeeder::class);
        Sanctum::actingAs(User::where('email', 'admin@novacorp.test')->firstOrFail());

        $this->getJson('/api/v1/products?per_page=101')->assertUnprocessable();
    }
}
