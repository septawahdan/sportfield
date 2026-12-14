@extends('layouts.public')

@section('title', 'Profil')

@section('content')

<style>
    .profile-hero {
        background: linear-gradient(120deg, #102d20, #17613c);
        color: white;
        padding: 55px 40px;
        border-radius: 16px;
        margin-bottom: 35px;
    }

    .profile-hero span {
        color: #a8e6ba;
        font-size: 13px;
        font-weight: bold;
        letter-spacing: 2px;
    }

    .profile-hero h1 {
        font-size: 38px;
        margin: 15px 0;
    }

    .profile-hero p {
        color: #d8e9df;
        line-height: 1.8;
        max-width: 700px;
    }

    .profile-section {
        background: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 22px;
        border: 1px solid #e5ece7;
    }

    .profile-section h2 {
        color: #14532d;
        margin-top: 0;
        font-size: 24px;
    }

    .profile-section p {
        color: #666;
        line-height: 1.9;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .profile-card {
        background: #eaf3ed;
        padding: 23px;
        border-radius: 10px;
        border-bottom: 4px solid #198754;
    }

    .profile-card h3 {
        color: #14532d;
        margin-top: 0;
    }

    .profile-card p {
        color: #666;
        line-height: 1.7;
        font-size: 14px;
    }

    .profile-number {
        font-size: 30px;
        margin-bottom: 12px;
    }

    .profile-bottom {
        background: #14532d;
        color: white;
        padding: 30px;
        border-radius: 12px;
        text-align: center;
    }

    .profile-bottom p {
        color: #d8e9df;
        line-height: 1.7;
    }

    .profile-bottom a {
        display: inline-block;
        background: white;
        color: #14532d;
        padding: 12px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        margin-top: 10px;
    }

    @media(max-width: 700px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }

        .profile-hero {
            padding: 35px 23px;
        }

        .profile-hero h1 {
            font-size: 30px;
        }
    }
</style>

<section class="profile-hero">
    <span>ABOUT OUR PLATFORM</span>
    <h1>Mengenal SportField</h1>

    <p>
        SportField merupakan sistem informasi lapangan olahraga
        yang dirancang untuk membantu masyarakat memperoleh informasi
        mengenai berbagai fasilitas olahraga secara mudah dan praktis.
    </p>
</section>

<section class="profile-section">
    <h2>Tentang Kami</h2>

    <p>
        SportField hadir sebagai platform informasi yang menyediakan
        data lapangan olahraga dalam satu tempat. Melalui website ini,
        pengunjung dapat melihat nama lapangan, jenis olahraga, lokasi,
        gambar, serta kondisi lapangan yang tersedia.
    </p>

    <p>
        Sistem ini juga dilengkapi dengan halaman administrasi
        untuk membantu pengelola dalam menambahkan, memperbarui,
        dan menghapus informasi lapangan.
    </p>
</section>

<div class="profile-grid">

    <div class="profile-card">
        <div class="profile-number">🎯</div>
        <h3>Visi</h3>
        <p>
            Menjadi platform informasi lapangan olahraga
            yang mudah diakses dan bermanfaat bagi masyarakat.
        </p>
    </div>

    <div class="profile-card">
        <div class="profile-number">🚀</div>
        <h3>Misi</h3>
        <p>
            Menyediakan informasi lapangan yang jelas,
            terstruktur, dan mudah diperbarui.
        </p>
    </div>

    <div class="profile-card">
        <div class="profile-number">🤝</div>
        <h3>Tujuan</h3>
        <p>
            Membantu pengunjung menemukan informasi fasilitas
            olahraga sesuai kebutuhan mereka.
        </p>
    </div>

</div>

<section class="profile-section">
    <h2>Fitur SportField</h2>

    <p>Beberapa fitur yang tersedia dalam sistem SportField:</p>

    <ul style="color:#666;line-height:2;">
        <li>Informasi berbagai jenis lapangan olahraga.</li>
        <li>Informasi gambar, lokasi, dan kondisi lapangan.</li>
        <li>Pengelolaan data lapangan melalui Admin Panel.</li>
        <li>Pengelolaan akun pengguna.</li>
        <li>Export laporan data lapangan ke PDF.</li>
    </ul>
</section>

<section class="profile-bottom">
    <h2>SportField – Informasi Olahraga dalam Satu Platform</h2>

    <p>
        Temukan informasi lapangan olahraga dengan lebih mudah
        melalui SportField.
    </p>

    <a href="{{ route('data') }}">Jelajahi Data Lapangan →</a>
</section>

@endsection