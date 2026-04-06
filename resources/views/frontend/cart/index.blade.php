@extends('layouts.app')

@section('title', 'سلة التسوق')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">سلة التسوق</h2>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    @if(!empty($cart) && count($cart) > 0)
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>المنتج</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>المجموع</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $id => $item)
                <tr>
                    <td>
                        @if(isset($item['image']))
                            <img src="{{ asset($item['image']) }}" width="50">
                        @endif
                        {{ $item['name'] }}
                    </td>
                    <td>{{ number_format($item['price'], 2) }} ر.س</td>
                    <td>
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" style="width: 60px;">
                            <button type="submit" class="btn btn-sm btn-primary">تحديث</button>
                        </form>
                    </td>
                    <td>{{ number_format($item['price'] * $item['quantity'], 2) }} ر.س</td>
                    <td>
                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end fw-bold">الإجمالي:</td>
                    <td colspan="2" class="fw-bold text-primary">{{ number_format($total, 2) }} ر.س</td>
                </tr>
            </tfoot>
        </table>
        
        <div class="d-flex justify-content-between">
            <form action="{{ route('cart.clear') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">تفريغ السلة</button>
            </form>
            <a href="{{ route('checkout.index') }}" class="btn btn-success btn-lg">إتمام الشراء</a>
        </div>
    @else
        <div class="alert alert-info text-center">
            سلة التسوق فارغة
            <br>
            <a href="{{ route('frontend.products') }}" class="btn btn-primary mt-3">تسوق الآن</a>
        </div>
    @endif
</div>
@endsection