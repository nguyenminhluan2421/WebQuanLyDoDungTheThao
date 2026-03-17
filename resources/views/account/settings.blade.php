<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cài đặt</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
    body {
        margin: 0;
        min-height: 100vh;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center
    }

    .paper {
        background: #fff;
        padding: 36px;
        border-radius: 8px;
        width: 100%;
        max-width: 720px
    }

    h1 {
        margin: 0 0 6px;
        font-size: 28px;
        text-align: center;
        letter-spacing: 1px
    }

    .sub {
        color: #6b7280;
        margin-bottom: 20px;
        text-align: center
    }

    .section-title {
        text-align: center;
        margin-top: 22px;
        margin-bottom: 12px;
        font-weight: 600
    }

    label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px
    }

    input[type=text],
    input[type=password] {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        margin-bottom: 12px;
        font-size: 15px
    }

    .btn {
        display: inline-block;
        width: 100%;
        padding: 14px;
        background: #e53935;
        color: #fff;
        border-radius: 8px;
        font-weight: 700;
        border: 0;
        cursor: pointer
    }

    .error {
        background: #fee2e2;
        color: #b91c1c;
        padding: 10px 12px;
        border-radius: 6px;
        margin-bottom: 12px
    }

    .success {
        background: #ecfdf5;
        color: #065f46;
        padding: 10px 12px;
        border-radius: 6px;
        margin-bottom: 12px
    }

    .actions {
        display: flex;
        gap: 12px;
        margin-top: 20px
    }

    .actions button {
        flex: 1;
        padding: 14px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer
    }

    .actions button[type="button"] {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #e5e7eb
    }

    .actions button[type="submit"] {
        background: #e53935;
        color: #fff;
        border: none
    }

    .muted {
        text-align: center;
        margin-top: 14px;
        color: #6b7280
    }
    </style>
</head>

<body>
    <main class="paper">
        <h1>THAY ĐỔI MẬT KHẨU</h1>
        <div class="sub">Cập nhật mật khẩu cho tài khoản của bạn</div>
        <div id="flash" style="display:none"></div>
        <form id="settings-form">
            <h3 class="section-title">MẬT KHẨU</h3>

            <label for="current_password">Mật khẩu hiện tại <span style="color:#e53935">*</span></label>
            <input id="current_password" name="current_password" type="password" placeholder="Nhập mật khẩu hiện tại"
                required>

            <label for="new_password">Mật khẩu mới <span style="color:#e53935">*</span></label>
            <input id="new_password" name="new_password" type="password" placeholder="Nhập mật khẩu mới" required>

            <label for="new_password_confirmation">Xác nhận mật khẩu mới <span style="color:#e53935">*</span></label>
            <input id="new_password_confirmation" name="new_password_confirmation" type="password"
                placeholder="Xác nhận mật khẩu mới" required>

            <div class="actions">
                <button type="button" onclick="location.href='/profile'">Quay về</button>
                <button type="submit">Đổi mật khẩu</button>
            </div>
        </form>
    </main>

    <script>
    document.getElementById('settings-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const flash = document.getElementById('flash');
        flash.style.display = 'none';
        const current = document.getElementById('current_password').value;
        const newp = document.getElementById('new_password').value;
        const conf = document.getElementById('new_password_confirmation').value;

        // Kiểm tra dữ liệu
        if (!current || newp.length < 6 || newp !== conf) {
            flash.classList.remove('error', 'success');
            flash.classList.add('error');
            flash.textContent = 'Vui lòng kiểm tra dữ liệu';
            flash.style.display = 'block';
            return;
        }

        try {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const res = await fetch('/settings/change-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    current_password: current,
                    new_password: newp,
                    new_password_confirmation: conf
                })
            });

            let json = {};
            const contentType = res.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                json = await res.json();
            }

            flash.classList.remove('error', 'success');
            if (!res.ok) {
                throw new Error(json.message || 'Lỗi không xác định');
            }

            flash.classList.add('success');
            flash.textContent = json.message || 'Đổi mật khẩu thành công';
            flash.style.display = 'block';
        } catch (err) {
            flash.classList.remove('error', 'success');
            flash.classList.add('error');
            flash.textContent = err.message || 'Có lỗi xảy ra';
            flash.style.display = 'block';
        }

    });
    </script>

</body>

</html>