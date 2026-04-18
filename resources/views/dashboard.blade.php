<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="rounded-3xl border border-gray-200 bg-gray-50 p-8 shadow-sm">
                        <div class="mb-6">
                            <h1 class="text-3xl font-bold text-gray-900">Welcome back, {{ auth()->user()->name }}!</h1>
                            <p class="mt-3 text-gray-600">Ini adalah halaman dashboard Anda. Lanjutkan belanja atau cek pesanan terbaru dari menu di bawah.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <a href="{{ route('shop.index') }}" class="block rounded-2xl border border-gray-200 bg-white p-5 transition hover:shadow-lg">
                                <div class="text-sm font-semibold text-blue-600 uppercase tracking-[0.2em]">Shop</div>
                                <div class="mt-3 text-xl font-bold text-gray-900">Cari Produk</div>
                                <p class="mt-2 text-sm text-gray-500">Temukan pakaian terbaru dan tambahkan ke keranjang.</p>
                            </a>

                            <a href="{{ route('customer.cart.index') }}" class="block rounded-2xl border border-gray-200 bg-white p-5 transition hover:shadow-lg">
                                <div class="text-sm font-semibold text-blue-600 uppercase tracking-[0.2em]">Cart</div>
                                <div class="mt-3 text-xl font-bold text-gray-900">Lihat Keranjang</div>
                                <p class="mt-2 text-sm text-gray-500">Periksa item yang sudah Anda pilih sebelum checkout.</p>
                            </a>

                            <a href="{{ route('customer.orders.index') }}" class="block rounded-2xl border border-gray-200 bg-white p-5 transition hover:shadow-lg">
                                <div class="text-sm font-semibold text-blue-600 uppercase tracking-[0.2em]">Orders</div>
                                <div class="mt-3 text-xl font-bold text-gray-900">Pesanan Saya</div>
                                <p class="mt-2 text-sm text-gray-500">Lihat status pesanan dan riwayat pembelian Anda.</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>