<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Product;

class ProductFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_product()
    {
        $payload = [
            'name' => 'Test Product ' . rand(1, 1000),
            'price' => 100000,
            'stock' => 10,
            'category' => 'Electronics',
            'description' => 'Test Description'
        ];

        $response = $this->postJson('/api/v1/products', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.name', $payload['name']);
                 
        $this->assertDatabaseHas('products', ['name' => $payload['name']]);
    }

    public function test_can_show_product()
    {
        $product = Product::create([
            'name' => 'Show Product',
            'price' => 50000,
            'stock' => 5,
            'category' => 'Electronics'
        ]);

        $response = $this->getJson("/api/v1/products/{$product->id}");
        
        $response->assertStatus(200)
                 ->assertJsonPath('data.id', $product->id);
    }

    public function test_can_update_product()
    {
        $product = Product::create([
            'name' => 'Update Product',
            'price' => 50000,
            'stock' => 5,
            'category' => 'Electronics'
        ]);

        $payload = [
            'price' => 150000,
            'stock' => 5
        ];

        $response = $this->putJson("/api/v1/products/{$product->id}", $payload);

        $response->assertStatus(200)
                 ->assertJsonPath('data.price', 150000);
                 
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'price' => 150000
        ]);
    }

    public function test_can_delete_product()
    {
        $product = Product::create([
            'name' => 'Delete Product',
            'price' => 50000,
            'stock' => 5,
            'category' => 'Electronics'
        ]);

        $response = $this->deleteJson("/api/v1/products/{$product->id}");

        $response->assertStatus(200);
        
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_can_list_products()
    {
        Product::create([
            'name' => 'List Test Product',
            'price' => 50000,
            'stock' => 20,
            'category' => 'Electronics'
        ]);

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200)
                 ->assertJsonStructure(['data', 'total']);
    }
}
