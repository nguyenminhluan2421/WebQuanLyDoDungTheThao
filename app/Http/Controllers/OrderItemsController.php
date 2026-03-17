<?php

namespace App\Http\Controllers;

use App\Models\OrderItems;
use App\Models\Orders;
use App\Models\Products;
use Illuminate\Http\Request;

class OrderItemsController extends Controller
{
    /**
     * Hiển thị danh sách order items và form thêm/sửa.
     */
    public function index(Request $request)
    {
        $query = OrderItems::with(['order', 'product']);

        // Tìm kiếm theo order_id hoặc product_id
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($r) use ($q) {
                $r->whereHas('order', function ($o) use ($q) {
                    $o->where('id', $q);
                })->orWhereHas('product', function ($p) use ($q) {
                    $p->where('name', 'like', "%{$q}%");
                });
            });
        }

        $orderItems = $query->latest()->paginate(15)->appends($request->query());

        return view('ListOrderItems', compact('orderItems'));
    }

    /**
     * Thêm mới order item.
     */
    public function store(Request $request)
    {
        $request->validate([
            'order_id'   => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'price'      => 'required|numeric|min:0',
        ]);

        OrderItems::create([
            'order_id'   => $request->order_id,
            'product_id' => $request->product_id,
            'quantity'   => $request->quantity,
            'price'      => $request->price,
        ]);

        return redirect()->route('order-items.index')->with('success', 'Thêm order item thành công!');
    }

    /**
     * Cập nhật order item.
     */
    public function update(Request $request, $id)
    {
        $item = OrderItems::findOrFail($id);

        $request->validate([
            'order_id'   => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'price'      => 'required|numeric|min:0',
        ]);

        $item->update([
            'order_id'   => $request->order_id,
            'product_id' => $request->product_id,
            'quantity'   => $request->quantity,
            'price'      => $request->price,
        ]);

        return redirect()->route('order-items.index')->with('success', 'Cập nhật order item thành công!');
    }

    /**
     * Xóa order item.
     */
    public function destroy($id)
    {
        OrderItems::findOrFail($id)->delete();
        return redirect()->route('order-items.index')->with('success', 'Xóa order item thành công!');
    }
}
