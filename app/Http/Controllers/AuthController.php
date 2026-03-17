<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;


class AuthController extends Controller
{
    //  Trang đăng nhập + đăng ký (chung 1 file)
    public function showAccountPage()
    {
        if (Auth::check()) {
            return redirect()->route('profile');
        }
        return view('account'); 
    }

    public function showProfile()
    {
        $user = Auth::user();

        // Nếu bạn có bảng Customer, ta lấy luôn thông tin chi tiết
        $customer = Customer::where('acc_id', $user->id)->first();

        return view('profile', compact('user', 'customer'));
    }

    //  Xử lý đăng ký
    public function register(Request $request) {
        $today = now()->startOfDay();

        $messages = [
            'phone.numeric' => 'Số điện thoại chỉ được chứa các chữ số.',
            'phone.regex' => 'Số điện thoại phải có đúng 10 chữ số.',
            'phone.digits' => 'Số điện thoại phải có đúng 10 chữ số.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'first_name.required' => 'Vui lòng nhập họ.',
            'last_name.required' => 'Vui lòng nhập tên.',
            'address.required' => 'Vui lòng nhập địa chỉ.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ];

        $request->validate([
            'first_name' => 'required|string|max:120',
            'last_name' => 'required|string|max:120',
            'phone' => [
                'required',
                'numeric',
                'regex:/^[0-9]{10}$/',
                'digits:10',
            ],
            'address' => 'required|string|max:255',
            'dob' => [
                'required',
                'date',
                function ($attribute, $value, $fail) use ($today) {
                    if (strtotime($value) >= $today->timestamp) {
                        $fail('Vui lòng chọn ngày sinh hợp lệ (phải nhỏ hơn ngày hiện tại).');
                    }
                },
            ],
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ], $messages);

        try {
            DB::beginTransaction();

            $fullName = trim($request->first_name . ' ' . $request->last_name);

            $user = User::create([
                'name' => $fullName,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            Customer::create([
                'acc_id' => $user->id,
                'fullname' => $fullName,
                'address' => $request->address,
                'phone_number' => $request->phone,
                'dob' => $request->dob,
            ]);

            DB::commit();

            // 👉 Chuyển sang trang đăng nhập sau khi đăng ký thành công
            return redirect()
                ->route('account')
                ->with('success', 'Đăng ký thành công! Vui lòng đăng nhập để tiếp tục.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->route('account')
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    //  Xử lý đăng nhập
    public function login(Request $request) {
        $oldSessionId = $request->session()->getId();

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $userId = $user->id;
            // $request->session()->regenerate();  

            $guestItems = Redis::hgetall("cart:guest:{$oldSessionId}");
            if ($guestItems) {
                foreach ($guestItems as $pid => $qty) {
                    Redis::hincrby("cart:user:{$userId}", $pid, $qty);
                }
                Redis::del("cart:guest:{$oldSessionId}");
            }

            

            if ($user->is_admin) {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('home')->with('success', 'Đăng nhập thành công!');
            }
        }

        return back()->with('error', 'Sai email hoặc mật khẩu!');
    }

    //  Trang home
    public function home() {
        $user = Auth::user();
        return view('home', ['email' => $user ? $user->email : null]);
    }

    //  Đăng xuất
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Đã đăng xuất.');
    }

    public function showSettings()
    {
        $customer = auth()->user(); // hoặc lấy dữ liệu user đang đăng nhập
        return view('settings', compact('customer'));
    }

    // Hiển thị form đổi mật khẩu
    public function showChangePasswordForm()
    {
        return view('account.settings');
    }

    // Xử lý đổi mật khẩu
    public function changePassword(Request $request)
    {
        $messages = [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại',
            'new_password.required' => 'Vui lòng nhập mật khẩu mới',
            'new_password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự',
            'new_password.confirmed' => 'Xác nhận mật khẩu mới không khớp',
        ];
    
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ], $messages);
    
        $user = Auth::user();
    
        // Kiểm tra mật khẩu hiện tại
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Mật khẩu hiện tại không đúng'], 422);
        }
    
        // Kiểm tra trùng mật khẩu
        if (Hash::check($request->new_password, $user->password)) {
            return response()->json(['message' => 'Mật khẩu mới không được trùng mật khẩu cũ'], 422);
        }
    
        // Cập nhật mật khẩu
        $user->password = Hash::make($request->new_password);
        $user->save();
    
        return response()->json(['message' => 'Đổi mật khẩu thành công'], 200);
    }

}