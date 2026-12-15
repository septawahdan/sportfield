@extends('layouts.public')

@section('title', 'Data Lapangan')

@section('content')

<style>
    .data-hero {
        background: linear-gradient(120deg, #102d20, #17613c);
        color: white;
        padding: 50px 40px;
        border-radius: 16px;
        margin-bottom: 35px;
    }

    .data-hero span {
        color: #a8e6ba;
        font-size: 13px;
        font-weight: bold;
        letter-spacing: 2px;
    }

    .data-hero h1 {
        font-size: 36px;
        margin: 15px 0;
    }

    .data-hero p {
        color: #d8e9df;
        line-height: 1.8;
        max-width: 650px;
    }

    .data-summary {
        background: white;
        padding: 22px;
        border-radius: 12px;
        border: 1px solid #e5ece7;
        margin-bottom: 30px;
    }

    .data-summary strong {
        display: block;
        font-size: 30px;
        color: #198754;
        margin-bottom: 5px;
    }

    .data-summary span {
        color: #777;
        font-size: 14px;
    }

    .section-heading {
        margin-bottom: 22px;
    }

    .section-heading h2 {
        color: #14532d;
        font-size: 25px;
        margin-bottom: 7px;
    }

    .section-heading p {
        color: #777;
    }

    .field-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .field-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e5ece7;
        transition: .2s;
    }

    .field-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px #00000012;
    }

    .field-card img {
        width: 100%;
        height: 190px;
        object-fit: cover;
        display: block;
    }

    .no-image {
        height: 190px;
        background: #e5f1e8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 50px;
        color: #198754;
    }

    .field-info {
        padding: 20px;
    }

    .field-id {
        color: #198754;
        font-size: 12px;
        font-weight: bold;
    }

    .field-info h3 {
        color: #173d29;
        margin: 10px 0;
        font-size: 19px;
    }

    .field-info p {
        color: #777;
        font-size: 14px;
        margin: 9px 0;
        line-height: 1.5;
    }

    .field-status {
        display: inline-block;
        background: #d1e7dd;
        color: #0f5132;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        margin-top: 10px;
    }

    .empty-data {
        background: white;
        padding: 40px 20px;
        border-radius: 12px;
        text-align: center;
        color: #777;
        grid-column: 1 / -1;
    }

    .empty-data h3 {
        color: #14532d;
    }

    @media(max-width: 850px) {
        .field-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .field-grid {
            grid-template-columns: 1fr;
        }

        .data-hero {
            padding: 35px 23px;
        }

        .data-hero h1 {
            font-size: 29px;
        }
    }
</style>

<section class="data-hero">
    <span>SPORTFIELD DIRECTORY</span>

    <h1>Temukan Lapangan Olahraga</h1>

    <p>
        Jelajahi berbagai informasi lapangan olahraga yang tersedia.
        Lihat gambar, jenis olahraga, lokasi, dan kondisi lapangan
        sebelum menentukan pilihan.
    </p>
</section>

<div class="data-summary">
    <strong>{{ $sportFields->count() }}</strong>
    <span>Total lapangan olahraga yang terdaftar di SportField</span>
</div>

<section>
    <div class="section-heading">
        <h2>Daftar Lapangan</h2>
        <p>Informasi lapangan olahraga yang tersedia di SportField.</p>
    </div>

    <div class="field-grid">
        @forelse($sportFields as $field)

            <article class="field-card">

                @if($field->gambar)
                    <img
                        src="{{ route('field.image', ['filename' => basename($field->gambar)]) }}"
                        alt="{{ $field->nama_lapangan }}"
                    >
                @else
                    <div class="no-image">⚽</div>
                @endif

                <div class="field-info">
                    <span class="field-id">
                        LAPANGAN #{{ $field->id }}
                    </span>

                    <h3>{{ $field->nama_lapangan }}</h3>

                    <p>
                        <strong>Jenis:</strong>
                        {{ $field->jenis }}
                    </p>

                    <p>
                        <strong>Lokasi:</strong>
                        {{ $field->lokasi }}
                    </p>

                    <span class="field-status">
                        {{ $field->kondisi }}
                    </span>
                </div>

            </article>

        @empty

            <div class="empty-data">
                <h3>Belum Ada Data Lapangan</h3>
                <p>
                    Informasi lapangan akan ditampilkan di sini
                    setelah admin menambahkan data.
                </p>
            </div>

        @endforelse
    </div>
</section>

@endsection