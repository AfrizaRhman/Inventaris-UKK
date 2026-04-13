<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #000080;
            color: white;
            position: fixed;
            padding-top: 10px;
            transition: all 0.3s ease;
        }

        .sidebar-title {
            padding: 15px 20px;
            font-size: 18px;
            font-weight: bold;
        }

        .sidebar-section {
            display: block;
            padding: 10px 20px;
            font-size: 12px;
            color: #c7d2fe;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-item {
            display: block;
            padding: 10px 20px;
            margin: 4px 10px;
            border-radius: 10px;
            color: #e0e7ff;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s ease;
            
        }

        .sidebar-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .sidebar-item.active {
            background: blue;
            color: white;
            font-weight: 500;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .content {
            margin-left: 240px;
            transition: all 0.3s ease;
        }

        .topbar {
            background: url('https://media.istockphoto.com/id/1195458582/id/foto/pemandangan-udara-pegunungan-berkabut-saat-matahari-terbit.jpg?s=1024x1024&w=is&k=20&c=rqFmgiZSq7J_V_oezzyEmh7XUuhjMvBfqJDCb1N7TH8=');
            background-size: cover;
            height: 300px;
            color: white;
            padding: 50px;
        }

        .sidebar-dropdown-menu {
            background: #000080;
            border: none;
            border-radius: 10px;
            margin-left: 15px;
            padding: 5px;
        }

        .sidebar-dropdown-menu .dropdown-item {
            color: #e0e7ff;
            border-radius: 6px;
            padding: 8px 12px;
        }

        .sidebar-dropdown-menu .dropdown-item:hover {
            background: blue;
            color: #fff;
        }

        .sidebar-dropdown-menu .dropdown-item.active {
            background: blue;
            color: #fff;
        }

        .dropdown-menu {
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div id="sidebar" class="sidebar">

        <h5 class="sidebar-title">Menu</h5>

        <a href="{{ route('dashboard') }}"
            class="sidebar-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="fa-brands fa-microsoft"></i> Dashboard
        </a>

        <small class="sidebar-section">Items Data</small>

        @if(auth()->user()->role == 'admin')
        <a href="/categories"
            class="sidebar-item {{ request()->is('categories*') ? 'active' : '' }}">
            <i class="fa-solid fa-layer-group"></i> Category
        </a>
        @endif

        <a href="/items"
            class="sidebar-item {{ request()->is('items*') ? 'active' : '' }}">
            <i class="fa-solid fa-boxes-stacked"></i> Items
        </a>

        @if(auth()->user()->role == 'operator')
        <a href="/lendings"
            class="sidebar-item {{ request()->is('lendings*') ? 'active' : '' }}">
            <i class="fa-solid fa-arrow-right-arrow-left"></i> Lending
        </a>
        @endif

        <small class="sidebar-section">Accounts</small>

        <div class="dropdown">
            <a class="sidebar-item dropdown-toggle {{ request()->is('users*') ? 'active' : '' }}"
                data-bs-toggle="dropdown">
                <i class="fa-solid fa-user"></i> Users
            </a>

            <ul class="dropdown-menu sidebar-dropdown-menu">

                <li>
                    <a class="dropdown-item {{ request('role') == 'admin' ? 'active' : '' }}"
                        href="{{ route('users.index', ['role' => 'admin']) }}">
                        Admin
                    </a>
                </li>

                <li>
                    <a class="dropdown-item {{ request('role') == 'operator' ? 'active' : '' }}"
                        href="{{ route('users.index', ['role' => 'operator']) }}">
                        operator
                    </a>
                </li>
            </ul>
        </div>

    </div>

    <div id="content" class="content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <span class="hamburger text-white" onclick="toggleSidebar()">☰</span>
                <h5 class="mb-0">Welcome Back, {{ auth()->user()->role }} Wikrama</h5>
            </div>
            <div>{{ date('d F Y') }}</div>
        </div>
        <div class="p-4">
            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleSidebar() {
            let sidebar = document.getElementById('sidebar');
            let content = document.getElementById('content');

            sidebar.classList.toggle('hide');
            content.classList.toggle('full');
        }
    </script>

</body>

</html>