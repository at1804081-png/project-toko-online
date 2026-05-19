@extends('layouts.frontend')

@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Checkout</h2>

    <div class="row">

        {{-- FORM CHECKOUT --}}
        <div class="col-md-8">

            {{-- DAFTAR PRODUK DI CART --}}
            @foreach($cart->items as $item)
                @php
                    $subtotal = $item->quantity * $item->productOption->product->price;
                @endphp
            <div class="card mb-3">
                <div class="card-body">
                    <form action="{{ route('customer.cart.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="row align-items-center">

                            {{-- NAMA PRODUK --}}
                            <div class="col-md-4">
                                <strong>{{ $item->productOption->product->name }}</strong><br>
                                <small class="text-muted">
                                    Rp {{ number_format($item->productOption->product->price, 0, ',', '.') }}
                                </small>
                            </div>

                            {{-- COLOR & SIZE --}}
                            <div class="col-md-3">
                                <select name="product_option_id" class="form-control form-control-sm">
                                    @foreach($item->productOption->product->options as $option)
                                        <option value="{{ $option->id }}"
                                            {{ $option->id == $item->productOption->id ? 'selected' : '' }}>
                                            {{ $option->color }} / {{ $option->size }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- QUANTITY --}}
                            <div class="col-md-2">
                                <input type="number"
                                    name="quantity"
                                    value="{{ $item->quantity }}"
                                    min="1"
                                    max="{{ $item->productOption->stock }}"
                                    class="form-control form-control-sm">
                            </div>

                            {{-- SUBTOTAL --}}
                            <div class="col-md-2 text-end">
                                <small>Rp {{ number_format($subtotal, 0, ',', '.') }}</small>
                            </div>

                            {{-- TOMBOL UPDATE & HAPUS --}}
                            <div class="col-md-1 text-end">
                                <button type="submit" class="btn btn-sm btn-primary mb-1" title="Update">
                                    ✓
                                </button>
                            </div>

                        </div>
                    </form>

                    {{-- FORM HAPUS ITEM --}}
                    <form action="{{ route('customer.cart.remove', $item->id) }}" method="POST" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Hapus produk ini dari keranjang?')">
                            Hapus
                        </button>
                    </form>

                </div>
            </div>
            @endforeach

            {{-- SHIPPING INFORMATION --}}
            <div class="card mt-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informasi Pengiriman</h5>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('customer.checkout.process') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Pengiriman *</label>
                            <textarea
                                name="shipping_address"
                                rows="4"
                                placeholder="Masukkan alamat lengkap pengiriman..."
                                class="form-control @error('shipping_address') is-invalid @enderror"
                                required>{{ old('shipping_address') }}</textarea>

                            @error('shipping_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-3">
                            <a href="{{ route('customer.cart.index') }}" class="btn btn-secondary">
                                ← Kembali ke Keranjang
                            </a>

                            <button type="submit" class="btn btn-success">
                                Buat Pesanan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        {{-- ORDER SUMMARY --}}
        <div class="col-md-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Ringkasan Pesanan</h5>
                </div>

                <div class="card-body">

                    @foreach($cart->items as $item)
                        @php
                            $subtotal = $item->quantity * $item->productOption->product->price;
                        @endphp
                        <div class="d-flex justify-content-between mb-2">
                            <div>
                                <strong>{{ $item->productOption->product->name }}</strong><br>
                                <small class="text-muted">
                                    {{ $item->productOption->color }} /
                                    {{ $item->productOption->size }}
                                    x{{ $item->quantity }}
                                </small>
                            </div>
                            <span class="ms-2 text-nowrap">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                        <hr class="my-2">
                    @endforeach

                    <div class="d-flex justify-content-between fw-bold fs-5 mt-2">
                        <span>Total:</span>
                        <span class="text-primary">
                            Rp {{ number_format($cart->total, 0, ',', '.') }}
                        </span>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection