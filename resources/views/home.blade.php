@extends('layouts.app')

@section('title', 'BigSport | Trang chủ')

@section('content')

<div class="row">
    <div class="col-2">
        <h1>BigSport Đồng Hành Cùng Bạn!</h1>
        <p>Chào mừng bạn đến với BigSport – Hãy tự tin chọn phong<br> cách của riêng mình!</p>
        <a href="{{ route('products.index') }}" class="btn">Khám Phá &#8594;</a>
    </div>
    <div class="col-2">
        <img src="{{ asset('images/image2.png') }}">
    </div>
</div>

<!-- Featured Categories -->
<div class="categories">
    <div class="small-container">
        <div class="row">
            <div class="col-3"><img src="{{ asset('images/category-1.jpg') }}"></div>
            <div class="col-3"><img src="{{ asset('images/category-2.jpg') }}"></div>
            <div class="col-3"><img src="{{ asset('images/category-3.jpg') }}"></div>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="small-container">
    <h2 class="title">Sản Phẩm Nổi Bật</h2>
    <div class="swiper hot-products-swiper">
        <div class="swiper-wrapper">
            @foreach ($hotProducts as $product)
            <div class="swiper-slide">
                <x-product-card :product="$product" />
            </div>
            @endforeach
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
</div>

<style>
.hot-products-swiper {
    padding: 20px 0;
}
.swiper-slide {
    display: flex;
    justify-content: center;
}
.swiper-button-next, .swiper-button-prev {
    color: #ff523b;
}
.swiper-pagination-bullet-active {
    background: #ff523b;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    new Swiper('.hot-products-swiper', {
        slidesPerView: 1,
        spaceBetween: 10,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
            1024: {
                slidesPerView: 4,
                spaceBetween: 30,
            },
        },
        autoplay: {
            delay: 1500, // Đổi từ 3000 xuống 1000 (1 giây)
            disableOnInteraction: false,
        },
    });
});
</script>

<!-- Latest Products -->
<div class="small-container">
    <h2 class="title">Sản Phẩm Mới Nhất</h2>
    <div class="row">
        @foreach ($lastProducts as $products)
        <x-product-card :product="$products" />
        @endforeach
    </div>
</div>

<!-- Offer -->
<div class="offer">
    <div class="small-container">
        <div class="row">
            <div class="col-2">
                <img src="{{ asset('images/exclusive.png') }}" class="offer-img">
            </div>
            <div class="col-2">
                <p>Sản phẩm nổi bật best seller.</p>
                <h1>Áo Arsenal Mùa 2025-2026</h1>
                <small>Áo Arsenal Mùa Giải 2025–2026 là biểu tượng mới của tinh thần “Victory Through Harmony” — kết hợp giữa truyền thống và hiện đại. Thiết kế được Adidas thực hiện với những đường nét tinh tế, giúp người mặc cảm nhận rõ nét sự tự hào của “Pháo thủ thành London”.</small>
                <br>
                <a href="{{ route('product.show', ['categorySlug' => 'bong-da', 'productSlug' => 'ao-arsenal-mua-2025-2026']) }}" class="btn">Mua ngay &#8594;</a>
            </div>
        </div>
    </div>
</div>

<div class="testimonial">
    <div class="small-container">
        <div class="row">
            <div class="col-3">
                <i class="fa fa-quote-left"></i>
                <p>Giày chạy rất êm chân, thiết kế đẹp và chắc chắn. Giao hàng nhanh, rất hài lòng!</p>
                <div class="rating">
                    @for ($i = 0; $i < 5; $i++) <i class="fa fa-star"></i>

                        @endfor
                </div>
                <img src="{{ asset('images/user-1.png') }}">
                <h3>Usain Bolt</h3>
            </div>
            <div class="col-3">
                <i class="fa fa-quote-left"></i>
                <p>Áo thể thao chất lượng tốt, mặc thoải mái khi đá bóng. Màu sắc đẹp, đúng hình.</p>
                <div class="rating">
                    @for ($i = 0; $i < 5; $i++) <i class="fa fa-star"></i>

                        @endfor
                </div>
                <img src="{{ asset('images/user-2.png') }}">
                <h3>Cristiano Ronaldo</h3>
            </div>
            <div class="col-3">
                <i class="fa fa-quote-left"></i>
                <p>Giày bóng rổ cực êm, bám sân tốt. Mình chơi cả trận vẫn thoải mái, rất đáng mua!</p>
                <div class="rating">
                    @for ($i = 0; $i < 5; $i++) <i class="fa fa-star"></i>

                        @endfor
                </div>
                <img src="{{ asset('images/user-3.png') }}">
                <h3>Lebron James</h3>
            </div>
        </div>
    </div>
</div>


@endsection