<div class="header">
    <div class="container">
        <div class="navbar">
            <div class="logo">
                <a href="{{ route('home') }}">
                    <img src="https://theme.hstatic.net/1000281067/1001281839/14/logo.png?v=334" alt="logo"
                        width="125px">
                </a>
            </div>
            <nav>
                <ul id="MenuItems">
                    <li><a href="{{ route('home') }}">Trang Chủ</a></li>
                    <li><a href="{{ route('products.index') }}">Sản Phẩm</a></li>
                    <li><a href="{{ route('categories.index') }}">Danh Mục Sản Phẩm</a></li>
                    <li>@auth
                        <a href="{{ route('profile') }}#">Thông Tin Cá Nhân</a>
                        @else
                        <a href="{{ route('account') }}">Tài Khoản</a>
                        @endauth
                    </li>
                    @if(Auth::check()&& Auth::user()->is_admin)
                    <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                    @endif
                </ul>
            </nav>
            <a href="{{ route('cart.test') }}">
                <a href="javascript:void(0);" id="cart-icon">
                    <img src="{{ asset('images/cart.png') }}" width="30px" height="30px">
                </a>

                <!-- Mini Cart Overlay -->
                <div id="cart-overlay" class="cart-overlay">
                    <div class="cart-box">
                        <div class="cart-header">
                            <h4>Giỏ hàng</h4>
                            <span id="cart-close">&times;</span>
                        </div>
                        <div id="cart-items" class="cart-items">
                            <p>Đang tải...</p>
                        </div>
                    </div>
                </div>
            </a>
            <img src="{{ asset('images/menu.png') }}" class="menu-icon" onclick="menutoggle()">
        </div>
    </div>
</div>