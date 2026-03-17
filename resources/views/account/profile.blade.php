@extends('layouts.app')

@section('title', 'Hồ sơ khách hàng')

@section('content')
<div class="profile-container">
    <div class="profile-card">
        <h1 class="profile-title">HỒ SƠ KHÁCH HÀNG</h1>
        <div class="profile-sub">Cập nhật thông tin cá nhân của bạn</div>

        <div id="flash" style="display:none"></div>

        <form id="profile-form">
            <h3 class="section-title">THÔNG TIN CÁ NHÂN</h3>

            <label for="fullname">Họ và tên <span class="required">*</span></label>
            <input id="fullname" name="fullname" type="text" value="{{ $customer->fullname ?? '' }}"
                placeholder="Họ và tên" required>

            <label for="address">Địa chỉ <span class="required">*</span></label>
            <input id="address" name="address" type="text" value="{{ $customer->address ?? '' }}" placeholder="Địa chỉ"
                required>

            <label for="phone_number">Số điện thoại <span class="required">*</span></label>
            <input id="phone_number" name="phone_number" type="tel" value="{{ $customer->phone_number ?? '' }}"
                placeholder="Số điện thoại" pattern="[0-9]{10}" title="Số điện thoại phải có đúng 10 chữ số"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)" required>

            <label for="dob">Ngày sinh <span class="required">*</span></label>
            <input id="dob" name="dob" type="date" value="{{ $customer->dob ?? '' }}" max="{{ date('Y-m-d') }}"
                required>

            <div class="actions">
                <button type="button" onclick="location.href='{{ route('orders.history') }}'">Lịch sử mua hàng</button>
                <button type="submit">Lưu thay đổi</button>
            </div>
        </form>

        <div class="extra-actions">
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-outline-danger">Đăng xuất</button>
            </form>
            <button onclick="location.href='{{ route('settings') }}'" class="btn-outline-primary">Đổi
                mật khẩu</button>
        </div>
    </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('styles')
<style>
/* Tổng thể căn giữa vùng hồ sơ */
.profile-container {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 60px 20px;
    background: linear-gradient(135deg, #fff 0%, #ffe5e5 100%);
}

/* Thẻ form */
.profile-card {
    background: #fff;
    padding: 40px 50px;
    border-radius: 20px;
    width: 100%;
    max-width: 520px;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    animation: fadeIn 0.5s ease;
}

.profile-title {
    color: #e53935;
    font-size: 26px;
    margin-bottom: 8px;
    text-align: center;
}

.profile-sub {
    color: #6b7280;
    margin-bottom: 25px;
    font-size: 15px;
    text-align: center;
}

.required {
    color: #e53935;
}

/* Form inputs */
label {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-top: 10px;
    font-size: 14px;
}

input[type=text],
input[type=tel],
input[type=date] {
    width: 100%;
    padding: 12px 15px;
    border: 1.5px solid #e5e7eb;
    border-radius: 10px;
    margin-top: 5px;
    margin-bottom: 12px;
    font-size: 15px;
    transition: 0.2s;
}

input:focus {
    outline: none;
    border-color: #e53935;
    box-shadow: 0 0 0 3px rgba(229, 57, 53, 0.15);
}

/* Nút hành động */
.actions {
    display: flex;
    gap: 12px;
    margin-top: 20px;
}

.actions button {
    flex: 1;
    padding: 12px 0;
    font-weight: 600;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.25s ease;
    font-size: 15px;
}

.actions button[type="button"] {
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #d1d5db;
}

.actions button[type="button"]:hover {
    background: #e5e7eb;
}

.actions button[type="submit"] {
    background: #e53935;
    color: #fff;
    border: none;
    box-shadow: 0 4px 10px rgba(229, 57, 53, 0.3);
}

.actions button[type="submit"]:hover {
    background: #d32f2f;
    transform: translateY(-1px);
}

/* Nút dưới */
.extra-actions {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 25px;
}

.btn-outline-danger,
.btn-outline-primary {
    border: 1.5px solid;
    border-radius: 10px;
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.25s ease;
    font-size: 14px;
}

.btn-outline-danger {
    color: #e53935;
    border-color: #e53935;
    background: transparent;
}

.btn-outline-danger:hover {
    background: #e53935;
    color: white;
}

.btn-outline-primary {
    color: #1d4ed8;
    border-color: #1d4ed8;
    background: transparent;
}

.btn-outline-primary:hover {
    background: #1d4ed8;
    color: white;
}

/* Hiệu ứng flash */
.success {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #6ee7b7;
    padding: 10px;
    border-radius: 10px;
    text-align: center;
}

.error {
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fca5a5;
    padding: 10px;
    border-radius: 10px;
    text-align: center;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endsection

@section('scripts')
<script>
document.getElementById('profile-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const flash = document.getElementById('flash');
    flash.style.display = 'none';
    const data = {
        fullname: document.getElementById('fullname').value.trim(),
        address: document.getElementById('address').value.trim(),
        phone_number: document.getElementById('phone_number').value.trim(),
        dob: document.getElementById('dob').value
    };

    try {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const res = await fetch('/profile', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify(data)
        });
        const json = await res.json();
        flash.textContent = json.message || 'Lưu thành công';
        flash.className = 'success';
        flash.style.display = 'block';
    } catch (err) {
        flash.textContent = err.message || 'Có lỗi xảy ra';
        flash.className = 'error';
        flash.style.display = 'block';
    }
});
</script>
@endsection