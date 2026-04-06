@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-6">
            @if($product->image)
                <img src="{{ asset($product->image) }}" class="img-fluid rounded">
            @endif
        </div>
        <div class="col-md-6">
            <h1>{{ $product->name }}</h1>
            <p class="text-muted">SKU: {{ $product->sku }}</p>
            <h3 class="text-primary">{{ number_format($product->price, 2) }} ر.س</h3>
            
            <div class="mb-3">
                <strong>المخزون:</strong>
                @if($product->stock_quantity > 0)
                    <span class="text-success">متوفر ({{ $product->stock_quantity }} قطعة)</span>
                @else
                    <span class="text-danger">غير متوفر</span>
                @endif
            </div>
            
            <div class="mb-4">
                <h5>الوصف:</h5>
                <p>{{ $product->description }}</p>
            </div>
            
            @if($product->stock_quantity > 0)
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-cart-plus"></i> أضف إلى السلة
                    </button>
                </form>
            @else
                <button class="btn btn-secondary btn-lg" disabled>غير متوفر</button>
            @endif
        </div>
    </div>
    
    @if($relatedProducts->count() > 0)
    <div class="mt-5">
        <h3>منتجات ذات صلة</h3>
        <div class="row mt-3">
            @foreach($relatedProducts as $related)
            <div class="col-md-3">
                <div class="card">
                    @if($related->image)
                        <img src="{{ asset($related->image) }}" class="card-img-top" style="height: 150px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h6>{{ $related->name }}</h6>
                        <p class="text-primary">{{ number_format($related->price, 2) }} ر.س</p>
                        <a href="{{ route('frontend.product.show', $related->slug) }}" class="btn btn-sm btn-outline-primary">عرض</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection