<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
                    <!-- Product Image -->
                    <div>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                alt="{{ $product->name }}" 
                                class="w-full h-96 object-cover rounded-lg">
                        @else
                            <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center">
                                <span class="text-gray-400 text-xl">No Image</span>
                            </div>
                        @endif
                    </div>

                    <!-- Product Info -->
                    <div>
                        <h1 class="text-3xl font-bold mb-2">{{ $product->name }}</h1>
                        <p class="text-gray-600 mb-4">{{ $product->category->name }}</p>
                        <p class="text-3xl font-bold text-blue-600 mb-6">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        

                        @if($product->description)
                            <div class="mb-6">
                                <h3 class="font-semibold mb-2">Description:</h3>
                                <p class="text-gray-700">{{ $product->description }}</p>
                            </div>
                        @endif


                            

                        @auth
                            <!-- Add to Cart Form -->
                            <form method="POST" action="{{ route('customer.cart.add') }}" >
                                @csrf
                                <input type="hidden" name="product_option_id" id="product_option_id">
                                <input type="hidden" name="selected_color" id="selected_color">
                                <input type="hidden" name="selected_size" id="selected_size">

                                <div class="mb-4">
                                    <label class="block font-semibold mb-2">Color:</label>
                                    <div class="flex gap-2">
                                        @foreach($colors as $color)
                                            <button type="button" 
                                                class="color-btn px-4 py-2 border rounded hover:bg-gray-100"
                                                data-color="{{ $color }}">
                                                {{ $color }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="block font-semibold mb-2">Size:</label>
                                    <div class="flex gap-2">
                                        @foreach($sizes as $size)
                                            <button type="button" 
                                                class="size-btn px-4 py-2 border rounded hover:bg-gray-100"
                                                data-size="{{ $size }}">
                                                {{ $size }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="block font-semibold mb-2">Quantity:</label>
                                    <input type="number" name="quantity" id="quantity" 
                                        min="1" value="1" 
                                        class="w-32 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md">
                                    <p class="text-sm text-gray-600 mt-1">
                                        Stock: <span id="stock-display">Select color & size</span>
                                    </p>
                                </div>

                                <button type="submit" 
                                    id="addToCartBtn"
                                    disabled
                                    class="w-full bg-blue-500 text-white font-bold py-3 px-6 rounded hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed">
                                    Add to Cart
                                </button>
                            </form>
                        @else
                            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                                <a href="{{ route('login') }}" class="font-semibold underline">Login</a> to add this product to cart
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    @auth
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            let selectedColor = null;
            let selectedSize = null;
            let currentStock = 0;
            const stockDisplay = document.getElementById('stock-display');
            const productOptionInput = document.getElementById('product_option_id');
            const selectedColorInput = document.getElementById('selected_color');
            const selectedSizeInput = document.getElementById('selected_size');
            const quantityInput = document.getElementById('quantity');
            const addToCartBtn = document.getElementById('addToCartBtn');

            function resetSelection() {
                productOptionInput.value = '';
                selectedColorInput.value = '';
                selectedSizeInput.value = '';
                addToCartBtn.disabled = true;
                quantityInput.removeAttribute('max');
                quantityInput.disabled = true;
            }

            function updateSelection(buttons, value) {
                buttons.forEach(b => b.classList.remove('bg-blue-500', 'text-white'));
                value.classList.add('bg-blue-500', 'text-white');
            }

            document.querySelectorAll('.color-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    updateSelection(document.querySelectorAll('.color-btn'), this);
                    selectedColor = this.dataset.color;
                    selectedColorInput.value = selectedColor;
                    checkStock();
                });
            });

            document.querySelectorAll('.size-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    updateSelection(document.querySelectorAll('.size-btn'), this);
                    selectedSize = this.dataset.size;
                    selectedSizeInput.value = selectedSize;
                    checkStock();
                });
            });

            function checkStock() {
                if (!selectedColor || !selectedSize) {
                    stockDisplay.textContent = 'Select color & size';
                    resetSelection();
                    return;
                }

                stockDisplay.textContent = 'Checking stock...';
                addToCartBtn.disabled = true;

                fetch('{{ route('shop.stock', $product) }}?size=' + encodeURIComponent(selectedSize) + '&color=' + encodeURIComponent(selectedColor))
                    .then(res => {
                        if (!res.ok) {
                            throw new Error('Stock request failed');
                        }
                        return res.json();
                    })
                    .then(data => {
                        currentStock = Number(data.stock || 0);
                        productOptionInput.value = data.option_id || '';
                        quantityInput.max = currentStock;
                        quantityInput.value = Math.min(Math.max(Number(quantityInput.value), 1), currentStock || 1);

                        if (currentStock > 0 && data.option_id) {
                            stockDisplay.textContent = currentStock + ' available';
                            addToCartBtn.disabled = false;
                            quantityInput.disabled = false;
                        } else {
                            stockDisplay.textContent = 'Out of stock';
                            resetSelection();
                        }
                    })
                    .catch(() => {
                        stockDisplay.textContent = 'Unable to load stock';
                        resetSelection();
                    });
            }

            resetSelection();
        });
    </script>
    @endauth
</x-app-layout>
s