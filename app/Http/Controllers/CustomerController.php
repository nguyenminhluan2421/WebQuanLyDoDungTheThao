<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function showForm()
    {
        return view('customer_info');
    }

    public function store(Request $request)
    {
        $today = now()->startOfDay();
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone_number' => [
                'required',
                'numeric',
                'regex:/^[0-9]{10}$/',  // Chính xác 10 số
                'digits:10',  // Đảm bảo đúng 10 chữ số
            ],
            'dob' => [
                'required',
                'date',
                function ($attribute, $value, $fail) use ($today) {
                    if (strtotime($value) >= $today->timestamp) {
                        $fail('Vui lòng chọn ngày sinh hợp lệ (phải nhỏ hơn ngày hiện tại).');
                    }
                },
            ],
        ]);

        $customer = new Customer();
        $customer->acc_id = Auth::id();
        $customer->fullname = $validated['fullname'];
        $customer->address = $validated['address'];
        $customer->phone_number = $validated['phone_number'];
        $customer->dob = $validated['dob'];
        $customer->save();

        return response()->json([
            'message' => 'Lưu thông tin khách hàng thành công!',
            'redirect' => route('home')
        ], 200);
    }

    // Hiển thị profile (customer info)
    public function profile()
    {
        $user = auth()->user();
        $customer = $user->customer;
        return view('account.profile', ['customer' => $customer]);
    }

    // Cập nhật thông tin customer
    public function update(Request $request)
    {
        $today = now()->startOfDay();
        $messages = [
            'phone_number.numeric' => 'Số điện thoại không được chứa chữ cái hoặc ký tự đặc biệt',
            'phone_number.regex' => 'Số điện thoại phải có đúng 10 chữ số',
            'phone_number.digits' => 'Số điện thoại phải có đúng 10 chữ số',
            'phone_number.required' => 'Vui lòng nhập số điện thoại',
            'dob.required' => 'Vui lòng chọn ngày sinh',
            'dob.date' => 'Ngày sinh không hợp lệ',
            'fullname.required' => 'Vui lòng nhập họ và tên',
            'address.required' => 'Vui lòng nhập địa chỉ',
        ];

        $request->validate([
            'fullname' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone_number' => [
                'required',
                'numeric',
                'regex:/^[0-9]{10}$/',  // Chính xác 10 số
                'digits:10',  // Đảm bảo đúng 10 chữ số
            ],
            'dob' => [
                'required',
                'date',
                function ($attribute, $value, $fail) use ($today) {
                    if (strtotime($value) >= $today->timestamp) {
                        $fail('Vui lòng chọn ngày sinh hợp lệ (phải nhỏ hơn ngày hiện tại).');
                    }
                },
            ],
        ]);

        $customer = auth()->user()->customer;
        if (!$customer) {
            return response()->json(['message' => 'Không tìm thấy hồ sơ khách hàng'], 404);
        }

        $customer->update($request->only(['fullname','address','phone_number','dob']));

        return response()->json(['message' => 'Cập nhật thành công']);
    }
}