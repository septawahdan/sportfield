@extends('layouts.public')

@section('title', 'Contact')

@section('content')

<style>
    .contact-hero {
        background: linear-gradient(120deg, #102d20, #17613c);
        color: white;
        padding: 50px 40px;
        border-radius: 16px;
        margin-bottom: 35px;
    }

    .contact-hero span {
        color: #a8e6ba;
        font-size: 13px;
        font-weight: bold;
        letter-spacing: 2px;
    }

    .contact-hero h1 {
        font-size: 38px;
        margin: 15px 0;
    }

    .contact-hero p {
        color: #d8e9df;
        line-height: 1.8;
        max-width: 650px;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 22px;
    }

    .contact-info, .contact-form {
        background: white;
        padding: 28px;
        border-radius: 12px;
        border: 1px solid #e5ece7;
    }

    .contact-info h2, .contact-form h2 {
        color: #14532d;
        margin-top: 0;
    }

    .info-item {
        padding: 17px 0;
        border-bottom: 1px solid #eee;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-item strong {
        color: #14532d;
        display: block;
        margin-bottom: 7px;
    }

    .info-item p {
        color: #777;
        margin: 0;
        line-height: 1.6;
    }

    .contact-form label {
        display: block;
        font-weight: bold;
        color: #333;
        margin: 15px 0 7px;
    }

    .contact-form input,
    .contact-form textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-family: Arial, sans-serif;
        font-size: 14px;
    }

    .contact-form textarea {
        min-height: 130px;
        resize: vertical;
    }

    .contact-form button {
        margin-top: 18px;
        padding: 13px 20px;
        background: #198754;
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
    }

    .contact-form button:hover {
        background: #14532d;
    }

    .contact-note {
        background: #e5f1e8;
        padding: 25px;
        border-radius: 12px;
        margin-top: 25px;
        text-align: center;
    }

    .contact-note h3 {
        color: #14532d;
        margin-top: 0;
    }

    .contact-note p {
        color: #666;
        line-height: 1.7;
    }

    .contact-note a {
        display: inline-block;
        background: #14532d;
        color: white;
        padding: 12px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }

    @media(max-width: 750px) {
        .contact-grid {
            grid-template-columns: 1fr;
        }

        .contact-hero {
            padding: 35px 23px;
        }

        .contact-hero h1 {
            font-size: 30px;
        }
    }
</style>

<section class="contact-hero">
    <span>GET IN TOUCH</span>

    <h1>Hubungi SportField</h1>

    <p>
        Punya pertanyaan, saran, atau ingin mengetahui lebih lanjut
        tentang informasi lapangan olahraga? Kami siap menerima
        pesan dan masukan dari kamu.
    </p>
</section>

<div class="contact-grid">

    <div class="contact-info">
        <h2>Informasi Kontak</h2>

        <div class="info-item">
            <strong>📍 Alamat</strong>
            <p>Informasi alamat pengelola SportField.</p>
        </div>

        <div class="info-item">
            <strong>📧 Email</strong>
            <p>sportfield@example.com</p>
        </div>

        <div class="info-item">
            <strong>📞 Telepon</strong>
            <p>Belum tersedia</p>
        </div>

        <div class="info-item">
            <strong>🕒 Jam Layanan</strong>
            <p>Senin - Jumat</p>
            <p>08.00 - 16.00 WIB</p>
        </div>
    </div>

    <div class="contact-form">
        <h2>Kirim Pesan</h2>

        <p style="color:#777;line-height:1.6;">
            Silakan isi formulir berikut untuk menyampaikan
            pertanyaan atau masukan.
        </p>

        <form action="mailto:sportfield@example.com"
              method="POST"
              enctype="text/plain">

            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="Nama"
                   placeholder="Masukkan nama kamu" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="Email"
                   placeholder="Masukkan email kamu" required>

            <label for="subjek">Subjek</label>
            <input type="text" id="subjek" name="Subjek"
                   placeholder="Subjek pesan" required>

            <label for="pesan">Pesan</label>
            <textarea id="pesan" name="Pesan"
                      placeholder="Tulis pesan kamu di sini..."
                      required></textarea>

            <button type="submit">Kirim Pesan →</button>
        </form>
    </div>

</div>

<section class="contact-note">
    <h3>Terima Kasih Telah Mengunjungi SportField</h3>

    <p>
        Kami berharap SportField dapat membantu kamu
        mendapatkan informasi lapangan olahraga dengan mudah.
    </p>

    <a href="{{ route('data') }}">Lihat Data Lapangan</a>
</section>

@endsection