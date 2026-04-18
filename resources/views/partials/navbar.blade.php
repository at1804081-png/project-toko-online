<header id="header" class="site-header sticky-top w-100 bg-white shadow-sm" style="z-index: 1020;">
    <nav class="navbar navbar-expand-lg navbar-light py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="{{ url('/') }}">
                <span class="text-primary">Toko</span><span class="text-dark">Baju</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold text-primary' : '' }}" href="{{ url('/') }}">HOME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shop.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('shop.index') }}">SHOP</a>
                    </li>

                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">LOGIN</a></li>
                        <li class="nav-item"><a class="btn btn-primary rounded-pill px-4" href="{{ route('register') }}">REGISTER</a></li>
                    @else
                        {{-- Dropdown Admin --}}
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-danger fw-bold" href="#" data-bs-toggle="dropdown">ADMIN</a>
                                <ul class="dropdown-menu border-0 shadow-sm">
                                    <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}">Categories</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.products.index') }}">Products</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.orders.index') }}">All Orders</a></li>
                                </ul>
                            </li>
                        @endif

                        {{-- Keranjang (Perhatikan nama route: customer.cart.index) --}}
                        <li class="nav-item">
                            <a class="nav-link position-relative px-2" href="{{ route('customer.cart.index') }}">
                                <span class="fs-5">🛒</span>
                                @php 
                                    $cartCount = auth()->user()->cart?->items->sum('quantity') ?? 0; 
                                @endphp
                                @if($cartCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                        {{ $cartCount > 9 ? '9+' : $cartCount }}
                                    </span>
                                @endif
                            </a>
                        </li>

                        {{-- Profile & Logout --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                                <div class="bg-light border rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="fw-medium">{{ explode(' ', auth()->user()->name)[0] }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile Settings</a></li>
                                <li><a class="dropdown-item" href="{{ route('customer.orders.index') }}">My Orders</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Logout?')">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
</header>