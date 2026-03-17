<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BigSport')</title>
    {{-- <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}"> --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    @yield('styles')
</head>

<body>
    @include('partials.header')

    <main>
        @if (session('success'))
        <div class="alert alert-success" style="text-align:center; margin:10px auto; color:green; font-weight:500;">
            {{ session('success') }}
        </div>
        @endif
        @yield('content')

    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
    var MenuItems = document.getElementById("MenuItems");
    if (MenuItems) {
        MenuItems.style.maxHeight = "0px";

        function menutoggle() {
            if (MenuItems.style.maxHeight == "0px") {
                MenuItems.style.maxHeight = "200px"
            } else {
                MenuItems.style.maxHeight = "0px"
            }
        }
    }

    // --- MINI CART SCRIPT (Full version) ---
    document.addEventListener('DOMContentLoaded', () => {
        const cartIcon = document.getElementById('cart-icon');
        const overlay = document.getElementById('cart-overlay');
        const closeBtn = document.getElementById('cart-close');
        const cartItemsDiv = document.getElementById('cart-items');

        // Biến kiểm tra đăng nhập
        const isLoggedIn = @json(Auth::check()); // true nếu đã đăng nhập, false nếu chưa

        if (!cartIcon || !overlay) return;

        // Mở / đóng giỏ hàng
        cartIcon.addEventListener('click', async () => {
            overlay.style.display = overlay.style.display === 'block' ? 'none' : 'block';
            if (overlay.style.display === 'block') await loadCart();
        });

        closeBtn.addEventListener('click', () => overlay.style.display = 'none');

        // Đóng khi click ra ngoài
        window.addEventListener('click', (e) => {
            if (!overlay.contains(e.target) && !cartIcon.contains(e.target)) {
                overlay.style.display = 'none';
            }
        });

        async function loadCart() {
            try {
                const res = await fetch('/cart', {
                    credentials: 'same-origin'
                });
                const data = await res.json();
                renderCart(data);
            } catch (e) {
                cartItemsDiv.innerHTML = '<p style="color:red;">Không thể tải giỏ hàng.</p>';
            }
        }

        function renderCart(data) {
            const items = data?.data || [];

            if (items.length === 0) {
                cartItemsDiv.innerHTML = '<p>🛒 Giỏ hàng trống.</p>';
                return;
            }

            const html = items.map(item => {
                const product = item.product || {};
                let imageUrl = '/images/default.png'; // fallback

                if (product.images) {
                    try {
                        const decoded = JSON.parse(product.images);
                        if (Array.isArray(decoded) && decoded.length > 0) {
                            imageUrl = '/storage/products/' + decoded[0];
                        } else if (typeof product.images === 'string' && product.images.trim() !== '') {
                            imageUrl = '/storage/products/' + product.images;
                        }
                    } catch (e) {
                        // Nếu không phải JSON, coi như là chuỗi
                        imageUrl = '/storage/products/' + product.images;
                    }
                }
                const name = product.name || 'Sản phẩm không tên';
                const price = product.price ? product.price.toLocaleString('vi-VN') + '₫' : 'Liên hệ';
                const quantity = item.quantity || 1;
                const totalItem = (product.price * quantity).toLocaleString('vi-VN') + '₫';

                return `
                <div class="cart-item" data-id="${product.id}"
                    style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #eee;">
                    
                    <img src="${imageUrl}" alt="${name}"
                        style="width:50px;height:50px;object-fit:cover;border-radius:8px;">

                    <div class="cart-item-info" style="flex-grow:1;">
                        <div class="cart-item-name" style="font-weight:500;">${name}</div>
                        <div class="cart-item-controls" style="display:flex;align-items:center;gap:5px;margin-top:4px;">
                            <button class="qty-btn minus" data-action="minus">−</button>
                            <input type="number" min="1" value="${quantity}" class="qty-input"
                                style="width:45px;text-align:center;border:1px solid #ccc;border-radius:4px;">
                            <button class="qty-btn plus" data-action="plus">+</button>
                        </div>
                    </div>

                    <div style="text-align:right;">
                        <div class="cart-item-price" style="font-weight:bold;color:#ff523b;">${price}</div>
                        <div class="cart-item-total" style="font-size:0.9rem;color:#555;">Tổng: ${totalItem}</div>
                        <button class="remove-item-btn" 
                            style="margin-top:4px;color:#ff0000;border:none;background:none;cursor:pointer;">🗑 Xóa</button>
                    </div>
                </div>
            `;
            }).join('');

            const total = items.reduce((sum, i) => sum + (i.total_price || 0), 0);

            cartItemsDiv.innerHTML = `
            ${html}
            <div style="text-align:right;margin-top:10px;font-weight:bold;font-size:1.1rem;color:#333;">
                Tổng cộng: ${total.toLocaleString('vi-VN')}₫
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:15px;">
                <button id="clear-cart" 
                    style="background:#ccc;padding:8px 12px;border:none;border-radius:6px;cursor:pointer;">🗑 Xóa tất cả</button>
                <button id="checkout-btn" 
                    style="background:#ff523b;color:white;padding:8px 12px;border:none;border-radius:6px;cursor:pointer;">💰 Đặt hàng</button>
            </div>
        `;

            attachQuantityHandlers();
            attachRemoveHandlers();
            attachCartActions();
        }

        function attachQuantityHandlers() {
            const qtyInputs = cartItemsDiv.querySelectorAll('.qty-input');
            const buttons = cartItemsDiv.querySelectorAll('.qty-btn');

            qtyInputs.forEach(input => {
                input.addEventListener('change', async (e) => {
                    const itemEl = e.target.closest('.cart-item');
                    const productId = itemEl.dataset.id;
                    const newQty = parseInt(e.target.value);
                    if (newQty > 0) await updateCart(productId, newQty);
                });
            });

            buttons.forEach(btn => {
                btn.addEventListener('click', async (e) => {
                    const itemEl = e.target.closest('.cart-item');
                    const input = itemEl.querySelector('.qty-input');
                    let qty = parseInt(input.value);
                    if (btn.dataset.action === 'plus') qty++;
                    if (btn.dataset.action === 'minus' && qty > 1) qty--;
                    input.value = qty;
                    await updateCart(itemEl.dataset.id, qty);
                });
            });
        }

        function attachRemoveHandlers() {
            const removeBtns = cartItemsDiv.querySelectorAll('.remove-item-btn');
            removeBtns.forEach(btn => {
                btn.addEventListener('click', async (e) => {
                    const itemEl = e.target.closest('.cart-item');
                    const productId = itemEl.dataset.id;
                    if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
                        await removeItem(productId);
                    }
                });
            });
        }

        function attachCartActions() {
            const clearBtn = document.getElementById('clear-cart');
            const checkoutBtn = document.getElementById('checkout-btn');

            if (clearBtn) {
                clearBtn.addEventListener('click', async () => {
                    if (confirm('Xóa toàn bộ sản phẩm trong giỏ hàng?')) {
                        await clearCart();
                    }
                });
            }

            if (checkoutBtn) {
                checkoutBtn.addEventListener('click', () => {
                    if (!isLoggedIn) {
                        alert('Bạn cần đăng nhập trước khi đặt hàng!');
                        return;
                    }
                    window.location.href = '/checkout';
                });
            }
        }

        // --- API CALLS ---

        async function updateCart(productId, quantity) {
            try {
                const res = await fetch('/cart/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity
                    })
                });

                const data = await res.json();
                if (data.status === 'success') {
                    await loadCart();
                } else {
                    alert('Lỗi: ' + (data.message || 'Không thể cập nhật.'));
                }
            } catch (e) {
                alert('Không thể cập nhật giỏ hàng.');
            }
        }

        async function removeItem(productId) {
            try {
                const res = await fetch(`/cart/remove/${productId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const data = await res.json();
                if (data.status === 'success') await loadCart();
                else alert('Lỗi khi xóa sản phẩm.');
            } catch {
                alert('Không thể xóa sản phẩm.');
            }
        }

        async function clearCart() {
            try {
                const res = await fetch('/cart/clear', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const data = await res.json();
                if (data.status === 'success') await loadCart();
                else alert('Lỗi khi xóa toàn bộ giỏ hàng.');
            } catch {
                alert('Không thể xóa giỏ hàng.');
            }
        }
    });
    </script>

    @yield('scripts')
</body>

</html>