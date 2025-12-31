<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/font/bootstrap-icons.css') }}">

    <style>
        :root {
            --accent-color: #559bcc;
            --nav-color: #2d465e;
            --bg-light: #f5f7fb;
            --card-bg: #ffffff;
            --text-muted: #6c757d;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: var(--bg-light);
            color: var(--nav-color);
        }

        /* ===== ADMIN HEADER ===== */
        .admin-header {
            background: #ffffff;
            padding: 14px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .admin-logo {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .admin-logo span { color: var(--accent-color); }

        /* ===== ADMIN NAV ===== */
        .admin-nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .admin-nav a {
            color: var(--nav-color);
            font-weight: 500;
            text-decoration: none;
            position: relative;
            padding: 8px 4px;
            transition: color 0.3s ease;
        }

        .admin-nav a:hover, .admin-nav a.active {
            color: var(--accent-color);
        }

        /* ===== HAMBURGER BUTTON ===== */
        .hamburger {
            display: none; /* Desktop par hidden */
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            z-index: 1000;
        }

        .hamburger span {
            display: block;
            width: 25px;
            height: 3px;
            background: var(--nav-color);
            transition: 0.3s;
            border-radius: 2px;
        }

        /* ===== MOBILE RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hamburger { display: flex; }

            .admin-nav {
                position: absolute;
                top: 100%;
                right: 20px;
                background: white;
                flex-direction: column;
                width: 200px;
                padding: 20px;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                display: none; /* Initially hide */
                gap: 10px;
            }

            .admin-nav.show { display: flex; }

            .admin-nav a {
                width: 100%;
                padding: 12px;
                background: #f8f9fa;
                border-radius: 8px;
            }

            /* Hamburger to X Animation */
            .hamburger.active span:nth-child(1) { transform: translateY(8px) rotate(45deg); }
            .hamburger.active span:nth-child(2) { opacity: 0; }
            .hamburger.active span:nth-child(3) { transform: translateY(-8px) rotate(-45deg); }
        }

        .admin-container { max-width: 1200px; margin: 35px auto; padding: 0 20px; }
    </style>
</head>
<body>

<header class="admin-header">
    <div class="admin-logo">
        Soft<span>Dap</span> Admin
    </div>

    <div class="hamburger" id="hamburgerBtn" onclick="toggleMenu()">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <nav class="admin-nav" id="adminNav">
        <a href="{{ route('admin.chats.index') }}" class="{{ request()->routeIs('admin.chats.*') ? 'active' : '' }}">💬 Chats</a>
        <a href="{{ route('admin.contacts.index') }}" class="{{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">📩 Contacts</a>
        <a href="{{ route('admin.blogs.index') }}" class="{{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">📝 Blogs</a>
    </nav>
</header>

<div class="admin-container">
    @yield('content')
</div>

<script>
    function toggleMenu() {
        const nav = document.getElementById('adminNav');
        const btn = document.getElementById('hamburgerBtn');
        nav.classList.toggle('show');
        btn.classList.toggle('active');
    }
</script>

</body>
</html>