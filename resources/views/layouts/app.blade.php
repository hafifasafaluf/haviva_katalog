<!DOCTYPE html>
<html>
<head>
    <title>Katalog Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8ffae 0%, #43c6ac 100%);
            min-height: 100vh;
        }
        .sidebar-admin {
            background: #222;
            color: #fff;
            min-height: 100vh;
            padding: 32px 0;
            position: fixed;
            left: 0;
            top: 0;
            width: 220px;
            z-index: 100;
            display: flex;
            flex-direction: column;
            align-items: start;
        }
        .sidebar-admin h4 {
            padding-left: 24px;
            margin-bottom: 24px;
            font-size: 1.2em;
            font-weight: bold;
        }
        .sidebar-admin nav {
            width: 100%;
        }
        .sidebar-admin a {
            color: #fff;
            display: block;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 8px;
            font-size: 1em;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar-admin a.active, .sidebar-admin a:hover {
            background: #43c6ac;
            color: #222;
        }
        .sidebar-admin .logout-btn {
            width: 90%;
            margin: 24px 5% 0 5%;
        }
        .main-content-admin {
            margin-left: 240px;
            padding: 32px 0 0 0;
        }
        .produk-header {
            background: linear-gradient(90deg, #43c6ac, #f8ffae);
            color: #222;
            padding: 32px 0 24px 0;
            border-radius: 0 0 32px 32px;
            box-shadow: 0 4px 24px rgba(67,198,172,0.12);
            margin-bottom: 32px;
        }
    </style>
</head>
<body>
@if(auth()->check() && auth()->user()->role === 'admin')
<div class="sidebar-admin">
    <h4>Admin Menu</h4>
    <nav>
        <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="/produk" class="{{ request()->is('produk') ? 'active' : '' }}">Produk</a>
        <a href="/produk/create" class="{{ request()->is('produk/create') ? 'active' : '' }}">Tambah Produk</a>
        <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">Admin</a>
    </nav>
    <form action="/logout" method="POST" class="logout-btn">
        @csrf
        <button class="btn btn-danger w-100">Logout</button>
    </form>
</div>
<div class="main-content-admin">
    @yield('content')
</div>
@else
<div class="container mt-4">
    @yield('content')
</div>
@endif
</body>
</html>