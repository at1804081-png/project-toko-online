<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Shopping Cart') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Alert Success/Error --}}
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4 shadow-sm" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4 shadow-sm" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if($cart && $cart->items->count() > 0)
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Product</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Variant</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Subtotal</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($cart->items as $item)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                @php $product = $item->productOption->product; @endphp
                                                @if($product->image)
                                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-20 w-20 object-cover rounded shadow-sm mr-4">
                                                @else
                                                    <div class="h-20 w-20 bg-gray-200 rounded flex items-center justify-center mr-4">
                                                        <span class="text-gray-400 text-xs">No Image</span>
                                                    </div>
                                                @endif
                                                <div>
                                                    <a href="{{ route('shop.show', $product->slug) }}" class="font-bold text-gray-900 hover:text-blue-600 transition">
                                                        {{ $product->name }}
                                                    </a>
                                                    <p class="text-xs text-gray-500 mt-1 uppercase tracking-tighter">
                                                        {{ $product->category->name ?? 'Uncategorized' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs font-medium">
                                                {{ $item->productOption->color }} / {{ $item->productOption->size }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{-- FORM UPDATE QUANTITY --}}
                                            <form method="POST" action="{{ route('customer.cart.update', $item->id) }}" class="flex flex-col gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <div class="flex items-center gap-2">
                                                    <input type="number" name="quantity" 
                                                        value="{{ $item->quantity }}" 
                                                        min="1" 
                                                        max="{{ $item->productOption->stock }}"
                                                        onchange="this.form.submit()"
                                                        class="w-16 border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500 text-center text-sm shadow-sm">
                                                    
                                                    <button type="submit" class="hidden sm:inline-block text-blue-600 hover:text-blue-800 text-xs font-semibold uppercase">
                                                        Update
                                                    </button>
                                                </div>
                                                @if($item->productOption->stock <= 5)
                                                    <span class="text-[10px] text-orange-600 font-bold italic">Sisa {{ $item->productOption->stock }}!</span>
                                                @endif
                                            </form>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap font-bold text-blue-700">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{-- FORM DELETE / REMOVE --}}
                                            <form action="{{ route('customer.cart.remove', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                    class="text-red-500 hover:bg-red-50 p-2 rounded-full transition"
                                                    onclick="return confirm('Hapus barang ini dari keranjang?')">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="bg-gray-50 border-t border-gray-200 px-6 py-6">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Total Ringkasan</p>
                                <p class="text-xl font-bold text-gray-800">{{ $cart->items->sum('quantity') }} Produk terpilih</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Total Pembayaran</p>
                                <p class="text-3xl font-extrabold text-blue-600">
                                    Rp {{ number_format($cart->total, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-8 flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('shop.index') }}" 
                                class="flex-1 bg-white border border-gray-300 text-gray-700 text-center font-bold py-3 px-6 rounded-lg hover:bg-gray-50 transition shadow-sm">
                                Lanjut Belanja
                            </a>
                            <a href="{{ route('customer.checkout.index') }}" 
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center font-bold py-3 px-6 rounded-lg transition shadow-md shadow-blue-200">
                                Proses Checkout
                            </a>
                        </div>
                    </div>
                </div>
            @else
                {{-- Empty Cart State --}}
                <div class="bg-white rounded-lg shadow-sm p-16 text-center border-2 border-dashed border-gray-200">
                    <div class="bg-gray-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Keranjang Anda Kosong</h3>
                    <p class="text-gray-500 mb-8 max-w-xs mx-auto">Sepertinya Anda belum memilih produk apa pun. Yuk, mulai belanja sekarang!</p>
                    <a href="{{ route('shop.index') }}" 
                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-10 rounded-full transition shadow-lg">
                        Lihat Produk
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>