{{-- resources/views/products.blade.php --}}
@extends('layouts.app')

@section('title', 'Danh sách sản phẩm')

@section('content')
<div class="small-container">
    <div class="row row-2">
        <h2 class="title">Danh sách sản phẩm</h2>
        <div>
            <input type="text" id="searchInput" placeholder="Tìm sản phẩm..." 
                   style="padding:6px 10px; border:1px solid #ccc; border-radius:6px; width:200px;">

            <select id="categoryFilter"></select>

            <select id="sortFilter">
                <option value="id_asc">ID ↑</option>
                <option value="id_desc">ID ↓</option>
                <option value="name_asc">Tên ↑</option>
                <option value="name_desc">Tên ↓</option>
                <option value="price_asc">Giá ↑</option>
                <option value="price_desc">Giá ↓</option>
            </select>

            <button class="btn" onclick="loadProducts()">Lọc</button>
        </div>
    </div>

    <div id="meta-info" style="text-align:right; color:#777; font-size:14px; margin-bottom:10px;">
        Cache: ... | Query: ... ms
    </div>

    <div class="row" id="productsGrid"></div>

    <div class="page-btn" id="pagination"></div>
</div>
@endsection

@section('scripts')
<script>
const apiBase = `${window.location.origin}/api`;
let currentPage = 1;
let currentCategory = '';
let currentSort = 'id_asc';
let currentKeyword = '';
let typingTimer; // Dùng để debounce khi người dùng đang gõ
const typingDelay = 400; // 0.4 giây

// 🟢 Load danh mục
async function loadCategories() {
    try {
        const res = await fetch(`${apiBase}/categories`);
        const json = await res.json();
        const select = document.getElementById('categoryFilter');
        select.innerHTML = `<option value="">Tất cả danh mục</option>`;

        if (json.data && json.data.data) {
            json.data.data.forEach(cat => {
                select.innerHTML += `<option value="${cat.id}">${cat.name}</option>`;
            });
        }

        if (json.metadata) {
            document.getElementById('meta-info').textContent =
                `Cache: ${json.metadata.cache_status} | Query: ${json.metadata.query_time_ms} ms`;
        }
    } catch (err) {
        console.error("Lỗi load categories:", err);
    }
}

// 🟢 Load danh sách sản phẩm (có hỗ trợ tìm kiếm)
async function loadProducts(page = 1) {
    currentPage = page;
    currentCategory = document.getElementById('categoryFilter').value;
    currentSort = document.getElementById('sortFilter').value;
    currentKeyword = document.getElementById('searchInput').value.trim();

    const grid = document.getElementById('productsGrid');
    const paginationEl = document.getElementById('pagination');
    grid.innerHTML = `<p>⏳ Đang tải...</p>`;
    paginationEl.innerHTML = '';

    try {
        const url = new URL(`${apiBase}/products`);
        url.searchParams.set('category_id', currentCategory);
        url.searchParams.set('sort', currentSort);
        url.searchParams.set('keyword', currentKeyword);
        url.searchParams.set('page', currentPage);

        const res = await fetch(url);
        const json = await res.json();

        if (json.status !== 'success') throw new Error(json.message);

        const data = json.data;
        grid.innerHTML = '';

        if (data.data.length === 0) {
            grid.innerHTML = `<p style="text-align:center; color:#999;">Không tìm thấy sản phẩm nào 😢</p>`;
            return;
        }

        // 🖼️ Hiển thị sản phẩm
        data.data.forEach(p => {
            let imgSrc = '/storage/products/placeholder.png';
            if (p.images && p.images.trim() !== '') {
                try {
                    const imagesArray = JSON.parse(p.images);
                    if (imagesArray.length > 0) {
                        const imgFile = imagesArray[0];
                        imgSrc = imgFile.startsWith('http') ? imgFile : `/storage/products/${imgFile}`;
                    }
                } catch (e) {
                    imgSrc = `/storage/products/${p.images}`;
                }
            }

            grid.innerHTML += `
                <div class="col-4" onclick="window.location='/products/${p.category.slug}/${p.slug}'">
                    <img src="${imgSrc}" alt="${p.name}" 
                        style="width:100%;height:225px;object-fit:cover;border-radius:10px;">
                    <h4>${p.name}</h4>
                    <p>${p.price.toLocaleString('vi-VN')} ₫</p>
                </div>
            `;
        });

        // 🔁 Phân trang
        const totalPages = data.last_page;
        for (let i = 1; i <= totalPages; i++) {
            paginationEl.innerHTML += `
                <span class="btn ${i === data.current_page ? 'active' : ''}" onclick="loadProducts(${i})">${i}</span>
            `;
        }

        // 🧠 Metadata
        if (json.metadata) {
            document.getElementById('meta-info').textContent =
                `Cache: ${json.metadata.cache_status} | Query: ${json.metadata.query_time_ms} ms`;
        }

    } catch (err) {
        grid.innerHTML = `<p style="color:red;">❌ Lỗi tải sản phẩm: ${err.message}</p>`;
    }
}

// 🟡 Gọi loadProducts khi gõ tìm kiếm (debounce 400ms)
document.getElementById('searchInput').addEventListener('input', () => {
    clearTimeout(typingTimer);
    typingTimer = setTimeout(() => loadProducts(1), typingDelay);
});

document.addEventListener('DOMContentLoaded', async () => {
    await loadCategories();
    await loadProducts();
});
</script>
@endsection
