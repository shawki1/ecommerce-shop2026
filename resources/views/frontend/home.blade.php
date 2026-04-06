@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
<div class="container mt-4">
    <!-- Banner -->
    <div class="bg-primary text-white text-center p-5 rounded mb-5">
        <h1>مرحباً بك في متجري</h1>
        <p>أفضل العروض والمنتجات بأعلى جودة</p>
    </div>
    
    <!-- المنتجات المميزة -->
    @if($featuredProducts->count() > 0)
    <h2 class="mb-4">منتجات مميزة</h2>
    <div class="row">
        @foreach($featuredProducts as $product)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                @if($product->image)
                    <img src="{{ asset($product->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text text-primary fw-bold">{{ number_format($product->price, 2) }} ر.س</p>
                    <a href="{{ route('frontend.product.show', $product->slug) }}" class="btn btn-primary">عرض التفاصيل</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
    
    <!-- أحدث المنتجات -->
    <h2 class="mb-4 mt-5">أحدث المنتجات</h2>
    <div class="row">
        @foreach($latestProducts as $product)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                @if($product->image)
                    <img src="{{ asset($product->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text text-primary fw-bold">{{ number_format($product->price, 2) }} ر.س</p>
                    <a href="{{ route('frontend.product.show', $product->slug) }}" class="btn btn-outline-primary">عرض التفاصيل</a>
                </div>
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-primary btn-sm mt-2">أضف للسلة</button>
</form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection