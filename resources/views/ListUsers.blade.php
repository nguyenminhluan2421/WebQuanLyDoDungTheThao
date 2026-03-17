@extends('layouts.admin')

@section('title', 'Quản lý Người dùng')

@section('content')
<div class="container-fluid" style="padding-top: 50px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0 text-center">Quản lý Người dùng</h1>
        {{-- Nút Thêm User --}}
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">
            ➕ Thêm người dùng mới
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

    {{-- Danh sách người dùng --}}
    @if(isset($users) && $users->count())
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Chức năng</th>
                    <th>Email</th>
                    <th>Xác thực Email</th>
                    <th>Ngày tạo</th>
                    <th style="width:180px">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td class="text-center">{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td class="text-center">
                        @if($user->is_admin)
                        <span class="badge bg-success">Admin</span>
                        @else
                        <span class="badge bg-secondary">User</span>
                        @endif
                    </td>
                    <td>{{ $user->email }}</td>
                    <td class="text-center">
                        @if($user->email_verified_at)
                        <span class="badge bg-success">Đã xác thực</span>
                        @else
                        <span class="badge bg-secondary">Chưa xác thực</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-center">
                        {{-- Sửa --}}
                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                            data-bs-target="#editModal{{ $user->id }}">
                            Sửa
                        </button>

                        {{-- Xóa --}}
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Bạn có chắc muốn xóa người dùng này không?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>

                {{-- Modal sửa User --}}
                <div class="modal fade" id="editModal{{ $user->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header bg-warning">
                                    <h5 class="modal-title">Sửa người dùng</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Tên</label>
                                        <input type="text" name="name" class="form-control" value="{{ $user->name }}"
                                            required>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="is_admin" value="1"
                                            {{ $user->is_admin ? 'checked' : '' }}>
                                        <label class="form-check-label">Admin</label>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" value="{{ $user->email }}"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Mật khẩu mới <small class="text-muted">(bỏ trống nếu
                                                không đổi)</small></label>
                                        <input type="password" name="password" class="form-control">
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="verified" value="1"
                                            {{ $user->email_verified_at ? 'checked' : '' }}>
                                        <label class="form-check-label">Đã xác thực email</label>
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
    <div class="d-flex justify-content-center mt-3">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
    @else
    <div class="alert alert-secondary">Chưa có người dùng nào để hiển thị.</div>
    @endif

    {{-- Modal thêm User --}}
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Thêm người dùng mới</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tên</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="is_admin" id="is_admin">
                            <label class="form-check-label" for="is_admin">Là Admin</label>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mật khẩu</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-success">Thêm người dùng</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection