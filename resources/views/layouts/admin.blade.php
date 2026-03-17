<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- ✅ Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ✅ Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
        margin: 0;
    }

    /* === SIDEBAR === */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 250px;
        background-color: #ffffff;
        border-right: 1px solid #dee2e6;
        padding-top: 70px;
        transition: all 0.3s ease;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
    }

    .sidebar.collapsed {
        width: 80px;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #495057;
        text-decoration: none;
        padding: 12px 20px;
        font-size: 0.95rem;
        border-left: 4px solid transparent;
        transition: all 0.3s;
        border-radius: 6px;
        margin: 4px 10px;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background-color: #e7f1ff;
        color: #0d6efd;
        border-left-color: #0d6efd;
    }

    .sidebar.collapsed a span {
        display: none;
    }

    .sidebar h6 {
        color: #6c757d;
        text-transform: uppercase;
        font-size: 0.75rem;
        padding: 0 20px;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    /* === NAVBAR === */
    .navbar {
        background-color: #ffffff;
        border-bottom: 1px solid #dee2e6;
        color: #212529;
        padding: 10px 20px;
        z-index: 1001;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .navbar .btn {
        border-radius: 30px;
    }

    .navbar-brand {
        font-weight: 600;
        color: #0d6efd !important;
    }

    /* === MAIN CONTENT === */
    .content {
        margin-left: 250px;
        padding: 30px;
        transition: all 0.3s ease;
    }

    .content.collapsed {
        margin-left: 80px;
    }

    /* === TOGGLE BUTTON === */
    .toggle-btn {
        border: none;
        background: none;
        color: #0d6efd;
        font-size: 1.3rem;
        cursor: pointer;
    }

    /* === SCROLLBAR === */
    .sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: #ced4da;
        border-radius: 3px;
    }

    /* === SMALL SCREEN === */
    @media (max-width: 992px) {
        .sidebar {
            left: -250px;
        }

        .sidebar.active {
            left: 0;
            z-index: 1050;
        }

        .content {
            margin-left: 0;
        }
    }
    </style>
</head>

<body>
    <!-- ✅ Navbar -->
    <nav class="navbar fixed-top">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <button class="toggle-btn" id="sidebarToggle"><i class="bi bi-list"></i></button>
                <a class="navbar-brand ms-2" href="{{ route('admin.dashboard') }}">Admin Panel</a>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-house-door"></i> Trang chủ
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- ✅ Sidebar -->
    <div class="sidebar" id="sidebar">
        <h6 class="mt-3 mb-2">Quản lý</h6>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> <span>Tổng quan</span>
        </a>
        <a href="{{ route('admin.products.index') }}"
            class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-bag"></i> <span>Sản phẩm</span>
        </a>
        <a href="{{ route('admin.categories.index') }}"
            class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-folder"></i> <span>Danh mục</span>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> <span>Đơn hàng</span>
        </a>
        <a href="{{ route('admin.customers.index') }}"
            class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> <span>Người dùng</span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> <span>Tài khoản</span>
        </a>
    </div>

    <!-- ✅ Main Content -->
    <div class="content" id="mainContent">
        @yield('content')
    </div>

    <!-- ✅ Script Toggle Sidebar -->
    <script>
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('mainContent');

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        content.classList.toggle('collapsed');
    });
    </script>
</body>

</html>