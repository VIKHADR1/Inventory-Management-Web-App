<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_photo_can_be_updated_and_removed(): void
    {
        $this->actingAs(User::factory()->create(), 'sanctum');
        $photo = 'data:image/jpeg;base64,'.base64_encode(file_get_contents(__DIR__.'/../Fixtures/product.jpg'));
        $id = $this->postJson('/api/v1/products', [
            'name' => 'Camera', 'quantity' => 1, 'price' => 20, 'image_url' => $photo,
        ])->assertCreated()->json('data.id');
        $url = "/api/v1/products/$id";
        $this->getJson($url)->assertJsonPath('data.image_url', $photo);
        foreach (['data:image/jpeg;base64,bad', 'data:image/svg+xml;base64,abc', $photo.str_repeat('a', 65536)] as $bad) {
            $this->putJson($url, ['image_url' => $bad])->assertJsonValidationErrors('image_url');
        }
        $this->putJson($url, ['image_url' => null])->assertOk()->assertJsonPath('data.image_url', null);
        $this->putJson($url, ['image_url' => $photo])->assertOk()->assertJsonPath('data.image_url', $photo);
    }

    public function test_user_can_list_products()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');
        Product::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_user_can_create_product()
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum');

        $data = [
            'name' => 'New Product',
            'description' => 'Product description',
            'image_url' => 'http://example.com/image.jpg',
            'quantity' => 10,
            'price' => '99.99',
        ];

        $response = $this->postJson('/api/v1/products', $data);

        $response->assertStatus(201)
            ->assertJsonFragment($data);

        $this->assertDatabaseHas('products', $data);
    }

    public function test_user_can_show_product()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');
        $product = Product::factory()->create();

        $response = $this->getJson("/api/v1/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $product->id]);
    }

    public function test_user_can_update_product()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');
        $product = Product::factory()->create();

        $data = [
            'name' => 'Updated Product',
            'quantity' => 20,
            'price' => '149.99',
        ];

        $response = $this->putJson("/api/v1/products/{$product->id}", $data);

        $response->assertStatus(200)
            ->assertJsonFragment($data);

        $this->assertDatabaseHas('products', array_merge(['id' => $product->id], $data));
    }

    public function test_user_can_delete_product()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');
        $product = Product::factory()->create();

        $response = $this->deleteJson("/api/v1/products/{$product->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_product_endpoints_require_authentication()
    {
        $product = Product::factory()->create();

        $this->getJson('/api/v1/products')->assertStatus(401);
        $this->postJson('/api/v1/products', [])->assertStatus(401);
        $this->getJson("/api/v1/products/{$product->id}")->assertStatus(401);
        $this->putJson("/api/v1/products/{$product->id}", [])->assertStatus(401);
        $this->deleteJson("/api/v1/products/{$product->id}")->assertStatus(401);
    }

    public function test_create_product_validation()
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum');

        $response = $this->postJson('/api/v1/products', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'quantity', 'price']);
    }
}
