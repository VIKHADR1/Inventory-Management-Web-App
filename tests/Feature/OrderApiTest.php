<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_number_is_generated_when_creating_an_order(): void
    {
        $this->actingAs(User::factory()->create(), 'sanctum');
        $customer = Customer::factory()->create();

        $response = $this->postJson('/api/v1/orders', [
            'customer_id' => $customer->id,
            'status' => 'processing',
            'order_date' => '2026-02-06',
            'service_status' => 'not_required',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.order_number', fn ($orderNumber) => preg_match('/^ORD-[A-Z0-9]{6}$/', $orderNumber) === 1);

        $this->assertDatabaseHas('orders', [
            'id' => $response->json('data.id'),
            'order_number' => $response->json('data.order_number'),
        ]);
    }

    public function test_client_supplied_order_number_is_ignored(): void
    {
        $this->actingAs(User::factory()->create(), 'sanctum');
        $customer = Customer::factory()->create();

        $response = $this->postJson('/api/v1/orders', [
            'order_number' => 'USER-ENTERED-ID',
            'customer_id' => $customer->id,
            'status' => 'processing',
            'order_date' => '2026-02-06',
            'service_status' => 'not_required',
        ]);

        $response->assertCreated()
            ->assertJsonMissing(['order_number' => 'USER-ENTERED-ID']);

        $this->assertNotSame('USER-ENTERED-ID', $response->json('data.order_number'));
    }

    public function test_order_number_cannot_be_changed_after_creation(): void
    {
        $this->actingAs(User::factory()->create(), 'sanctum');
        $order = Order::factory()->create();
        $originalOrderNumber = $order->order_number;

        $this->putJson("/api/v1/orders/{$order->id}", [
            'order_number' => 'USER-ENTERED-ID',
        ])->assertOk()
            ->assertJsonPath('data.order_number', $originalOrderNumber);
    }
}
