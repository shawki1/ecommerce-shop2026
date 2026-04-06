<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'price', 'compare_price',
        'stock_quantity', 'sku', 'image', 'gallery', 'category_id',
        'is_active', 'is_featured'
    ];
    
    protected $casts = [
        'gallery' => 'array',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean'
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
  public function orders()
{
    return $this->belongsToMany(Order::class)
                ->withPivot('quantity', 'price');
}
}