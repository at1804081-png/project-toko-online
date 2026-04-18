@extends('layouts.frontend')

@section('title', 'TokoBaju - Fashion Store')

@section('content')
<!-- Hero Section -->
<section class="py-5" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 500px;">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-4">KOLEKSI PAKAIAN<br>TERBARU</h1>
                <p class="lead mb-4">Temukan koleksi pakaian berkualitas dengan harga terjangkau</p>
                <a href="{{ route('shop.index') }}" class="btn btn-dark btn-lg px-5 text-uppercase">Shop Now</a>
            </div>
             <div class="col-lg-6 text-center">
                <!-- Gunakan gambar dari template -->
                <img src="{{ asset('template/images/banner-image-6.jpg') }}" alt="Fashion" class="img-fluid rounded" style="max-height: 500px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <iconify-icon icon="mdi:truck-fast-outline" width="48" class="text-primary mb-3"></iconify-icon>
                <h5>Free Shipping</h5>
                <p class="text-muted">Untuk pembelian di atas Rp 500.000</p>
            </div>
            <div class="col-md-4">
                <iconify-icon icon="mdi:shield-check-outline" width="48" class="text-primary mb-3"></iconify-icon>
                <h5>Secure Payment</h5>
                <p class="text-muted">Pembayaran aman dan terpercaya</p>
            </div>
            <div class="col-md-4">
                <iconify-icon icon="mdi:headset" width="48" class="text-primary mb-3"></iconify-icon>
                <h5>24/7 Support</h5>
                <p class="text-muted">Customer service siap membantu</p>
            </div>
        </div>
    </div>
</section>
@endsection
