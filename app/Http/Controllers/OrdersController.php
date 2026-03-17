<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\Products;
use App\Models\Categories;
use App\Http\Controllers\ProductsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Auth;

use Carbon\Carbon;
use App\Models\Customers;

class OrdersController extends Controller
{
    /**
     * Hiển thị lịch sử đơn hàng cho khách hàng đã đăng nhập
     */
    public function orderHistory(Request $request)
    {
        $user = Auth::user();
        $query = Orders::with(['customer', 'orderItems.product'])
            ->whereHas('customer', function($q) use($user) {
                $q->where('acc_id', $user->id);
            })
            ->latest();

        // Lọc theo tháng
        if ($request->filled('month')) {
            $month = $request->month;
            $year = Carbon::now()->year;
            $query->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
        }

        // Lấy danh sách đơn hàng
        $orders = $query->paginate(15)->appends($request->query());

        // Tạo danh sách 6 tháng gần nhất cho dropdown
        $months = collect(range(0, 5))->map(function ($i) {
            $date = Carbon::now()->subMonths($i);
            return [
                'value' => $date->month,
                'label' => $date->format('m/Y'),
            ];
        });

        return view('order-history', compact('orders', 'months'));
    }


    /**
     * Hiển thị danh sách đơn hàng, có lọc theo tháng và tìm kiếm tên khách hàng.
     */
    public function index(Request $request)
    {
        $query = Orders::with('customer')->latest();

        //  Lọc theo tháng
        if ($request->filled('month')) {
            $month = $request->month;
            $year = Carbon::now()->year;
            $query->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
        }

        //  Tìm kiếm theo tên khách hàng
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('fullname', 'LIKE', "%{$search}%");
            });
        }

        // Lấy danh sách đơn hàng
        $orders = $query->paginate(15)->appends($request->query());

        // Tạo danh sách 6 tháng gần nhất cho dropdown
        $months = collect(range(0, 5))->map(function ($i) {
            $date = Carbon::now()->subMonths($i);
            return [
                'value' => $date->month,
                'label' => $date->format('m/Y'),
            ];
        });

        $categories = Categories::all();
        $productController = new ProductsController();
        $products = $productController->buildProductQuery($request)->get();
        $customers = Customers::all();
        return view('ListOrders', compact('orders', 'months', 'products','customers'));
    }

    public function show($id)
    {
        $order = Orders::with(['customer', 'orderItems.product'])->findOrFail($id);
        return view('ShowOrder', compact('order'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customers_id' => 'required|exists:customers,id',
            'shipping_address' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($request) {
            Orders::create([
                'customers_id' => $request->customers_id,
                'total_price' => 0,
                'status' => $request->status ?? 'pending',
                'shipping_address' => $request->shipping_address,
                'note' => $request->note,
            ]);
        });

        return redirect()->route('admin.orders.index')->with('success', 'Tạo đơn hàng thành công!');
    }


    // ✅ Hàm trả về form Edit (dùng cho modal hoặc trang riêng)
    public function edit($id)
    {
        $order = Orders::with(['customer', 'orderItems.product'])->findOrFail($id);
        $products = Products::select('id', 'name', 'price')->orderBy('name')->get();
        return view('orders.edit', compact('order', 'products'));
    }

    // ✅ Hàm xử lý lưu sau khi sửa
    public function update(Request $request, $id)
    {
        $order = Orders::findOrFail($id);

        // Cập nhật thông tin đơn hàng
        $order->update([
            'shipping_address' => $request->shipping_address,
            'note' => $request->note,
            'status' => $request->status,
        ]);

        // Xóa item cũ
        $order->orderItems()->delete();

        $total = 0;

        // Duyệt qua sản phẩm được chọn
        foreach ($request->items ?? [] as $productId => $item) {
            if (isset($item['selected'])) {
                $price = floatval($item['price']);
                $qty = intval($item['quantity']);
                $order->orderItems()->create([
                    'product_id' => $productId,
                    'price' => $price,
                    'quantity' => $qty,
                ]);
                $total += $price * $qty;
            }
        }

        // Cập nhật lại tổng tiền
        $order->update(['total_price' => $total]);

        return redirect()->route('admin.orders.index')->with('success', 'Cập nhật đơn hàng thành công!');
    }


    public function destroy($id)
    {
        $order = Orders::findOrFail($id);

        DB::transaction(function () use ($order) {
            $order->orderItems()->delete();
            $order->delete();
        });

        return redirect()->route('admin.orders.index')->with('success', 'Xóa đơn hàng thành công!');
    }

    public function createFromCart(Request $request)
    {
        $user = Auth::user();
    
        if (!$user) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để đặt hàng.');
        }
    
        $request->validate([
            'fullname' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'payment_method' => 'required|string',
        ]);
    
        $userId = $user->id;
        $cartKey = "cart:user:{$userId}";
        $cartItems = Redis::hgetall($cartKey);
    
        if (empty($cartItems)) {
            return back()->with('error', 'Giỏ hàng của bạn đang trống.');
        }
    
        DB::beginTransaction();
    
        try {
            // ✅ Lưu thông tin khách hàng (nếu có bảng customers)
            $customer = Customers::updateOrCreate(
                ['acc_id' => $userId],
                [
                    'fullname' => $request->fullname,
                    'phone' => $request->phone,
                    'address' => $request->address,
                ]
            );
        
            // ✅ Tạo đơn hàng
            $order = Orders::create([
                'customers_id' => $customer->id,
                'total_price' => 0,
                'status' => 'pending',
                'shipping_address' => $request->address,
                'note' => 'Thanh toán: ' . $request->payment_method,
            ]);
        
            $total = 0;
        
            foreach ($cartItems as $productId => $quantity) {
                $product = Products::find($productId);
            
                if (!$product) {
                    throw new \Exception("Không tìm thấy sản phẩm ID {$productId}");
                }
            
                if ($product->quantity < (int)$quantity) {
                    throw new \Exception("Sản phẩm {$product->name} không đủ hàng tồn kho");
                }
            
                $price = $product->price;
                $qty = (int)$quantity;
            
                // ✅ Lưu chi tiết đơn hàng
                $order->orderItems()->create([
                    'product_id' => $product->id,
                    'price' => $price,
                    'quantity' => $qty,
                ]);
            
                $total += $price * $qty;
                $product->decrement('quantity', $qty);
            }
        
            $order->update(['total_price' => $total]);
            Redis::del($cartKey);
        
            DB::commit();
        
            return redirect()->route('home')->with('success', 'Đặt hàng thành công! Cảm ơn bạn đã mua sắm.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Lỗi đặt hàng: ' . $e->getMessage());
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
 
