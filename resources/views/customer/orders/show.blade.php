<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Order Details - {{ $order->order_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- ORDER INFO -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <h3 class="font-semibold mb-2">Order Information</h3>
                        <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                        <p><strong>Date:</strong> {{ $order->created_at->format('d M Y, H:i') }}</p>
                        <p><strong>Status:</strong> 
                            @switch($order->status)
                                @case('pending')
                                    <span class="px-2 py-1 text-xs bg-yellow-200 text-yellow-800 rounded">Pending</span>
                                    @break
                                @case('paid')
                                    <span class="px-2 py-1 text-xs bg-blue-200 text-blue-800 rounded">Paid</span>
                                    @break
                                @case('shipped')
                                    <span class="px-2 py-1 text-xs bg-purple-200 text-purple-800 rounded">Shipped</span>
                                    @break
                                @case('completed')
                                    <span class="px-2 py-1 text-xs bg-green-200 text-green-800 rounded">Completed</span>
                                    @break
                                @default
                                    <span class="px-2 py-1 text-xs bg-red-200 text-red-800 rounded">Cancelled</span>
                            @endswitch
                        </p>
                    </div>

                    <div>
                        <h3 class="font-semibold mb-2">Shipping Address</h3>
                        <p>{{ $order->shipping_address ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- ORDER ITEMS -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Variant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">

                        @forelse($order->items as $item)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        @if(optional($item->productOption->product)->image)
                                            <img 
                                                src="{{ asset('storage/' . $item->productOption->product->image) }}" 
                                                class="h-12 w-12 object-cover rounded mr-3"
                                            >
                                        @endif

                                        <span>
                                            {{ optional($item->productOption->product)->name ?? 'Produk tidak ditemukan' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    {{ optional($item->productOption)->color ?? '-' }} / 
                                    {{ optional($item->productOption)->size ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $item->quantity }}
                                </td>

                                <td class="px-6 py-4">
                                    Rp {{ number_format($item->price_at_purchase, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 font-semibold">
                                    Rp {{ number_format($item->quantity * $item->price_at_purchase, 0, ',', '.') }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-gray-500">
                                    Tidak ada item dalam pesanan
                                </td>
                            </tr>
                        @endforelse

                        <!-- TOTAL -->
                        <tr class="bg-gray-50 font-bold">
                            <td colspan="4" class="px-6 py-4 text-right">Total:</td>
                            <td class="px-6 py-4 text-blue-600 text-lg">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- BACK BUTTON -->
            <div class="mt-6">
                <a href="{{ route('customer.orders.index') }}" class="text-blue-600 hover:underline">
                    ← Back to Orders
                </a>
            </div>

        </div>
    </div>
</x-app-layout>