<!doctype html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Nhập thông tin khách hàng</title>
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <style>
            body{font-family:Roboto,system-ui;margin:20px}
            .paper{background:#fff;padding:20px;border-radius:8px;max-width:720px;margin:0 auto}
            label{display:block;margin-top:8px;font-weight:600}
            input{width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px}
            .actions{display:flex;gap:12px;margin-top:14px}
            .error{background:#fee2e2;color:#b91c1c;padding:10px;border-radius:6px}
        </style>
    </head>
    <body>
        <main class="paper">
            <h2>Nhập thông tin khách hàng</h2>
            <div id="flash" style="display:none"></div>

            <form id="customer-form">
                <label for="fullname">Họ và tên</label>
                <input id="fullname" name="fullname" required>

                <label for="address">Địa chỉ</label>
                <input id="address" name="address" required>

                <label for="phone_number">Số điện thoại</label>
                <input id="phone_number" name="phone_number" required>

                <label for="dob">Ngày sinh</label>
                <input id="dob" name="dob" type="date" required>

                <div class="actions">
                    <button type="button" onclick="location.href='/home'">Quay về</button>
                    <button type="submit">Lưu</button>
                </div>
            </form>
        </main>

        <script>
            document.getElementById('customer-form').addEventListener('submit', async function(e) {
                e.preventDefault(); const flash = document.getElementById('flash'); flash.style.display='none';
                const data = {
                    fullname: document.getElementById('fullname').value.trim(),
                    address: document.getElementById('address').value.trim(),
                    phone_number: document.getElementById('phone_number').value.trim(),
                    dob: document.getElementById('dob').value
                };
                // basic phone validation
                if (!/^\d{8,20}$/.test(data.phone_number)) { flash.textContent='Số điện thoại không hợp lệ'; flash.className='error'; flash.style.display='block'; return; }
                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const res = await fetch('{{ route('customer.info.store') }}', { method:'POST', headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN': token }, body: JSON.stringify(data) });
                    const json = await res.json(); if (!res.ok) throw new Error(json.message || 'Lỗi');
                    location.href = json.redirect || '/home';
                } catch (err) { flash.textContent = err.message || 'Có lỗi'; flash.className='error'; flash.style.display='block'; }
            });
        </script>
    </body>
</html>