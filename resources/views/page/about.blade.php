@extends('layouts.public')

@section('title', 'About')

@section('content')

<style>
    .about-hero {
        background: linear-gradient(120deg, #102d20, #17613c);
        color: white;
        padding: 55px 40px;
        border-radius: 16px;
        margin-bottom: 35px;
    }

    .about-hero span {
        color: #a8e6ba;
        font-size: 13px;
        font-weight: bold;
        letter-spacing: 2px;
    }

    .about-hero h1 {
        font-size: 38px;
        margin: 15px 0;
    }

    .about-hero p {
        color: #d8e9df;
        line-height: 1.8;
        max-width: 700px;
    }

    .about-section {
        margin-bottom: 35px;
    }

    .about-section h2 {
        color: #14532d;
        font-size: 26px;
        margin-bottom: 12px;
    }

    .about-section > p {
        color: #666;
        line-height: 1.9;
    }

    .feature-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-top: 22px;
    }

    .feature-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        border: 1px solid #e5ece7;
        transition: .2s;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        border-color: #198754;
    }

    .feature-icon {
        font-size: 35px;
        margin-bottom: 15px;
    }

    .feature-card h3 {
        color: #14532d;
        margin: 0 0 10px;
    }

    .feature-card p {
        color: #777;
        font-size: 14px;
        line-height: 1.7;
    }

    .steps {
        background: white;
        padding: 28px;
        border-radius: 12px;
        border: 1px solid #e5ece7;
    }

    .step {
        display: flex;
        gap: 18px;
        margin-bottom: 22px;
    }

    .step:last-child {
        margin-bottom: 0;
    }

    .step-number {
        min-width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #198754;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: bold;
    }

    .step h3 {
        color: #14532d;
        margin: 0 0 7px;
    }

    .step p {
        color: #777;
        line-height: 1.6;
        margin: 0;
    }

    .about-cta {
        background: #14532d;
        color: white;
        padding: 35px;
        border-radius: 14px;
        text-align: center;
    }

    .about-cta p {
        color: #d8e9df;
        line-height: 1.7;
    }

    .about-cta a {
        display: inline-block;
        background: white;
        color: #14532d;
        text-decoration: none;
        font-weight: bold;
        padding: 12px 20px;
        border-radius: 6px;
        margin-top: 10px;
    }

    @media(max-width: 750px) {
        .feature-grid {
            grid-template-columns: 1fr;
        }

        .about-hero {
            padding: 35px 23px;
        }

        .about-hero h1 {
            font-size: 30px;
        }
    }
</style>

<section class="about-hero">
    <span>DISCOVER SPORTFIELD</span>

    <h1>Lebih Dekat dengan Dunia Olahraga</h1>

    <p>
        SportField hadir sebagai solusi informasi digital
        untuk membantu masyarakat mengenal dan menemukan
        berbagai fasilitas lapangan olahraga dengan mudah.
    </p>
</section>

<section class="about-section">
    <h2>Apa yang Membuat SportField Berbeda?</h2>

    <p>
        SportField menggabungkan informasi lapangan olahraga
        ke dalam satu website. Pengunjung dapat melihat informasi
        lapangan, sedangkan admin memiliki fasilitas untuk
        mengelola data secara terstruktur.
    </p>

    <div class="feature-grid">

        <div class="feature-card">
            <div class="feature-icon">🔎</div>
            <h3>Informasi Mudah</h3>
            <p>
                Pengunjung dapat melihat nama, jenis, lokasi,
                gambar, dan kondisi lapangan.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💻</div>
            <h3>Pengelolaan Digital</h3>
            <p>
                Admin dapat menambah, mengedit, dan menghapus
                informasi lapangan melalui halaman khusus.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📄</div>
            <h3>Laporan Data</h3>
            <p>
                Data lapangan dapat disusun menjadi laporan
                dan diekspor dalam format PDF.
            </p>
        </div>

    </div>
</section>

<section class="about-section">
    <h2>Bagaimana SportField Bekerja?</h2>

    <div class="steps">

        <div class="step">
            <div class="step-number">1</div>
            <div>
                <h3>Admin Mengelola Data</h3>
                <p>
                    Admin masuk ke sistem dan menambahkan informasi
                    lapangan olahraga.
                </p>
            </div>
        </div>

        <div class="step">
            <div class="step-number">2</div>
            <div>
                <h3>Data Tersimpan</h3>
                <p>
                    Informasi lapangan disimpan ke dalam database
                    SportField.
                </p>
            </div>
        </div>

        <div class="step">
            <div class="step-number">3</div>
            <div>
                <h3>Pengunjung Melihat Informasi</h3>
                <p>
                    Data yang sudah tersedia dapat dilihat
                    melalui halaman Data Lapangan.
                </p>
            </div>
        </div>

    </div>
</section>

<section class="about-cta">
    <h2>Jelajahi SportField Sekarang</h2>

    <p>
        Temukan berbagai informasi lapangan olahraga
        melalui satu platform yang praktis.
    </p>

    <a href="{{ route('data') }}">
        Lihat Data Lapangan →
    </a>
</section>

@endsection