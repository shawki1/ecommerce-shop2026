<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();
            
        $latestProducts = Product::where('is_active', true)
            ->latest()
            ->take(12)
            ->get();
            
        $categories = Category::with('products')->take(6)->get();
        
        return view('frontend.home', compact('featuredProducts', 'latestProducts', 'categories'));
    }
}