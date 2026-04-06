@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">المنتجات</h5>
                <h2>{{ $totalProducts }}</h2>
                <p>منتج مسجل</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">التصنيفات</h5>
                <h2>{{ $totalCategories }}</h2>
                <p>تصنيف</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">الطلبات</h5>
                <h2>{{ $totalOrders }}</h2>
                <p>طلب</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">مخزون منخفض</h5>
                <h2>{{ $lowStock }}</h2>
                <p>منتج</p>
            </div>
        </div>
    </div>
</div>
@endsection