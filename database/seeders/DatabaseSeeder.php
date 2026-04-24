<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users
        \App\Models\User::factory()->create([
            'name' => 'Admin POS',
            'email' => 'admin@pos.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Cashier POS',
            'email' => 'cashier@pos.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'cashier',
        ]);

        // Categories
        $categories = [
            'Coffee' => \App\Models\Category::create(['name' => 'Coffee']),
            'Tea' => \App\Models\Category::create(['name' => 'Tea']),
            'Pastry' => \App\Models\Category::create(['name' => 'Pastry']),
            'Food' => \App\Models\Category::create(['name' => 'Food']),
        ];

        // Products from Dummy Data
        $products = [
            ['name' => 'Caffe Latte', 'price' => 25000, 'category' => 'Coffee', 'imageUrl' => '☕', 'color' => '#8D6E63'],
            ['name' => 'Cappuccino', 'price' => 28000, 'category' => 'Coffee', 'imageUrl' => '☕', 'color' => '#6D4C41'],
            ['name' => 'Espresso', 'price' => 20000, 'category' => 'Coffee', 'imageUrl' => '☕', 'color' => '#4E342E'],
            ['name' => 'Matcha Latte', 'price' => 30000, 'category' => 'Tea', 'imageUrl' => '🍵', 'color' => '#66BB6A'],
            ['name' => 'Iced Americano', 'price' => 22000, 'category' => 'Coffee', 'imageUrl' => '🧊', 'color' => '#78909C'],
            ['name' => 'Croissant', 'price' => 20000, 'category' => 'Pastry', 'imageUrl' => '🥐', 'color' => '#FFB74D'],
            ['name' => 'Chocolate Donut', 'price' => 15000, 'category' => 'Pastry', 'imageUrl' => '🍩', 'color' => '#F06292'],
            ['name' => 'Club Sandwich', 'price' => 35000, 'category' => 'Food', 'imageUrl' => '🥪', 'color' => '#FFCA28'],
            ['name' => 'Caesar Salad', 'price' => 30000, 'category' => 'Food', 'imageUrl' => '🥗', 'color' => '#9CCC65'],
        ];

        foreach ($products as $p) {
            \App\Models\Product::create([
                'name' => $p['name'],
                'price' => $p['price'],
                'category_id' => $categories[$p['category']]->id,
                'image_url' => $p['imageUrl'],
                'color' => $p['color'],
            ]);
        }
    }
}
