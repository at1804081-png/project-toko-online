<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Orders
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert --}}
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg overflow-hidden">

                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left">Order</th>
                            <th class="px-6 py-3 text-left">Tanggal</th>
                            <th class="px-6 py-3 text-left">Total</th>
                            <th class="px-6 py-3 text-left">Status</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr class="border-t">
                                <td class="px-6 py-4 font-semibold">
                                    {{ $order->order_number ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ optional($order->created_at)->format('d M Y H:i') }}
                                </td>

                                <td class="px-6 py-4">
                                    Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4">
                                    @switch($order->status)
                                        @case('pending')
                                            <span class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded text-xs">Pending</span>
                                            @break
                                        @case('paid')
                                            <span class="bg-blue-200 text-blue-800 px-2 py-1 rounded text-xs">Paid</span>
                                            @break
                                        @case('shipped')
                                            <span class="bg-purple-200 text-purple-800 px-2 py-1 rounded text-xs">Shipped</span>
                                            @break
                                        @case('completed')
                                            <span class="bg-green-200 text-green-800 px-2 py-1 rounded text-xs">Completed</span>
                                            @break
                                        @default
                                            <span class="bg-red-200 text-red-800 px-2 py-1 rounded text-xs">Cancelled</span>
                                    @endswitch
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('customer.orders.show', $order->id) }}"
                                       class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 text-gray-500">
                                    Belum ada pesanan<br>
                                    <a href="{{ route('shop.index') }}" class="text-blue-600 font-bold">
                                        Mulai Belanja
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                @if(isset($orders) && method_exists($orders, 'links'))
                    <div class="p-4">
                        {{ $orders->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>