<div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        {{ __('Dashboard') }}
    </x-nav-link>

    @auth
        <x-nav-link :href="route('customer.cart.index')" :active="request()->routeIs('customer.cart.index')">
            {{ __('Cart') }}
        </x-nav-link>

        <x-nav-link :href="route('customer.orders.index')" :active="request()->routeIs('customer.orders.index')">
            {{ __('My Orders') }}
        </x-nav-link>

        @if(auth()->user()->role === 'admin')
            <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.index')">
                {{ __('Admin Panel') }}
            </x-nav-link>
        @endif
    @endauth
</div>