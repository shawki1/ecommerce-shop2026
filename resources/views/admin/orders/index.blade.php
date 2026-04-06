@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>إدارة الطلبات</h3>
    </div>
    <div class="card-body">
        @php
            $orders = \App\Models\Order::latest()->get();
        @endphp
        
        @if($orders->count() > 0)
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>رقم الطلب</th>
                        <th>العميل</th>
                        <th>الهاتف</th>
                        <th>المجموع</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer_name }}<br><small>{{ $order->customer_email }}</small></td>
                        <td>{{ $order->customer_phone }}</td>
                        <td>{{ number_format($order->total_amount, 2) }} ر.س</td>
                        <td>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning">قيد الانتظار</span>
                            @elseif($order->status == 'processing')
                                <span class="badge bg-info">قيد المعالجة</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success">مكتمل</span>
                            @else
                                <span class="badge bg-danger">ملغي</span>
                            @endif
                        </td>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-info">عرض</a>
                            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-warning">
                <strong>لا توجد طلبات!</strong> قم بإنشاء طلب جديد من المتجر.
            </div>
        @endif
    </div>
</div>
@endsection