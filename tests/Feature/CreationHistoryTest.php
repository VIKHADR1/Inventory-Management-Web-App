<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Product;
use App\Models\ServiceTeam;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreationHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_records_appear_in_both_feeds_by_creation_time(): void
    {
        $this->actingAs(User::factory()->create(), 'sanctum');
        $this->freezeTime();
        Product::factory()->count(5)->create();
        $leader = Employee::factory()->create();
        ServiceTeam::factory()->create(['leader_employee_id' => $leader->id]);
        $customer = $this->postJson('/api/v1/customers', ['name' => 'Alex'])->assertCreated();
        $order = $this->postJson('/api/v1/orders', [
            'customer_id' => $customer->json('data.id'),
            'status' => 'processing',
            'order_date' => '2025-01-01',
            'service_status' => 'not_required',
        ])->assertCreated();

        $history = $this->getJson('/api/v1/history')->assertOk()
            ->assertJsonPath('data.0.order_number', $order->json('data.order_number'))
            ->assertJsonPath('data.0.customer_name', 'Alex')
            ->assertJsonPath('data.1.customer_name', 'Alex')
            ->assertJsonPath('data.1.order', null)->json('data');
        $recent = $this->getJson('/api/v1/dashboard/stats')->assertOk()->json('recent_activity');
        $this->assertSame(array_slice(array_column($history, 'id'), 0, 5), array_column($recent, 'id'));
        $this->assertSame(['Order created', 'Customer added', 'Service team added', 'Employee added', 'Product added'],
            array_column($recent, 'activity'));

        $this->actingAs(User::factory()->create(), 'sanctum');
        $this->getJson('/api/v1/history')->assertJsonCount(0, 'data');
        $this->getJson('/api/v1/dashboard/stats')->assertJsonCount(0, 'recent_activity');
    }
}
