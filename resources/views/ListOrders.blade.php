@extends('layouts.admin')

@section('title', 'Danh sách Hóa đơn')

@section('content')
<div class="container-fluid" style="padding-top: 50px;">

    <h1 class="mb-4 text-center">Danh sách Hóa đơn</h1>

    {{-- Thông báo --}}
    @if(session('success'))
    <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    {{-- Form lọc và tìm kiếm --}}
    <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-end mb-3">
        <div class="col-md-3">
            <label class="form-label mb-1">Lọc theo tháng</label>
            <select name="month" class="form-select">
                <option value="">-- Tất cả --</option>
                @foreach($months as $m)
                <option value="{{ $m['value'] }}" {{ request('month') == $m['value'] ? 'selected' : '' }}>
                    {{ $m['label'] }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label mb-1">Tìm theo tên khách hàng</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                placeholder="Nhập tên khách hàng...">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Lọc / Tìm kiếm</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary w-100">Đặt lại</a>
        </div>
    </form>

    {{-- Bảng danh sách hóa đơn --}}
    @if($orders->count())
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th style="width:70px;">ID</th>
                    <th style="width:25%;">Khách hàng</th>
                    <th style="width:150px;">Ngày tạo</th>
                    <th style="width:130px;">Tổng tiền</th>
                    <th style="width:150px;">Trạng thái</th>
                    <th style="width:180px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                @php
                $statusClass = match($order->status) {
                'pending' => 'secondary',
                'processing' => 'warning',
                'completed' => 'success',
                'cancelled' => 'danger',
                default => 'secondary'
                };
                @endphp
                <tr>
                    <td class="text-center">{{ $order->id }}</td>
                    <td class="text-truncate" style="max-width:220px;"
                        title="{{ $order->customer->fullname ?? 'N/A' }}">
                        {{ \Illuminate\Support\Str::limit($order->customer->fullname ?? 'N/A', 25) }}
                        <br><small class="text-muted">{{ $order->customer->phone_number ?? '' }}</small>
                    </td>
                    <td class="text-center">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-end">{{ number_format($order->total_price ?? 0,0,',','.') }} ₫</td>
                    <td class="text-center">
                        <span class="badge bg-{{ $statusClass }}">{{ ucfirst($order->status ?? 'N/A') }}</span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1 flex-wrap">
                            <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                data-bs-target="#viewOrder{{ $order->id }}">
                                <i class="bi bi-eye"></i> Xem
                            </button>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                data-bs-target="#editOrder{{ $order->id }}">
                                <i class="bi bi-pencil"></i> Sửa
                            </button>
                            <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST"
                                onsubmit="return confirm('Xác nhận xóa đơn hàng này?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Phân trang --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
    @else
    <div class="alert alert-secondary text-center">
        <i class="bi bi-inbox"></i> Chưa có hóa đơn để hiển thị.
    </div>
    @endif

    {{-- Modal xem chi tiết --}}
    @foreach($orders as $order)
    <div class="modal fade" id="viewOrder{{ $order->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Chi tiết Hóa đơn #{{ $order->id }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="max-height:70vh; overflow-y:auto;">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>Khách hàng:</h6>
                            <p class="fw-bold mb-0">{{ $order->customer->fullname ?? 'N/A' }}</p>
                            <small class="text-muted">{{ $order->customer->phone_number ?? '' }}</small>
                        </div>
                        <div class="col-md-6 text-end">
                            <h6>Ngày tạo:</h6>
                            <p>{{ $order->created_at->format('d/m/Y H:i') }}</p>
                            <small class="text-muted">Trạng thái:
                                <span class="badge bg-{{ $statusClass }}">{{ ucfirst($order->status ?? 'N/A') }}</span>
                            </small>
                        </div>
                    </div>

                    <h6>Địa chỉ giao hàng:</h6>
                    <p>{{ $order->shipping_address ?? 'Chưa có thông tin' }}</p>

                    <h6>Ghi chú:</h6>
                    <p>{{ $order->note ?? 'Không có ghi chú' }}</p>

                    @if($order->orderItems->count())
                    <h6 class="mt-3">Sản phẩm trong đơn:</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">SL</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? 'N/A' }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format($item->price,0,',','.') }} ₫</td>
                                    <td class="text-end fw-bold">
                                        {{ number_format($item->price * $item->quantity,0,',','.') }} ₫</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-dark">
                                <tr>
                                    <th colspan="3" class="text-end">TỔNG CỘNG:</th>
                                    <th class="text-end fw-bold">
                                        {{ number_format($order->orderItems->sum(fn($i)=>$i->price*$i->quantity),0,',','.') }}
                                        ₫</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    @else
                    <p class="text-muted">Chưa có sản phẩm trong đơn này.</p>
                    @endif
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    {{-- Modal sửa --}}
    @foreach($orders as $order)
    <div class="modal fade" id="editOrder{{ $order->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.orders.update', $order->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">Sửa đơn hàng #{{ $order->id }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="max-height:70vh; overflow-y:auto;">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Địa chỉ giao hàng</label>
                                <input type="text" name="shipping_address" value="{{ $order->shipping_address }}"
                                    class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Trạng thái</label>
                                <select name="status" class="form-select">
                                    <option value="pending" {{ $order->status=='pending'?'selected':'' }}>Đang xử lý
                                    </option>
                                    <option value="completed" {{ $order->status=='completed'?'selected':'' }}>Hoàn thành
                                    </option>
                                    <option value="cancelled" {{ $order->status=='cancelled'?'selected':'' }}>Đã hủy
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ghi chú</label>
                            <input type="text" name="note" value="{{ $order->note }}" class="form-control">
                        </div>

                        <h5 class="mt-4">Danh sách sản phẩm</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Chọn</th>
                                        <th>Tên sản phẩm</th>
                                        <th>Giá</th>
                                        <th>Số lượng</th>
                                        <th>Tổng</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $p)
                                    @php
                                    $existingItem = $order->orderItems->firstWhere('product_id',$p->id);
                                    $qty = $existingItem->quantity ?? 0;
                                    @endphp
                                    <tr class="{{ $qty>0 ? 'table-success':'' }}">
                                        <td class="text-center">
                                            <input type="checkbox" name="items[{{ $p->id }}][selected]"
                                                {{ $existingItem?'checked':'' }}>
                                        </td>
                                        <td>{{ $p->name }}</td>
                                        <td>
                                            {{ number_format($existingItem->price ?? $p->price,0,',','.') }} ₫
                                            <input type="hidden" name="items[{{ $p->id }}][price]"
                                                value="{{ $existingItem->price ?? $p->price }}">
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $p->id }}][quantity]"
                                                value="{{ $qty>0?$qty:1 }}" min="1" class="form-control">
                                        </td>
                                        <td>{{ number_format($qty * ($existingItem->price ?? $p->price),0,',','.') }} ₫
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button class="btn btn-warning">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

</div>
@endsection