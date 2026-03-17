@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<style>
.card {
    border: none;
    border-radius: 12px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
}

.stat-icon {
    font-size: 2rem;
    opacity: 0.85;
    margin-bottom: 10px;
}
</style>

<div class="container-fluid" style="padding-top: 60px;">
    <h1 class="mb-4">📊 Bảng điều khiển</h1>

    <!-- Hàng 1: Tổng khách hàng, KH mới, Tổng đơn, Đơn mới -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people stat-icon"></i>
                    <h3>{{ $totalCustomers }}</h3>
                    <p>Tổng khách hàng</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success h-100">
                <div class="card-body text-center">
                    <i class="bi bi-person-plus stat-icon"></i>
                    <h3>{{ $newCustomersThisMonth }}</h3>
                    <p>KH mới tháng này</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-dark bg-warning h-100">
                <div class="card-body text-center">
                    <i class="bi bi-receipt stat-icon"></i>
                    <h3>{{ $totalOrders }}</h3>
                    <p>Tổng đơn hàng</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-danger h-100">
                <div class="card-body text-center">
                    <i class="bi bi-cart-check stat-icon"></i>
                    <h3>{{ $newOrdersThisMonth }}</h3>
                    <p>Đơn hàng mới tháng này</p>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-4">

    <!-- Hàng 2: Doanh thu -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card text-bg-dark text-center h-100">
                <div class="card-body">
                    <i class="bi bi-currency-exchange stat-icon"></i>
                    <h3>{{ number_format($totalRevenue, 0, ',', '.') }} ₫</h3>
                    <p class="mb-0">Tổng doanh thu</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-bg-secondary text-center h-100">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="mb-3">
                        <div class="d-flex justify-content-center align-items-center gap-2">
                            <label for="month" class="fw-bold">Chọn tháng:</label>
                            <select name="month" id="month" class="form-select w-auto" onchange="this.form.submit()">
                                @foreach($months as $m)
                                <option value="{{ $m }}" {{ $m == $selectedMonth ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::createFromFormat('Y-m', $m)->translatedFormat('m/Y') }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </form>

                    <i class="bi bi-graph-up stat-icon"></i>
                    <h3>{{ number_format($revenueThisMonth, 0, ',', '.') }} ₫</h3>
                    <p class="mb-0">Doanh thu tháng được chọn</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection