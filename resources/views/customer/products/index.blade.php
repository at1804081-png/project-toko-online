@include('layouts.navigation')

@extends('layouts.frontend')

@section('title', 'Shop - TokoBaju')

@section('content')
<!-- Page Header -->

<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="display-5 fw-bold mb-2">Shop Our Collection</h1>
                <p class="text-muted">Temukan koleksi pakaian terbaik kami</p>
            </div>
        </div>
    </div>
</section>

<!-- Shop Section -->
<section class="py-5">
    <div class="container">
        <!-- Filter & Search -->
        <div class="row mb-4">
            <div class="col-12">
                <form method="GET" action="{{ route('shop.index') }}" class="row g-3">
                    <div class="col-md-5">
                        <input type="text" name="search" 
                            class="form-control" 
                            placeholder="Search products..." 
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ $category->products_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-dark w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card">
                        <div class="image-holder">
                            <a href="{{ route('shop.show', $product->slug) }}">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                        alt="{{ $product->name }}" 
                                        class="img-fluid">
                                @else
                                    <img src="https://via.placeholder.com/300x300/8C907E/ffffff?text=No+Image" 
                                        alt="No Image" 
                                        class="img-fluid">
                                @endif
                            </a>
                        </div>
                        <div class="card-detail">
                            <h3 class="text-uppercase mb-2">
                                <a href="{{ route('shop.show', $product->slug) }}" class="text-dark text-decoration-none">
                                    {{ Str::limit($product->name, 30) }}
                                </a>
                            </h3>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="item-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <a href="{{ route('shop.show', $product->slug) }}" class="btn btn-sm btn-outline-dark">
                                    View
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center py-5">
                        <h4>No products found</h4>
                        <p class="mb-0">Try adjusting your search or filter criteria</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="row mt-5">
                <div class="col-12 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
