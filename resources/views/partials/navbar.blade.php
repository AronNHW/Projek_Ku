<div class="navbar">
    <div class="navbar_left">
        <a href="{{ route('home') }}" class="logodiv" style="text-decoration:none;">
            <i class="fas fa-gamepad" style="font-size: 24px;"></i>
            <h3>ShonuSa</h3>
        </a>

        <div class="pathdiv">
            @if(Route::currentRouteName() == 'browse')
                <div class="searchdiv">
                    <form action="{{ route('browse') }}" method="GET"
                        style="position: relative; display: flex; align-items: center;">
                        <input type="text" name="search" placeholder="Search games..." value="{{ request('search') }}">
                        <button type="submit"
                            style="position: absolute; right: 10px; background: none; border: none; color: #ccc; cursor: pointer;">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('browse') }}" class="browsediv" style="text-decoration:none;">
                    <i class="fas fa-layer-group"></i>
                    <h3>Product Store</h3>
                </a>
            @endif
        </div>
    </div>

    <div class="navbar_right">
        @auth
            <div class="authdiv dropdown-container">
                <div class="user-trigger">
                    <div class="avatar-circle">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="user-info">
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        @if(Auth::user()->usertype == 'admin')
                            <span class="role-badge">ADMIN</span>
                        @endif
                    </div>
                    <i class="fas fa-chevron-down arrow-icon"></i>
                </div>

                <div class="dropdown-menu">
                    @if(Auth::user()->usertype == 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    @endif

                    <a href="#" class="dropdown-item">
                        <i class="fas fa-user"></i>
                        <span>Profile</span>
                    </a>

                    <a href="#" class="dropdown-item">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>

                    <div class="dropdown-divider"></div>

                    <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                        @csrf
                        <button type="submit" class="dropdown-item logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="authdiv" style="display: flex; gap: 20px; align-items: center;">
                <a href="{{ route('login') }}" class="githubdiv" style="text-decoration:none;">
                    <i class="fas fa-sign-in-alt" style="font-size: 20px;"></i>
                    <h3 style="margin: 0; font-size: 1.1em;">Login</h3>
                </a>
            </div>
        @endauth

        <div class="cartdiv" onclick="toggleCart()">
            <i class="fas fa-shopping-cart" style="{{ session('cart') ? 'color: #90ee90;' : '' }}"></i>
            <h3>Cart: {{ array_sum(array_column(session('cart', []), 'quantity')) }}</h3>
        </div>
    </div>
</div>

<!-- Cart Sidebar Overlay -->
<div id="cartOverlay" class="cart-overlay" onclick="toggleCart()"></div>

<!-- Cart Sidebar -->
<div id="cartSidebar" class="cart-sidebar">
    <div class="cart-header">
        <h2>{{ array_sum(array_column(session('cart', []), 'quantity')) }} Items</h2>
        <form action="{{ route('cart.clear') }}" method="POST" style="display:inline;">
            @csrf
            <span onclick="this.closest('form').submit()" style="cursor: pointer;">Clear</span>
        </form>
    </div>

    <div class="cart-items-container">
        @if(session('cart'))
            @foreach(session('cart') as $id => $details)
                <div class="cart-sidebar-item">
                    <img src="{{ $details['cover'] }}" alt="{{ $details['name'] }}">
                    <div class="item-details">
                        <h4>
                            {{ $details['name'] }}
                            @if($details['quantity'] > 1)
                                <span style="font-size: 0.9em; color: #90ee90; margin-left: 5px;">x{{ $details['quantity'] }}</span>
                            @endif
                        </h4>
                    </div>
                    <div class="item-price">
                        ${{ $details['price'] }}
                        <form action="{{ route('cart.remove', $id) }}" method="POST" style="display:inline;">
                            @csrf
                            <span class="remove-item" onclick="this.closest('form').submit()">×</span>
                        </form>
                    </div>
                </div>
            @endforeach
        @else
            <div style="text-align:center; color:#888; margin-top: 50px;">Your cart is empty</div>
        @endif
    </div>

    <div class="cart-footer">
        <div class="cart-total">
            <span>Total:
                ${{ array_reduce(session('cart', []), function ($carry, $item) {
    return $carry + ($item['price'] * $item['quantity']); }, 0) }}</span>
        </div>
        <a href="{{ route('checkout.page') }}" class="checkout-btn" style="text-decoration:none;">
            Checkout <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

<script>
    function toggleCart() {
        const sidebar = document.getElementById('cartSidebar');
        const overlay = document.getElementById('cartOverlay');
        sidebar.classList.toggle('open');
        overlay.classList.toggle('open');
    }

    @if(session('open_cart'))
        document.addEventListener('DOMContentLoaded', function () {
            toggleCart();
        });
    @endif
</script>