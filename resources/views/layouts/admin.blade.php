<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SportField Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f5f7;
            color: #222;
        }

        .sidebar {
            position: fixed;
            width: 240px;
            height: 100vh;
            background: #202020;
            color: white;
            padding: 25px 18px;
        }

        .sidebar h2 {
            font-size: 22px;
            margin: 0 0 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            border-radius: 5px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #198754;
        }

        .logout {
            margin-top: 25px;
        }

        .logout button {
            width: 100%;
            background: #dc3545;
            color: white;
            border: 0;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
        }

        .main {
            margin-left: 240px;
            padding: 25px;
        }

        .topbar, .content-card {
            background: white;
            padding: 22px;
            border-radius: 7px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px #0000000d;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h2 { margin: 0; }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            border: 0;
            border-radius: 4px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-success { background: #198754; }
        .btn-warning { background: #f0ad4e; color: #222; }
        .btn-danger { background: #dc3545; }
        .btn-secondary { background: #6c757d; }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th { background: #f5f5f5; }

        .form-group { margin-bottom: 17px; }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .alert {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: #d1e7dd;
            color: #0f5132;
        }

        .alert-error {
            background: #f8d7da;
            color: #842029;
        }

        @media(max-width: 700px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main { margin-left: 0; }
            .topbar { gap: 12px; flex-wrap: wrap; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <h2>SPORTFIELD</h2>
    <a href="{{ route('home') }}" target="_blank">Lihat Website</a>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.sport-fields.index') }}">Data Lapangan</a>
    <a href="{{ route('admin.users.index') }}"
       class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        Users
    </a>

    <form action="{{ route('admin.logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</aside>

<main class="main">
    <header class="topbar">
        <h2>@yield('heading', 'Dashboard')</h2>
        <span>Halo, {{ auth()->user()->name }}</span>
    </header>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

</body>
</html>