<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@organicbangladesh.com',
            'password' => bcrypt('password'),
            'phone' => '017XXXXXXXX',
            'role' => 'admin',
        ]);

        // Create regular user
        User::create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => bcrypt('password'),
            'phone' => '018XXXXXXXX',
            'role' => 'customer',
        ]);

        // Create categories
        $categories = [
            ['name' => 'Organic Vegetables', 'slug' => 'organic-vegetables'],
            ['name' => 'Organic Fruits', 'slug' => 'organic-fruits'],
            ['name' => 'Organic Spices', 'slug' => 'organic-spices'],
            ['name' => 'Organic Rice', 'slug' => 'organic-rice'],
            ['name' => 'Organic Honey', 'slug' => 'organic-honey'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => $category['slug'],
                'description' => 'Fresh organic ' . strtolower($category['name']),
                'status' => true,
            ]);
        }

        // Create products
        $products = [
            [
                'name' => 'Organic Tomato',
                'slug' => 'organic-tomato',
                'regular_price' => 120,
                'sale_price' => 100,
                'category_id' => 1,
                'image' => 'products/tomato.jpg',
            ],
            [
                'name' => 'Organic Mango',
                'slug' => 'organic-mango',
                'regular_price' => 300,
                'category_id' => 2,
                'image' => 'products/mango.jpg',
            ],
            // Add more products...
        ];

        foreach ($products as $product) {
            Product::create([
                'name' => $product['name'],
                'slug' => $product['slug'],
                'short_description' => 'Fresh organic ' . $product['name'],
                'description' => 'Certified organic ' . $product['name'] . ' grown without chemicals or pesticides.',
                'regular_price' => $product['regular_price'],
                'sale_price' => $product['sale_price'] ?? null,
                'sku' => 'OB-' . strtoupper(uniqid()),
                'stock_status' => 'in_stock',
                'quantity' => 100,
                'image' => $product['image'],
                'category_id' => $product['category_id'],
            ]);
        }
    }
}