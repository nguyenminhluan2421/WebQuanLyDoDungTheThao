@extends('layouts.app')

@section('title', 'Danh mục sản phẩm')

@section('content')
<div class="small-container categories">
    <h2 class="title">📂 Danh mục sản phẩm</h2>

    {{-- Thông tin metadata --}}
    <div id="meta" class="alert alert-info"
        style="background: #eef; color: #333; border-radius:6px; padding:10px; margin-bottom:20px;"></div>

    {{-- Danh sách danh mục --}}
    <div id="category-list" class="row"></div>

    {{-- Nút phân trang --}}
    <div id="pagination" class="page-btn" style="text-align:center;"></div>
</div>
@endsection

@section('scripts')
<script>
async function loadCategories(page = 1, perPage = 5) {
    const url = `/api/categories?page=${page}&per_page=${perPage}`;
    const res = await fetch(url);
    const json = await res.json();

    const container = document.getElementById('category-list');
    const meta = document.getElementById('meta');

    // Hiển thị metadata
    meta.innerHTML = `
        <p><strong>Cache:</strong> ${json.metadata.cache_status}</p>
        <p><strong>Query time:</strong> ${json.metadata.query_time_ms} ms</p>
        <p><strong>Page:</strong> ${json.metadata.page}/${json.data.last_page}</p>
    `;

    // Hiển thị danh sách category
    container.innerHTML = json.data.data.map(cat => `
        <div class="col-4" style="border:1px solid #ddd; border-radius:8px; padding:15px; margin-bottom:20px;">
            <h3 style="color:#ff523b;">${cat.name}</h3>
            <p>Slug: ${cat.slug}</p>
            <ul style="margin-top:10px;">
                ${cat.products.map(p => `
                    <li>
                        <a href="/products/${cat.slug}/${p.slug}" 
                           style="color:#333; text-decoration:none; display:block; padding:8px 12px; border-radius:4px; transition:all 0.3s ease;"
                           onmouseover="this.style.backgroundColor='#ff523b'; this.style.color='#fff'"
                           onmouseout="this.style.backgroundColor='transparent'; this.style.color='#333'">
                            ${p.name} — ${Number(p.price).toLocaleString('vi-VN')}đ
                        </a>
                    </li>
                `).join('')}
            </ul>
        </div>
    `).join('');

    // Nút phân trang
    const pagination = document.getElementById('pagination');
    pagination.innerHTML = `
        <span class="btn" ${json.data.current_page <= 1 ? 'style="opacity:0.5;cursor:not-allowed;"' : `onclick="loadCategories(${json.data.current_page - 1})"`}>Trước</span>
        <span class="btn" ${json.data.current_page >= json.data.last_page ? 'style="opacity:0.5;cursor:not-allowed;"' : `onclick="loadCategories(${json.data.current_page + 1})"`}>Sau</span>
    `;
}

document.addEventListener('DOMContentLoaded', () => loadCategories());
</script>
@endsection