@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard')

@section('content')

<style>
    .welcome {
        background: #198754;
        color: white;
        padding: 25px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .welcome h2 {
        margin-top: 0;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 8px #0000000d;
        border-left: 5px solid #198754;
    }

    .stat-card h3 {
        color: #666;
        font-size: 15px;
    }

    .stat-card h1 {
        font-size: 32px;
        margin-bottom: 0;
    }

    .quick-menu {
        background: white;
        padding: 25px;
        border-radius: 8px;
        margin-top: 25px;
    }

    @media(max-width: 700px) {
        .stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="welcome">
    <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
    <p>
        Selamat datang di halaman Administrator SportField.
        Kelola informasi lapangan olahraga dan pengguna melalui dashboard ini.
    </p>
</div>

<div class="stats">

    <div class="stat-card">
        <h3>Total Lapangan</h3>
        <h1>{{ $totalLapangan }}</h1>
    </div>

    <div class="stat-card">
        <h3>Total User</h3>
        <h1>{{ $totalUser }}</h1>
    </div>

    <div class="stat-card">
        <h3>Total Admin</h3>
        <h1>{{ $totalAdmin }}</h1>
    </div>

</div>

<div class="quick-menu">
    <h3>Menu Pengelolaan</h3>

    <p>Kelola seluruh data SportField melalui menu berikut:</p>

    <a href="{{ route('admin.sport-fields.index') }}"
       class="btn btn-success">
        Data Lapangan
    </a>

    <a href="{{ route('admin.users.index') }}"
       class="btn btn-secondary">
        Data User
    </a>
</div>

@endsection