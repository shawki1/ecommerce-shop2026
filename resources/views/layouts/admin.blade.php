<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>لوحة التحكم - متجري</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Tahoma', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            display: block;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .sidebar i {
            margin-left: 10px;
        }
        .content {
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- القائمة الجانبية -->
            <div class="col-md-2 sidebar p-0">
                <div class="text-center py-4">
                    <h4 class="text-white">متجري</h4>
                </div>
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-chart-line"></i> الرئيسية
                </a>
                <a href="{{ route('admin.products.index') }}">
                    <i class="fas fa-box"></i> المنتجات
                </a>
                <a href="{{ route('admin.categories.index') }}">
                    <i class="fas fa-tags"></i> التصنيفات
                </a>
                <a href="#">
                    <i class="fas fa-shopping-cart"></i> الطلبات
                </a>
                <a href="{{ route('admin.orders.index') }}">
    <i class="fas fa-shopping-cart"></i> الطلبات
</a>
                
            </div>
            
            <!-- المحتوى الرئيسي -->
            <div class="col-md-10 content">
                <nav class="navbar navbar-light bg-light mb-4">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1">مرحباً بك في لوحة التحكم</span>
                    </div>
                </nav>
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>