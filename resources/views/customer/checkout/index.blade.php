@extends('layouts.frontend')

@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Checkout</h2>

    <div class="row">

        {{-- FORM CHECKOUT --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Shipping Information</h5>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('customer.checkout.process') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Shipping Address *</label>
                            <textarea 
                                name="shipping_address" 
                                rows="4"
                                class="form-control @error('shipping_address') is-invalid @enderror"
                                required>{{ old('shipping_address') }}</textarea>

                            @error('shipping_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-3">
                            <a href="{{ route('customer.cart.index') }}" class="btn btn-secondary">
                                Back to Cart
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Place Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    
        {{-- ORDER SUMMARY --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order Summary</h5>
                </div>

                <div class="card-body">
                    @php $total = 0; @endphp

                    @foreach($cart->items as $item)
                        @php
                            $subtotal = $item->quantity * $item->productOption->product->price;
                            $total += $subtotal;
                        @endphp

                        <div class="d-flex justify-content-between mb-2">
                            <div>
                                <strong>{{ $item->productOption->product->name }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $item->productOption->color }} / {{ $item->productOption->size }} 
                                    x{{ $item->quantity }}
                                </small>
                            </div>

                            <span class="fw-bold">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total:</span>
                        <span class="text-primary">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection