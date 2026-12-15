@extends('layouts.public')

@section('title', 'Home')

@section('content')

<style>
    .hero {
        background: linear-gradient(120deg, #102d20, #17613c);
        color: white;
        padding: 65px 45px;
        border-radius: 18px;
        position: relative;
        overflow: hidden;
        margin-bottom: 45px;
    }

    .hero::after {
        content: "SPORT";
        position: absolute;
        right: -20px;
        bottom: -35px;
        font-size: 150px;
        font-weight: bold;
        color: rgba(255,255,255,.06);
    }

    .hero-content {
        position: relative;
        z-index: 1;
        max-width: 650px;
    }

    .hero-label {
        color: #9ee6b7;
        font-weight: bold;
        letter-spacing: 2px;
        font-size: 13px;
    }

    .hero h1 {
        font-size: 43px;
        line-height: 1.2;
        margin: 18px 0;
    }

    .hero p {
        color: #d8e9df;
        line-height: 1.8;
        font-size: 16px;
    }

    .hero-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .home-btn {
        display: inline-block;
        padding: 13px 20px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: bold;
    }

    .btn-light {
        background: white;
        color: #14532d;
    }

    .btn-outline {
        border: 1px solid white;
        color: white;
    }

    .section-title {
        margin-bottom: 22px;
    }

    .section-title h2 {
        font-size: 27px;
        margin-bottom: 8px;
        color: #173d29;
    }

    .section-title p {
        color: #777;
        margin: 0;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 45px;
    }

    .stat-card {
        background: white;
        padding: 22px;
        border-radius: 12px;
        border: 1px solid #e5ece7;
    }

    .stat-card strong {
        display: block;
        color: #198754;
        font-size: 28px;
        margin-bottom: 6px;
    }

    .stat-card span {
        color: #777;
        font-size: 14px;
    }

    .sports-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 45px;
    }

    .sport-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        border: 1px solid #e5ece7;
        transition: .2s;
    }

    .sport-card:hover {
        transform: translateY(-5px);
        border-color: #198754;
    }

    .sport-icon {
        font-size: 35px;
        margin-bottom: 15px;
    }

    .sport-card h3 {
        color: #173d29;
        margin: 0 0 8px;
    }

    .sport-card p {
        color: #777;
        font-size: 14px;
        line-height: 1.6;
    }

    .field-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 45px;
    }

    .field-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e5ece7;
    }

    .field-card img {
        width: 100%;
        height: 175px;
        object-fit: cover;
    }

    .field-no-image {
        height: 175px;
        background: #e7f1e9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #198754;
        font-size: 45px;
    }

    .field-info {
        padding: 17px;
    }

    .field-info h3 {
        margin: 0 0 10px;
        color: #173d29;
    }

    .field-info p {
        font-size: 14px;
        color: #777;
        margin: 7px 0;
    }

    .field-status {
        display: inline-block;
        background: #d1e7dd;
        color: #0f5132;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        margin-top: 8px;
    }

    .empty-fields {
        background: white;
        padding: 25px;
        border-radius: 10px;
        color: #777;
        grid-column: 1 / -1;
    }

    .cta {
        background: #e5f1e8;
        padding: 35px;
        border-radius: 15px;
        text-align: center;
        margin-bottom: 15px;
    }

    .cta h2 {
        color: #14532d;
        margin-top: 0;
    }

    .cta p {
        color: #666;
        line-height: 1.7;
    }

    @media(max-width: 750px) {
        .hero {
            padding: 40px 25px;
        }

        .hero h1 {
            font-size: 32px;
        }

        .stats, .sports-grid, .field-grid {
            grid-template-columns: 1fr;
        }

        .hero::after {
            font-size: 80px;
        }
    }
</style>

<section class="hero">
    <div class="hero-content">
        <span class="hero-label">SPORTFIELD INFORMATION SYSTEM</span>

        <h1>Temukan Lapangan Olahraga, Mulai Aksi Hebatmu!</h1>

        <p>
            SportField menyediakan informasi berbagai lapangan olahraga
            untuk membantu kamu menemukan tempat yang sesuai dengan
            kebutuhan aktivitas dan olahraga.
        </p>

        <div class="hero-buttons">
            <a href="{{ route('data') }}" class="home-btn btn-light">
                Jelajahi Lapangan →
            </a>

            <a href="{{ route('profil') }}" class="home-btn btn-outline">
                Tentang SportField
            </a>
        </div>
    </div>
</section>

<section class="stats">
    <div class="stat-card">
        <strong>{{ $totalLapangan }}</strong>
        <span>Total Lapangan Terdaftar</span>
    </div>

    <div class="stat-card">
        <strong>3+</strong>
        <span>Kategori Informasi Olahraga</span>
    </div>

    <div class="stat-card">
        <strong>24/7</strong>
        <span>Akses Informasi Website</span>
    </div>
</section>

<section>
    <div class="section-title">
        <h2>Jelajahi Jenis Olahraga</h2>
        <p>Kenali beberapa jenis lapangan olahraga.</p>
    </div>

    <div class="sports-grid">
        <div class="sport-card">
            <div class="sport-icon">⚽</div>
            <h3>Sepak Bola</h3>
            <p>Informasi lapangan untuk aktivitas sepak bola bersama tim.</p>
        </div>

        <div class="sport-card">
            <div class="sport-icon">🏸</div>
            <h3>Badminton</h3>
            <p>Temukan informasi lapangan untuk bermain badminton.</p>
        </div>

        <div class="sport-card">
            <div class="sport-icon">🏀</div>
            <h3>Basket</h3>
            <p>Informasi tempat bermain dan berlatih olahraga basket.</p>
        </div>
    </div>
</section>

<section>
    <div class="section-title">
        <h2>Lapangan Terbaru</h2>
        <p>Beberapa lapangan yang baru ditambahkan ke SportField.</p>
    </div>

    <div class="field-grid">
        @forelse($sportFields as $field)
            <div class="field-card">

                @if($field->gambar)
                    <img
                        src="{{ route('field.image', ['filename' => basename($field->gambar)]) }}"
                        alt="{{ $field->nama_lapangan }}"
                    >
                @else
                    <div class="field-no-image">⚽</div>
                @endif

                <div class="field-info">
                    <h3>{{ $field->nama_lapangan }}</h3>
                    <p>Jenis: {{ $field->jenis }}</p>
                    <p>Lokasi: {{ $field->lokasi }}</p>

                    <span class="field-status">
                        {{ $field->kondisi }}
                    </span>
                </div>
            </div>
        @empty
            <div class="empty-fields">
                Belum ada lapangan yang ditambahkan.
                Silakan kunjungi kembali nanti.
            </div>
        @endforelse
    </div>

    <a href="{{ route('data') }}" class="home-btn"
       style="background:#198754;color:white;">
        Lihat Semua Lapangan →
    </a>
</section>

<section class="cta">
    <h2>Mulai Temukan Lapangan Favoritmu</h2>
    <p>
        Jelajahi informasi lapangan olahraga yang tersedia
        melalui satu platform SportField.
    </p>
    <a href="{{ route('data') }}" class="home-btn"
       style="background:#14532d;color:white;">
        Lihat Data Lapangan
    </a>
</section>

@endsection