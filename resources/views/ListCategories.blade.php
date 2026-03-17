@extends('layouts.admin')

@section('title', 'Danh sách Categories')

@section('content')
<div class="container-fluid" style="padding-top: 50px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0 text-center">Danh sách Categories</h1>
        {{-- Nút Thêm Category --}}
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            ➕ Thêm Category mới
        </button>
    </div>

    {{-- Thông báo --}}
    @if(session('message'))
    <div class="alert alert-info">{{ session('message') }}</div>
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

    {{-- Danh sách categories --}}
    @if(isset($categories) && $categories->count())
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Sport Name</th>
                    <th>Slug</th>
                    <th style="width:180px">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                <tr>
                    <td class="text-center">{{ $cat->id }}</td>
                    <td>{{ $cat->name }}</td>
                    <td>{{ $cat->sport_name }}</td>
                    <td>{{ $cat->slug }}</td>
                    <td class="text-center">
                        {{-- Sửa --}}
                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                            data-bs-target="#editModal{{ $cat->id }}">
                            Sửa
                        </button>

                        {{-- Xóa --}}
                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Bạn có chắc muốn xóa không?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>

                {{-- Modal sửa --}}
                <div class="modal fade" id="editModal{{ $cat->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header bg-warning">
                                    <h5 class="modal-title">Sửa Category</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Tên</label>
                                        <input type="text" name="name" class="form-control" value="{{ $cat->name }}"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tên môn thể thao</label>
                                        <input type="text" name="sport_name" class="form-control"
                                            value="{{ $cat->sport_name }}" required>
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
    @else
    <div class="alert alert-secondary">Chưa có categories để hiển thị.</div>
    @endif

    {{-- Modal thêm Category --}}
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Thêm Category mới</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tên</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tên môn thể thao</label>
                            <input type="text" name="sport_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-success">Thêm Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection