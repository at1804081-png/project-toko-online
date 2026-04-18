<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>@yield('title', 'TokoBaju - Fashion Store')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('template/css/normalize.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/vendor.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/style.css') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&family=Marcellus&display=swap" rel="stylesheet">

    <!-- Iconify Icons -->
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>

    <style>
        /* Custom fixes for better layout */
        body {
            padding-top: 80px;
        }
        
        .site-header {
            background: #fff !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .product-card {
            border: 1px solid #e0e0e0;
            padding: 15px;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .product-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-5px);
        }
        
        .product-card .image-holder {
            position: relative;
            overflow: hidden;
            margin-bottom: 15px;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f8f8;
        }
        
        .product-card .image-holder img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }
        
        .card-detail h3 {
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }
        
        .item-price {
            font-weight: 600;
            color: #8C907E !important;
        }
        
        footer {
            background: #f8f9fa;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        
        @media (max-width: 768px) {
            .product-card .image-holder {
                height: 200px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    @include('partials.navbar')

    @yield('content')

    @include('partials.footer')

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="{{ asset('template/js/jquery.min.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
