<div class="col-4 product-card"
    onclick="window.location='{{ route('product.show', ['categorySlug' => $product->category->slug, 'productSlug' => $product->slug]) }}'"
    style="cursor:pointer;">
    @php
    $imgSrc = asset('storage/products/placeholder.png'); // ảnh mặc định
    if (!empty($product->images)) {
    $decoded = json_decode($product->images, true);
    if (is_array($decoded) && count($decoded) > 0) {
    $imgSrc = asset('storage/products/' . $decoded[0]);
    } elseif (is_string($product->images) && trim($product->images) !== '') {
    $imgSrc = asset('storage/products/' . $product->images);
    }
    }
    @endphp

    <img src="{{ $imgSrc }}" alt="{{ $product->name }}"
        style="width:100%; height:225px; object-fit:cover; border-radius:8px;">
    <h4 class="mt-2">{{ $product->name }}</h4>

    <div class="rating">
        @for ($i = 0; $i < 5; $i++) <i class="fa fa-star"></i>
            @endfor
    </div>

    <p>{{ number_format($product->price) }} VNĐ</p>
</div>