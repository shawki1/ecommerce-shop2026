<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        // تحميل المنتجات المرتبطة بالطلب
        $order->load('products');
        return view('admin.orders.show', compact('order'));
    }
    
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);
        
        $order->update(['status' => $request->status]);
        
        return redirect()->route('admin.orders.index')
            ->with('success', 'تم تحديث حالة الطلب بنجاح');
    }
    
    public function destroy(Order $order)
    {
        // حذف العلاقات أولاً
        $order->products()->detach();
        $order->delete();
        
        return redirect()->route('admin.orders.index')
            ->with('success', 'تم حذف الطلب بنجاح');
    }
}