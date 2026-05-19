<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Product Detail') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if(session('success'))
                        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="grid gap-6 lg:grid-cols-3">
                        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $product->name }}</h3>
                            <p class="mt-2 text-sm text-gray-600">Category: {{ $product->category->name ?? 'Uncategorized' }}</p>
                            <p class="mt-2 text-sm text-gray-600">Price: Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <p class="mt-2 text-sm text-gray-600">Slug: {{ $product->slug }}</p>
                            <p class="mt-4 text-sm text-gray-700">{{ $product->description ?? 'No description provided.' }}</p>
                        </div>

                        <div class="lg:col-span-2 rounded-2xl border border-gray-200 bg-white p-6">
                            <div class="flex flex-col gap-6">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Product Image</h3>
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="mt-4 h-64 w-full rounded-xl object-cover" />
                                    @else
                                        <div class="mt-4 flex h-64 items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50 text-gray-400">
                                            No image available
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Variants</h3>
                                    @if($product->options->isEmpty())
                                        <p class="mt-3 text-sm text-gray-500">No size/color options added yet.</p>
                                    @else
                                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                            @foreach($product->options as $option)
                                                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4">
                                                    <div class="text-sm text-gray-500">Size / Color</div>
                                                    <div class="mt-2 text-xl font-bold text-gray-900">{{ $option->size }} / {{ $option->color }}</div>
                                                    <div class="mt-2 text-sm text-gray-600">Stock: {{ $option->stock }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
    <form method="POST" action="{{ route('customer.cart.add') }}">
    @csrf

    <!-- COLOR -->
    <select id="color" class="form-control mb-2">
        <option value="">Pilih Color</option>
        @foreach($product->options->pluck('color')->unique() as $color)
            <option value="{{ $color }}">{{ $color }}</option>
        @endforeach
    </select>

    <!-- SIZE -->
    <select name="product_option_id" id="size" class="form-control mb-2">
        <option value="">Pilih Size</option>
        @foreach($product->options as $option)
            <option value="{{ $option->id }}" data-color="{{ $option->color }}">
                {{ $option->size }} (Stock: {{ $option->stock }})
            </option>
        @endforeach
    </select>

    <!-- QTY -->
    <input type="number" name="quantity" value="1" min="1" class="form-control mb-2">

    <button class="btn btn-primary w-100">Add to Cart</button>
</form>
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.products.index') }}" class="rounded-xl border border-gray-300 bg-white px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">Back to Products</a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">Edit Product</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>