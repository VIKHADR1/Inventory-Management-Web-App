<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_accounts_start_empty_and_cannot_access_another_inventory(): void
    {
        $this->seed();
        $demo = User::whereEmail('test@example.com')->firstOrFail();
        $this->actingAs($demo, 'sanctum');
        $product = $this->getJson('/api/v1/products')->json('data.0.id');
        $customer = $this->getJson('/api/v1/customers')->json('data.0.id');

        $this->actingAs(User::factory()->create(), 'sanctum');
        foreach (['products', 'orders', 'customers', 'employees', 'service-teams', 'history'] as $path) {
            $this->getJson("/api/v1/$path")->assertOk()->assertJsonCount(0, 'data');
        }

        $this->getJson('/api/v1/dashboard/stats')->assertJson([
            'total_orders' => 0, 'total_products' => 0, 'total_customers' => 0,
            'total_sales' => 0, 'top_products' => [], 'recent_activity' => [],
        ])->assertJsonCount(0, 'top_products')->assertJsonCount(0, 'recent_activity');

        $this->getJson("/api/v1/products/$product")->assertNotFound();
        $this->putJson("/api/v1/products/$product", ['name' => 'Changed'])->assertNotFound();
        $this->deleteJson("/api/v1/products/$product")->assertNotFound();
        $this->postJson('/api/v1/orders', [
            'customer_id' => $customer,
            'items' => [['product_id' => $product, 'quantity' => 1]],
        ])->assertJsonValidationErrors(['customer_id', 'items.0.product_id']);

        $this->postJson('/api/v1/products', [
            'user_id' => $demo->id, 'name' => 'Private', 'quantity' => 2, 'price' => 30,
        ])->assertCreated();
        $this->getJson('/api/v1/products')->assertJsonCount(1, 'data');
        $this->actingAs($demo, 'sanctum');
        $this->getJson('/api/v1/products')->assertJsonMissing(['name' => 'Private']);
    }

    public function test_both_demo_accounts_have_sample_inventory_after_reseeding(): void
    {
        $this->seed();
        $this->seed();
        foreach (['test@example.com', 'admin@example.com'] as $email) {
            $this->actingAs(User::whereEmail($email)->firstOrFail(), 'sanctum');
            $this->getJson('/api/v1/dashboard/stats')->assertOk()
                ->assertJsonPath('total_products', 15)
                ->assertJsonPath('total_orders', 12)
                ->assertJsonPath('total_customers', 12);
        }
    }
}
