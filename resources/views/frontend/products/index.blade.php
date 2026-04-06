@extends('layouts.app')

@section('title', 'جميع المنتجات')

@section('content')
<div class="container mt-4">
    <div class="row">
        <!-- Sidebar with categories -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5>التصنيفات</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        @foreach($categories as $category)
                        <li class="mb-2">
                            <a href="{{ route('frontend.category', $category->slug) }}" class="text-decoration-none">
                                {{ $category->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Products grid -->
        <div class="col-md-9">
            <h2 class="mb-4">جميع المنتجات</h2>
            <div class="row">
                @forelse($products as $product)
                <div class="col-md-4 mb-4">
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
                @empty
                <div class="col-12">
                    <div class="alert alert-info">لا توجد منتجات حالياً</div>
                </div>
                @endforelse
            </div>
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection