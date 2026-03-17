<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class UserController extends Controller
{
    /**
     * Hiển thị danh sách users và form thêm/sửa.
     */
    public function index(Request $request)
    {
        $users = User::paginate(10); // mỗi trang 10 dòng
        $editUser = null;

        // Nếu có ?edit=id trên URL → nạp dữ liệu user để sửa
        if ($request->has('edit')) {
            $editUser = User::find($request->edit);
        }

        return view('ListUsers', compact('users', 'editUser'));
    }

    /**
     * Thêm mới user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'is_admin' => $request->has('is_admin') ? 1 : 0,
            'email_verified_at' => Carbon::now(), // đánh dấu là đã xác thực
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Thêm người dùng thành công!');

    }

    /**
     * Cập nhật user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
    
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
        ]);
    
        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            // Cập nhật is_admin: nếu checkbox tick -> 1, không tick -> 0
            'is_admin' => $request->has('is_admin') ? 1 : 0,
        ];
    
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
    
        // Cập nhật xác thực email
        if ($request->has('verified') && $request->verified == '1') {
            $data['email_verified_at'] = Carbon::now();
        } else {
            $data['email_verified_at'] = null; // bỏ tick nếu muốn
        }
    
        $user->update($data);
    
        return redirect()->route('admin.users.index')->with('success', 'Cập nhật người dùng thành công!');
    }


    /**
     * Xóa user.
     */
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.users.index')->with('success', 'Xóa người dùng thành công!');

    }
}