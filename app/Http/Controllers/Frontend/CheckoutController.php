<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'سلة التسوق فارغة');
        }
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('frontend.checkout.index', compact('cart', 'total'));
    }
    
    public function store(Request $request)
    {
        // جلب السلة
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'سلة التسوق فارغة');
        }
        
        // التحقق من البيانات
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string'
        ]);
        
        // حساب المجموع
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        // 1. إنشاء الطلب
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'total_amount' => $total,
            'status' => 'pending'
        ]);
        
        // 2. إضافة المنتجات إلى الطلب (هذا هو الجزء المهم)
        foreach ($cart as $productId => $item) {
            // التحقق من وجود المنتج
            $product = Product::find($productId);
            
            if ($product) {
                // إضافة المنتج إلى جدول order_product
                $order->products()->attach($productId, [
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);
            }
        }
        
        // 3. تفريغ السلة
        session()->forget('cart');
        
        // 4. التوجيه إلى صفحة النجاح
        return redirect()->route('checkout.success', $order->order_number)
            ->with('success', 'تم إتمام الطلب بنجاح');
    }
    
    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        return view('frontend.checkout.success', compact('order'));
    }
}