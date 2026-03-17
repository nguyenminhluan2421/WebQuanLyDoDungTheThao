<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Customers;
use App\Models\Orders;
use Carbon\Carbon;
use DB;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect('/')->with('error', 'Bạn không có quyền truy cập trang này.');
        }

        // Tổng khách hàng
        $totalCustomers = Customers::count();

        // Khách hàng mới tháng này
        $newCustomersThisMonth = Customers::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Tổng đơn hàng
        $totalOrders = Orders::count();

        // Đơn hàng mới tháng này
        $newOrdersThisMonth = Orders::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Tổng doanh thu toàn thời gian
        $totalRevenue = Orders::sum('total_price');

        // --- Xử lý chọn tháng ---
        $selectedMonth = $request->get('month', now()->format('Y-m')); // ví dụ: "2025-10"

        // Tách năm và tháng
        [$year, $month] = explode('-', $selectedMonth);

        // Doanh thu của tháng được chọn
        $revenueThisMonth = Orders::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->sum('total_price');

        // Danh sách 6 tháng gần nhất để hiển thị trong dropdown
        $months = collect(range(0, 5))->map(function ($i) {
            return now()->subMonths($i)->format('Y-m');
        });

        return view('AdminDashboard', compact(
            'totalCustomers',
            'newCustomersThisMonth',
            'totalOrders',
            'newOrdersThisMonth',
            'totalRevenue',
            'revenueThisMonth',
            'months',
            'selectedMonth'
        ));
    }
}