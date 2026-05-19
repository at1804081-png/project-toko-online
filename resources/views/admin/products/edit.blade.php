@extends('layouts.frontend')

@section('title', 'Edit Product')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Edit Product</h2>
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            @error('name')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select id="category_id" name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id)==$category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
            @error('description')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price (Rp)</label>
            <input id="price" type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" min="0" step="0.01" required>
            @error('price')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <hr>
<h5>Product Variants</h5>

@for($i = 0; $i < 5; $i++)
<div class="row mb-2">
    <div class="col-md-4">
        <input type="text" name="variants[{{ $i }}][color]" class="form-control" placeholder="Color">
    </div>

    <div class="col-md-4">
        <input type="text" name="variants[{{ $i }}][size]" class="form-control" placeholder="Size">
    </div>

    <div class="col-md-4">
        <input type="number" name="variants[{{ $i }}][stock]" class="form-control" placeholder="Stock">
    </div>
</div>
@endfor


        <div class="mb-3">
            <label for="image" class="form-label">Product Image</label>
            @if($product->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="120">
                </div>
            @endif
            <input id="image" type="file" name="image" class="form-control" accept="image/*">
            @error('image')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mt-4">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
</div>
@endsection
