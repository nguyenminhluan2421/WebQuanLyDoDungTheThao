<?php

namespace App\Http\Controllers;

use App\Models\Customers;
use Illuminate\Http\Request;
use App\Models\Users;

class CustomersController extends Controller
{
    public function index(Request $request)
    {
        $query = Customers::with('user'); // tên hàm quan hệ

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($r) use ($q) {
                $r->where('fullname', 'like', "%{$q}%")
                  ->orWhere('phone_number', 'like', "%{$q}%");
            });
        }

        $customers = $query->latest()->paginate(15)->appends($request->query());

        // load editCustomer nếu edit=id
        $editCustomer = $request->has('edit') ? Customers::find($request->edit) : null;

        return view('ListCustomers', compact('customers', 'editCustomer'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'acc_id' => 'required|exists:users,id',
            'fullname' => 'required|string|max:255',
            'address' => 'required|string|max:500', 
            'phone_number' => 'required|string|max:15|unique:customers,phone_number', 
            'dob' => 'required|date',
        ]);

        Customers::create($request->only(['acc_id', 'fullname', 'address', 'phone_number', 'dob']));

        return redirect()->route('admin.customers.index')->with('success', 'Thêm khách hàng thành công!');
    }

    public function update(Request $request, $id)
    {
        $customer = Customers::findOrFail($id);

        $request->validate([
            'acc_id' => 'required|exists:users,id',
            'fullname' => 'required|string|max:255',
            'address' => 'required|string|max:500', 
            'phone_number' => 'required|string|max:15|unique:customers,phone_number,' . $id, 
            'dob' => 'required|date',
        ]);

        $customer->update($request->only(['acc_id', 'fullname', 'address', 'phone_number', 'dob']));

        return redirect()->route('admin.customers.index')->with('success', 'Sửa khách hàng thành công!');
    }

    public function destroy($id)
    {
        Customers::findOrFail($id)->delete();
        return redirect()->route('admin.customers.index')->with('success', 'Xóa khách hàng thành công!');
    }
}