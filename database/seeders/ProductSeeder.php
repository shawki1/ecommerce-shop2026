<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'هاتف ذكي',
                'slug' => 'smartphone',
                'description' => 'هاتف ذكي بأحدث المواصفات',
                'price' => 1999.00,
                'stock_quantity' => 50,
                'sku' => 'PHONE001',
                'category_id' => 1,
                'is_active' => true
            ],
            [
                'name' => 'قميص قطني',
                'slug' => 'cotton-shirt',
                'description' => 'قميص قطني مريح',
                'price' => 149.00,
                'stock_quantity' => 100,
                'sku' => 'SHIRT001',
                'category_id' => 2,
                'is_active' => true
            ],
        ];
        
        foreach ($products as $product) {
            Product::create($product);
        }
    }
}