<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'إلكترونيات', 'slug' => 'electronics', 'description' => 'أجهزة إلكترونية حديثة'],
            ['name' => 'ملابس', 'slug' => 'clothing', 'description' => 'ملابس عصرية'],
            ['name' => 'كتب', 'slug' => 'books', 'description' => 'كتب ومؤلفات'],
        ];
        
        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}