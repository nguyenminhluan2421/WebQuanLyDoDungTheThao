@extends('layouts.app')

@section('title', 'Lịch sử đơn hàng')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4" style="padding:10px">Lịch sử đơn hàng của bạn</h2>

    {{-- Form lọc theo tháng --}}
    <div class="row mb-4">
        <div class="col-md-6 mx-auto">
            <form action="{{ route('orders.history') }}" method="GET" class="d-flex gap-2">
                <select name="month" class="form-select">
                    <option value="">Tất cả các tháng</option>
                    @foreach($months as $m)
                    <option value="{{ $m['value'] }}" {{ request('month') == $m['value'] ? 'selected' : '' }}>
                        {{ $m['label'] }}
                    </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Lọc</button>
            </form>
        </div>
    </div>

    @if($orders->isEmpty())
    <div class="alert alert-info text-center">
        Bạn chưa có đơn hàng nào.
    </div>
    @else
    <div class="table-responsive" style="padding-bottom:30px">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Mã đơn hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ number_format($order->total_price, 0, ',', '.') }}đ</td>
                    <td>
                        @php
                        $statusClass = match($order->status) {
                        'pending' => 'secondary',
                        'confirmed' => 'info',
                        'shipping' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'secondary'
                        };
                        $statusText = match($order->status) {
                        'pending' => 'Chờ xác nhận',
                        'confirmed' => 'Đã xác nhận',
                        'shipping' => 'Đang giao',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy',
                        default => $order->status
                        };
                        @endphp
                        <span class="badge bg-{{ $statusClass }}">
                            {{ $statusText }}
                        </span>
                    </td>
                    <td>
                        <button type="button" class="btn btn-primary btn-sm"
                            onclick="showOrderDetail({{ $order->id }})">
                            <i class="bi bi-eye"></i> Xem chi tiết
                        </button>
                    </td>
                </tr>
                {{-- Chi tiết đơn hàng được ẩn ban đầu --}}
                <tr id="orderDetail{{ $order->id }}" style="display: none;">
                    <td colspan="5">
                        <div class="card">
                            <div class="card-body">
                                <div id="row1" class="row mb-2">
                                    <div class="col-md-8">
                                        <h6>Thông tin đơn hàng</h6>
                                        <p>Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                                        <p>Trạng thái: <span
                                                class="badge bg-{{ $statusClass }}">{{ $statusText }}</span></p>
                                        <p>Tổng tiền: {{ number_format($order->total_price, 0, ',', '.') }}đ</p>
                                    </div>
                                    <div class="col-md-8">
                                        <h6>Thông tin giao hàng</h6>
                                        <p>Địa chỉ: {{ $order->shipping_address ?: 'N/A' }}</p>
                                        <p>Ghi chú: {{ $order->note ?: 'Không có' }}</p>
                                    </div>
                                </div>

                                <h6>Sản phẩm đã đặt</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Sản phẩm</th>
                                                <th>Số lượng</th>
                                                <th>Đơn giá</th>
                                                <th>Thành tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($order->orderItems as $item)
                                            <tr>
                                                <td>{{ $item->product->name }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>{{ number_format($item->price, 0, ',', '.') }}đ</td>
                                                <td>{{ number_format($item->quantity * $item->price, 0, ',', '.') }}đ
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <button class="btn btn-secondary btn-sm mt-2"
                                    onclick="hideOrderDetail({{ $order->id }})">
                                    Đóng
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div> {{-- Phân trang --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $orders->links() }}
    </div>

    @endif
</div>

<style>
#row1 {
    justify-content: space-evenly;
}

.btn {
    margin: 15px 0;
}

h6 {
    font-size: 15px;
}

tr {
    border: 1px solid black;
}

th {
    padding: 10px;
}

.badge {
    font-size: 0.9em;
    padding: 0.5em 0.75em;
}
</style>

<script>
function showOrderDetail(orderId) {
    // Ẩn tất cả các chi tiết đơn hàng khác
    document.querySelectorAll('[id^="orderDetail"]').forEach(el => {
        el.style.display = 'none';
    });
    // Hiện chi tiết đơn hàng được chọn
    document.getElementById('orderDetail' + orderId).style.display = 'table-row';
}

function hideOrderDetail(orderId) {
    document.getElementById('orderDetail' + orderId).style.display = 'none';
}
</script>
@endsection