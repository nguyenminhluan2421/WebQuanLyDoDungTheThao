@extends('layouts.app')

@section('title', 'Tài khoản | BigSport')

@section('content')


<!-- Account Page -->
<div class="account-page">
    <div class="container">
        <div class="row-account">
            <div class="col-2">
                <img src="{{ asset('images/image1.png') }}" width="100%">
            </div>
            <div class="col-2">
                <div class="form-container">
                    <div class="form-btn">
                        <span onclick="login()">Đăng nhập</span>
                        <span onclick="register()">Đăng ký</span>
                        <hr id="Indicator">
                    </div>

                    {{-- Form Đăng nhập --}}
                    <form id="LoginForm" action="{{ route('login') }}" method="POST">
                        @csrf
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="password" name="password" placeholder="Mật khẩu" required>
                        <button type="submit" class="btn">Đăng nhập</button>
                        <a href="#" onclick="alert('Vui lòng liên hệ quản trị viên để được hỗ trợ')">Quên mật khẩu?</a>
                    </form>

                    {{-- Form Đăng ký --}}
                    <form id="RegForm" action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="row-account">
                            <div class="col">
                                <input type="text" name="first_name" placeholder="Họ" required>
                            </div>
                            <div class="col">
                                <input type="text" name="last_name" placeholder="Tên" required>
                            </div>
                        </div>
                        <input type="tel" name="phone" placeholder="Số điện thoại" required>
                        <input type="text" name="address" placeholder="Địa chỉ" required>
                        <label for="dob" style="display:block;text-align:left;font-size:14px;margin-top:5px;">Ngày
                            sinh</label>
                        <input type="date" name="dob" required>

                        <input type="email" name="email" placeholder="Email (Tên đăng nhập)" required>
                        <input type="password" name="password" placeholder="Mật khẩu" required>
                        <input type="password" name="password_confirmation" placeholder="Xác nhận mật khẩu" required>
                        <button type="submit" class="btn">Đăng ký</button>
                    </form>
                    {{-- ✅ Hiển thị thông báo lỗi --}}
                    @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                    @endif

                    {{-- ✅ Hiển thị lỗi validate --}}
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

@endsection


@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    var LoginForm = document.getElementById("LoginForm");
    var RegForm = document.getElementById("RegForm");
    var Indicator = document.getElementById("Indicator");

    // Chuyển qua lại giữa 2 form
    window.register = function() {
        RegForm.style.transform = "translateX(0px)";
        LoginForm.style.transform = "translateX(0px)";
        Indicator.style.transform = "translateX(100px)";
    }

    window.login = function() {
        RegForm.style.transform = "translateX(300px)";
        LoginForm.style.transform = "translateX(300px)";
        Indicator.style.transform = "translateX(0px)";
    }

    // Mặc định hiển thị Login
    login();
});
</script>
@endsection