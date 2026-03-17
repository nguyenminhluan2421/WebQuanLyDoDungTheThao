@extends('layouts.admin')

@section('title', 'Danh sách sản phẩm')

@section('content')
<div class="container-fluid" style="padding-top: 50px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0 text-center">Danh sách sản phẩm</h1>
        {{-- Nút Thêm sản phẩm --}}
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductModal">
            ➕ Thêm sản phẩm mới
        </button>
    </div>
    {{-- Thông báo --}}
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Form lọc và tìm kiếm --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.products.index') }}" class="row g-3 align-items-end">

                {{-- Tìm kiếm --}}
                <div class="col-md-4">
                    <label for="keyword" class="form-label">Tìm kiếm sản phẩm</label>
                    <input type="text" id="keyword" name="keyword" class="form-control" value="{{ request('keyword') }}"
                        placeholder="Nhập tên sản phẩm...">
                </div>

                {{-- Lọc danh mục --}}
                <div class="col-md-3">
                    <label for="category_id" class="form-label">Danh mục</label>
                    <select id="category_id" name="category_id" class="form-select">
                        <option value="">Tất cả</option>
                        @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Sắp xếp --}}
                <div class="col-md-3">
                    <label for="sort" class="form-label">Sắp xếp theo</label>
                    <select id="sort" name="sort" class="form-select">
                        <option value="">Mặc định</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá tăng dần
                        </option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá giảm dần
                        </option>
                        <option value="quantity_asc" {{ request('sort') == 'quantity_asc' ? 'selected' : '' }}>Tồn kho
                            tăng</option>
                        <option value="quantity_desc" {{ request('sort') == 'quantity_desc' ? 'selected' : '' }}>Tồn kho
                            giảm</option>
                        <option value="sold_desc" {{ request('sort') == 'sold_desc' ? 'selected' : '' }}>Bán chạy nhất
                        </option>
                        <option value="sold_asc" {{ request('sort') == 'sold_asc' ? 'selected' : '' }}>Bán chậm nhất
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Lọc</button>
                </div>

            </form>
        </div>
    </div>

    {{-- Danh sách sản phẩm --}}
    @if(isset($products) && $products->count())
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th class="text-center" style="width:60px">ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>SL tổng</th>
                    <th>Đã bán</th>
                    <th>SL tồn</th>
                    <th style="width:150px">Hình ảnh</th>
                    <th class="text-center" style="width:200px">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td class="text-center">{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                    <td>{{ number_format($product->price, 0, ',', '.') }} đ</td>
                    <td class="text-center text-primary fw-bold">
                        {{ $product->quantity + ($product->sold_quantity ?? 0) }}</td>
                    <td class="text-center text-success fw-bold">{{ $product->sold_quantity ?? 0 }}</td>
                    <td class="text-center">{{ $product->quantity }}</td>
                    <td>
                        @if(!empty($product->images) && json_decode($product->images, true))
                        @foreach(json_decode($product->images, true) as $img)
                        <img src="{{ asset('storage/products/'.$img) }}" class="img-thumbnail mb-1"
                            style="height:50px;object-fit:cover;">
                        @endforeach
                        @else
                        <p class="text-muted small mb-0">Chưa có hình ảnh</p>
                        @endif
                    </td>
                    <td class="text-center">
                        {{-- Xem --}}
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                            data-bs-target="#viewModal{{ $product->id }}">Xem</button>

                        {{-- Sửa --}}
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                            data-bs-target="#editModal{{ $product->id }}">Sửa</button>

                        {{-- Xóa --}}
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                            class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>

                {{-- Modal xem chi tiết --}}
                <div class="modal fade" id="viewModal{{ $product->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title">Chi tiết sản phẩm</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Tên:</strong> {{ $product->name }}</p>
                                <p><strong>Danh mục:</strong> {{ $product->category->name ?? 'N/A' }}</p>
                                <p><strong>Giá:</strong> {{ number_format($product->price, 0, ',', '.') }} đ</p>
                                <p><strong>Số lượng:</strong> {{ $product->quantity }}</p>
                                <p><strong>Mô tả:</strong> {{ $product->description }}</p>
                                <div class="row">
                                    @if(!empty($product->images) && json_decode($product->images, true))
                                    @foreach(json_decode($product->images, true) as $img)
                                    <div class="col-md-4 mb-2">
                                        <img src="{{ asset('storage/products/'.$img) }}" class="img-fluid rounded">
                                    </div>
                                    @endforeach
                                    @else
                                    <p class="text-muted">N/A</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal sửa --}}
                <div class="modal fade" id="editModal{{ $product->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form action="{{ route('admin.products.update', $product->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-header bg-warning">
                                    <h5 class="modal-title">Sửa sản phẩm</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Tên sản phẩm</label>
                                        <input type="text" name="name" class="form-control" value="{{ $product->name }}"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Danh mục</label>
                                        <select name="category_id" class="form-select" required>
                                            @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ $cat->id == $product->category_id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Giá</label>
                                        <input type="number" name="price" class="form-control"
                                            value="{{ $product->price }}" min="0" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Số lượng</label>
                                        <input type="number" name="quantity" class="form-control"
                                            value="{{ $product->quantity }}" min="0" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Mô tả</label>
                                        <textarea name="description" class="form-control" rows="3"
                                            required>{{ $product->description }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Hình ảnh hiện tại</label>
                                        <div class="row g-2 mb-2">
                                            @if(!empty($product->images) && json_decode($product->images, true))
                                            @foreach(json_decode($product->images, true) as $img)
                                            <div class="col-md-4">
                                                <img src="{{ asset('storage/products/'.$img) }}"
                                                    class="img-fluid rounded mb-2">
                                            </div>
                                            @endforeach
                                            @else
                                            <p class="text-muted">N/A</p>
                                            @endif
                                        </div>
                                        <label class="form-label">Thêm hình ảnh mới</label>
                                        <input type="file" name="images[]" class="form-control" multiple
                                            accept="image/*">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Đóng</button>
                                    <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Phân trang --}}
    <div class="d-flex flex-column align-items-center mt-3">
        <p class="small text-muted mb-1">
            Hiển thị {{ $products->firstItem() }}–{{ $products->lastItem() }} / {{ $products->total() }} sản phẩm
        </p>
        {{ $products->links('pagination::bootstrap-5') }}
    </div>

    @else
    <div class="alert alert-info">Chưa có sản phẩm nào.</div>
    @endif


    {{-- Modal thêm sản phẩm --}}
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Thêm sản phẩm mới</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tên sản phẩm</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Danh mục</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Giá</label>
                            <input type="number" name="price" class="form-control" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Số lượng</label>
                            <input type="number" name="quantity" class="form-control" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mô tả</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hình ảnh</label>
                            <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-success">Thêm sản phẩm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection