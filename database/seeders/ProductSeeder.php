<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductOption;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Create test user
        User::firstOrCreate([
            'email' => 'test@example.com'
        ], [
            'name' => 'Test User',
            'password' => bcrypt('password'),
        ]);

        // Create categories
        $category = Category::firstOrCreate([
            'name' => 'Clothing',
            'slug' => 'clothing'
        ]);

        // Create a product
        $product = Product::firstOrCreate([
            'slug' => 'test-t-shirt'
        ], [
            'name' => 'Test T-Shirt',
            'category_id' => $category->id,
            'description' => 'A test t-shirt',
            'price' => 50000,
            'image' => null,
        ]);

        // Create options
        ProductOption::firstOrCreate([
            'product_id' => $product->id,
            'size' => 'M',
            'color' => 'Red',
        ], [
            'stock' => 10,
        ]);

        ProductOption::firstOrCreate([
            'product_id' => $product->id,
            'size' => 'L',
            'color' => 'Blue',
        ], [
            'stock' => 5,
        ]);
    }
}