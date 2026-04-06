@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>تفاصيل الطلب: {{ $order->order_number }}</h3>
            </div>
            <div class="card-body">
                @if($order->products && $order->products->count() > 0)
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>المنتج</th>
                            <th>السعر</th>
                            <th>الكمية</th>
                            <th>المجموع</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->products as $product)
                        <tr>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <br>
                                <small>SKU: {{ $product->sku }}</small>
                            </td>
                            <td>{{ number_format($product->pivot->price, 2) }} ر.س</td>
                            <td>{{ $product->pivot->quantity }}</td>
                            <td>{{ number_format($product->pivot->price * $product->pivot->quantity, 2) }} ر.س</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-active">
                            <td colspan="3" class="text-end fw-bold">الإجمالي الكلي:</td>
                            <td class="fw-bold text-primary">{{ number_format($order->total_amount, 2) }} ر.س</td>
                        </tr>
                    </tfoot>
                </table>
                @else
                <div class="alert alert-danger">
                    <strong>خطأ!</strong> لا توجد منتجات مرتبطة بهذا الطلب.
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h5>معلومات العميل</h5>
            </div>
            <div class="card-body">
                <p><strong>الاسم:</strong> {{ $order->customer_name }}</p>
                <p><strong>البريد:</strong> {{ $order->customer_email }}</p>
                <p><strong>الهاتف:</strong> {{ $order->customer_phone }}</p>
                <p><strong>العنوان:</strong> {{ $order->shipping_address }}</p>
                <p><strong>التاريخ:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h5>تحديث حالة الطلب</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <select name="status" class="form-control mb-2">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>قيد المعالجة</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>مكتمل</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                    </select>
                    <button type="submit" class="btn btn-primary w-100">تحديث الحالة</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection