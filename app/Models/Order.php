<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    
    protected $fillable = [
        'order_number', 
        'customer_name', 
        'customer_email',
        'customer_phone', 
        'shipping_address', 
        'total_amount', 
        'status'
    ];
    
    // العلاقة مع المنتجات (important!)
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_product')
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }
}