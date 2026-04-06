@extends('layouts.app')

@section('title', 'إنهاء الطلب')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>معلومات الشحن</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">الاسم الكامل *</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني *</label>
                            <input type="email" name="customer_email" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">رقم الهاتف *</label>
                            <input type="tel" name="customer_phone" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">عنوان الشحن *</label>
                            <textarea name="shipping_address" class="form-control" rows="3" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-success btn-lg w-100">تأكيد الطلب</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h4>ملخص الطلب</h4>
                </div>
                <div class="card-body">
                    @if(!empty($cart) && count($cart) > 0)
                        @foreach($cart as $item)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                            <span>{{ number_format($item['price'] * $item['quantity'], 2) }} ر.س</span>
                        </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>الإجمالي:</span>
                            <span class="text-primary">{{ number_format($total, 2) }} ر.س</span>
                        </div>
                    @else
                        <div class="alert alert-danger">
                            السلة فارغة! <a href="{{ route('frontend.products') }}">تسوق الآن</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('checkout-form')?.addEventListener('submit', function(e) {
        console.log('تم إرسال النموذج');
    });
</script>
@endsection