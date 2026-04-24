<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosTest extends TestCase
{
    use RefreshDatabase;

    protected function cashierToken()
    {
        $user = User::factory()->create(['role' => 'cashier']);
        return auth('api')->login($user);
    }

    public function test_cashier_can_checkout()
    {
        $category = Category::create(['name' => 'Food']);
        $product = Product::create([
            'name' => 'Sandwich',
            'price' => 15000,
            'category_id' => $category->id,
        ]);

        $token = $this->cashierToken();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/checkout', [
                             'items' => [
                                 ['product_id' => $product->id, 'quantity' => 2]
                             ]
                         ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('orders', ['total_amount' => 30000]);
        $this->assertDatabaseHas('order_items', ['product_id' => $product->id, 'quantity' => 2]);
    }

    public function test_checkout_fails_with_invalid_product()
    {
        $token = $this->cashierToken();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/checkout', [
                             'items' => [
                                 ['product_id' => 999, 'quantity' => 1]
                             ]
                         ]);

        $response->assertStatus(422);
    }
}
