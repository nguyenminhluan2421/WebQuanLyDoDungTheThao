@extends('layouts.app')

@section('title', 'Chi tiết sản phẩm')

@section('content')
<div class="small-container single-product" style="max-width:800px; margin:auto; padding:20px;">
    <a href="/products-view" class="btn" style="margin-bottom:15px; display:inline-block;">← Quay lại danh mục</a>

    <div id="product-detail"
        style="background:#fff; border-radius:16px; padding:25px; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
        <h2 id="product-name" style="margin-bottom:15px;">Đang tải...</h2>

        <img id="product-image" class="product-image" src="" alt="Không có hình sản phẩm"
            style="display:none; width:100%; max-height:350px; object-fit:contain; border-radius:10px; background:#f3f3f3; margin-bottom:20px;">

        <p id="product-price" class="price" style="color:#ff523b; font-size:1.5rem; font-weight:bold;"></p>
        <p id="product-description" style="margin-top:10px; color:#555; line-height:1.6;"></p>

        <div id="metadata" style="font-size:0.9rem; color:#888; margin-top:20px;"></div>

        <!-- 🛒 Khu vực thêm vào giỏ hàng -->
        <div id="add-to-cart-section" style="margin-top:25px;">
            <label for="quantity" style="font-weight:500;">Số lượng:</label>
            <input type="number" id="quantity" value="1" min="1" style="width:60px; margin:0 10px;">
            <button id="add-to-cart-btn"
                style="background-color:#ff523b; color:#fff; border:none; padding:10px 20px; border-radius:6px; cursor:pointer;">
                🛒 Thêm vào giỏ hàng
            </button>
        </div>

        <p id="cart-message" style="margin-top:10px; font-weight:500;"></p>
    </div>
</div>
@endsection

@section('scripts')
<script>
const categorySlug = "{{ $categorySlug }}";
const productSlug = "{{ $productSlug }}";
let productData = null;


async function loadProduct() {
    const apiUrl = `${window.location.origin}/api/products/${categorySlug}/${productSlug}`;
    const nameEl = document.getElementById('product-name');
    const imgEl = document.getElementById('product-image');
    const priceEl = document.getElementById('product-price');
    const descEl = document.getElementById('product-description');
    const metaEl = document.getElementById('metadata');

    nameEl.textContent = "Đang tải...";

    try {
        const res = await fetch(apiUrl);
        const json = await res.json();

        if (json.status !== 'success') {
            throw new Error(json.message || 'Không tìm thấy sản phẩm');
        }

        // Lưu toàn cục để addToCart() sử dụng
        productData = json.data;

        // 🧩 Gán thông tin sản phẩm
        nameEl.textContent = productData.name || "Sản phẩm không tên";
        priceEl.textContent = productData.price
            ? `${productData.price.toLocaleString('vi-VN')} ₫`
            : "Liên hệ";
        descEl.textContent = productData.description || 'Không có mô tả.';

        // 🖼️ Xử lý hình ảnh (chuẩn như Blade)
        let imgSrc = '/storage/products/placeholder.png'; // hình mặc định

        if (productData.images) {
            try {
                // Nếu là JSON array → lấy phần tử đầu tiên
                const parsed = JSON.parse(productData.images);
                if (Array.isArray(parsed) && parsed.length > 0) {
                    const firstImage = parsed[0];
                    imgSrc = firstImage.startsWith('http')
                        ? firstImage
                        : `/storage/products/${firstImage}`;
                }
            } catch {
                // Nếu không parse được JSON (images là chuỗi đơn)
                if (typeof productData.images === 'string' && productData.images.trim() !== '') {
                    imgSrc = productData.images.startsWith('http')
                        ? productData.images
                        : `/storage/products/${productData.images}`;
                }
            }
        }

        // 🖼️ Cập nhật ảnh hiển thị
        imgEl.src = imgSrc;
        imgEl.alt = productData.name || 'Không có hình sản phẩm';
        imgEl.style.display = 'block';
        imgEl.style.objectFit = 'cover';
        imgEl.style.width = '100%';
        imgEl.style.maxHeight = '100%';
        imgEl.style.borderRadius = '10px';

        // ⚙️ Metadata (nếu có)
        if (json.metadata) {
            metaEl.innerHTML = `
                <p>Cache: <b>${json.metadata.cache_status}</b> |
                Query time: ${json.metadata.query_time_ms} ms</p>
            `;
        }

    } catch (error) {
        console.error('❌ Lỗi loadProduct:', error);
        nameEl.textContent = '❌ Sản phẩm không tồn tại hoặc đã bị xóa.';
        priceEl.textContent = '';
        descEl.textContent = '';
        imgEl.src = '/storage/products/placeholder.png';
        imgEl.alt = 'Không có hình sản phẩm';
        imgEl.style.display = 'block';
    }
}


async function addToCart() {
    const qty = document.getElementById('quantity').value;
    const msg = document.getElementById('cart-message');

    if (!productData) {
        msg.textContent = "⚠️ Không thể thêm sản phẩm này.";
        msg.style.color = "red";
        return;
    }

    try {
        const response = await fetch('/cart/add', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: productData.id,
                quantity: qty
            })
        });

        const data = await response.json();

        if (response.ok && data.status === 'success') {
            msg.textContent = "✅ Đã thêm sản phẩm vào giỏ hàng!";
            msg.style.color = "green";
        } else {
            msg.textContent = data.message || "❌ Không thể thêm vào giỏ hàng.";
            msg.style.color = "red";
        }

    } catch (e) {
        msg.textContent = "❌ Lỗi hệ thống, vui lòng thử lại.";
        msg.style.color = "red";
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadProduct();
    document.getElementById('add-to-cart-btn').addEventListener('click', addToCart);
});
</script>
@endsection