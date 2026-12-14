<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SportField</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7f6;
            color: #222;
        }

        nav {
            background: #202020;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-bottom: 4px solid #198754;
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: bold;
            text-decoration: none;
        }

        .menu {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .menu a {
            color: white;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 5px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #198754;
        }

        .menu .login {
            background: #198754;
            font-weight: bold;
        }

        main {
            padding: 40px 7%;
            min-height: 65vh;
        }

        footer {
            background: #202020;
            color: white;
            text-align: center;
            padding: 22px;
            border-top: 4px solid #198754;
        }

        @media(max-width: 700px) {
            nav {
                justify-content: center;
            }

            .menu {
                justify-content: center;
            }

            main {
                padding: 25px 5%;
            }
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="brand">
        SPORTFIELD
    </a>

    <div class="menu">
        <a href="{{ route('home') }}"
           class="{{ request()->routeIs('home') ? 'active' : '' }}">
            Home
        </a>

        <a href="{{ route('profil') }}"
           class="{{ request()->routeIs('profil') ? 'active' : '' }}">
            Profil
        </a>

        <a href="{{ route('data') }}"
           class="{{ request()->routeIs('data') ? 'active' : '' }}">
            Data Lapangan
        </a>

        <a href="{{ route('about') }}"
           class="{{ request()->routeIs('about') ? 'active' : '' }}">
            About
        </a>

        <a href="{{ route('contact') }}"
           class="{{ request()->routeIs('contact') ? 'active' : '' }}">
            Contact
        </a>

        <a href="{{ route('login') }}" class="login">
            Login Admin
        </a>
    </div>
</nav>

<main>
    @if(session('success'))
        <div style="background:#d1e7dd;color:#0f5132;padding:12px;margin-bottom:20px;border-radius:5px;">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

<footer>
    <strong>SPORTFIELD</strong>
    <p>Sistem Informasi Lapangan Olahraga</p>
    &copy; {{ date('Y') }} SportField. All Rights Reserved.
</footer>

</body>
</html>