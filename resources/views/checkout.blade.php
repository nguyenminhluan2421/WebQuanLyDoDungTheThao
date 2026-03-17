@extends('layouts.app')

@section('title', 'Thanh toán')

@section('content')
<div class="container" style="max-width: 1200px; margin: 40px auto;">
    <div class="row" style="display: flex; gap: 40px; flex-wrap: wrap;">
        {{-- CỘT TRÁI: THÔNG TIN GIAO HÀNG --}}
        <div class="col-left" style="flex: 1; min-width: 350px;">
            <h2 style="margin-bottom: 20px;">Thông tin giao hàng</h2>

            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('order.store') }}" method="POST">
                @csrf

                <label>Họ và tên</label>
                <input type="text" name="fullname" class="form-control mb-3" required>

                <label>Số điện thoại</label>
                <input type="text" name="phone" class="form-control mb-3" required>

                <label>Địa chỉ giao hàng</label>
                <input type="text" name="address" class="form-control mb-3" required>

                <label>Phương thức thanh toán</label>
                <select name="payment_method" class="form-control mb-4" required>
                    <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                </select>

                <button type="submit" class="btn btn-primary w-100">Đặt hàng</button>
            </form>
        </div>

        {{-- CỘT PHẢI: THÔNG TIN GIỎ HÀNG --}}
        <div class="col-right" style="flex: 1; min-width: 350px;">
            <h2 style="margin-bottom: 20px;">Giỏ hàng của bạn</h2>
            <div id="checkout-cart-items" style="border: 1px solid #eee; border-radius: 8px; padding: 15px;">
                <p>Đang tải giỏ hàng...</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', loadCheckoutCart);

async function loadCheckoutCart() {
    const container = document.getElementById('checkout-cart-items');
    try {
        const res = await fetch('/cart', {
            credentials: 'same-origin'
        });
        const data = await res.json();
        const items = data?.data || [];

        if (items.length === 0) {
            container.innerHTML = '<p>🛒 Giỏ hàng trống.</p>';
            return;
        }

        // Tạo HTML chỉ hiển thị sản phẩm + tổng tiền, không có nút thao tác
        const html = items.map(item => {
            const product = item.product || {};
            let imageUrl = '/images/default.png'; // fallback

            // Xử lý JSON hoặc string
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
            const name = product.name || 'Sản phẩm';
            const price = product.price ? product.price.toLocaleString('vi-VN') + '₫' : 'Liên hệ';
            const quantity = item.quantity || 1;
            const totalItem = (product.price * quantity).toLocaleString('vi-VN') + '₫';

            return `
                <div style="display:flex;align-items:center;gap:10px;border-bottom:1px solid #eee;padding:10px 0;">
                    <img src="${imageUrl}" alt="${name}" style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
                    <div style="flex-grow:1;">
                        <div style="font-weight:500;">${name}</div>
                        <div style="color:#555;">Số lượng: ${quantity}</div>
                    </div>
                    <div style="text-align:right;">
                        <div style="color:#ff523b;font-weight:bold;">${price}</div>
                        <div style="font-size:0.9rem;color:#555;">Tổng: ${totalItem}</div>
                    </div>
                </div>
            `;
        }).join('');

        const total = items.reduce((sum, i) => sum + (i.total_price || i.product.price * i.quantity), 0);

        container.innerHTML = `
            ${html}
            <div style="text-align:right;margin-top:15px;font-weight:bold;font-size:1.1rem;color:#333;">
                Tổng cộng: ${total.toLocaleString('vi-VN')}₫
            </div>
        `;
    } catch (e) {
        container.innerHTML = '<p style="color:red;">Không thể tải giỏ hàng.</p>';
    }
}
</script>
@endsection