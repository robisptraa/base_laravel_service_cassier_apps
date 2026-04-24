<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsTest extends TestCase
{
    use RefreshDatabase;

    protected function adminToken()
    {
        $user = User::factory()->create(['role' => 'admin']);
        return auth('api')->login($user);
    }

    protected function cashierToken()
    {
        $user = User::factory()->create(['role' => 'cashier']);
        return auth('api')->login($user);
    }

    public function test_admin_can_create_product()
    {
        $category = Category::create(['name' => 'Coffee']);
        $token = $this->adminToken();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/products', [
                             'name' => 'Flat White',
                             'price' => 30000,
                             'category_id' => $category->id,
                             'image_url' => '☕',
                         ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('products', ['name' => 'Flat White']);
    }

    public function test_cashier_cannot_create_product()
    {
        $category = Category::create(['name' => 'Coffee']);
        $token = $this->cashierToken();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/products', [
                             'name' => 'Unauthorized Product',
                             'price' => 10000,
                             'category_id' => $category->id,
                         ]);

        $response->assertStatus(403);
    }

    public function test_shared_can_list_products()
    {
        $category = Category::create(['name' => 'Coffee']);
        Product::create(['name' => 'P1', 'price' => 10, 'category_id' => $category->id]);
        
        $token = $this->cashierToken();
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->getJson('/api/products');

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data');
    }
}
