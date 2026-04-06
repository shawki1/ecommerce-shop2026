@extends('layouts.app')

@section('title', 'تم الطلب بنجاح')

@section('content')
<div class="container mt-5">
    <div class="card text-center">
        <div class="card-body py-5">
            <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
            <h2 class="mt-3">تم استلام طلبك بنجاح!</h2>
            <p class="lead">رقم الطلب: <strong>{{ $order->order_number }}</strong></p>
            <p>سيتم التواصل معك قريباً لتأكيد الطلب.</p>
            <a href="{{ route('home') }}" class="btn btn-primary mt-3">العودة إلى الرئيسية</a>
        </div>
    </div>
</div>
@endsection