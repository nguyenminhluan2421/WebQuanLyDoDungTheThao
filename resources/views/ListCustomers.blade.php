@extends('layouts.admin')

@section('title', 'Danh sách Customers & Users')

@section('content')
<div class="container-fluid" style="padding-top: 50px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0 text-center">Danh sách Customers & Users</h1>
        {{-- Nút Thêm Customer --}}
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
            ➕ Thêm Customer mới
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

    {{-- Danh sách customers --}}
    @if(isset($customers) && $customers->count())
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Họ và tên</th>
                    <th>Địa chỉ</th>
                    <th>Điện thoại</th>
                    <th>Ngày sinh</th>
                    <th>Tài khoản</th>
                    <th style="width:180px">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                <tr>
                    <td class="text-center">{{ $customer->id }}</td>
                    <td>{{ $customer->fullname }}</td>
                    <td>{{ $customer->address }}</td>
                    <td>{{ $customer->phone_number }}</td>
                    <td>{{ $customer->dob }}</td>
                    <td>
                        @if($customer->user)
                        {{ $customer->user->email }}
                        @else
                        <span class="text-danger">Không có user</span>
                        @endif
                    </td>
                    <td class="text-center">
                        {{-- Sửa --}}
                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                            data-bs-target="#editModal{{ $customer->id }}">
                            Sửa
                        </button>

                        {{-- Xóa --}}
                        <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST"
                            class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa không?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>

                {{-- Modal sửa Customer --}}
                <div class="modal fade" id="editModal{{ $customer->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header bg-warning">
                                    <h5 class="modal-title">Sửa Customer</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Họ và tên</label>
                                        <input type="text" name="fullname" class="form-control"
                                            value="{{ $customer->fullname }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Địa chỉ</label>
                                        <input type="text" name="address" class="form-control"
                                            value="{{ $customer->address }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Số điện thoại</label>
                                        <input type="text" name="phone_number" class="form-control"
                                            value="{{ $customer->phone_number }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Ngày sinh</label>
                                        <input type="date" name="dob" class="form-control" value="{{ $customer->dob }}"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tài khoản</label>
                                        <select name="acc_id" class="form-control" required>
                                            <option value="">-- Chọn user --</option>
                                            @foreach(\App\Models\User::all() as $user)
                                            <option value="{{ $user->id }}"
                                                {{ $customer->acc_id == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                            @endforeach
                                        </select>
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
        {{ $customers->links('pagination::bootstrap-5') }}
    </div>

    @else
    <div class="alert alert-secondary">Chưa có customers để hiển thị.</div>
    @endif

    {{-- Modal thêm Customer --}}
    <div class="modal fade" id="addCustomerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.customers.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Thêm Customer mới</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Họ và tên</label>
                            <input type="text" name="fullname" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Địa chỉ</label>
                            <input type="text" name="address" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Số điện thoại</label>
                            <input type="text" name="phone_number" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ngày sinh</label>
                            <input type="date" name="dob" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tài khoản</label>
                            <select name="acc_id" class="form-control" required>
                                <option value="">-- Chọn user --</option>
                                @foreach(\App\Models\User::all() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-success">Thêm Customer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection