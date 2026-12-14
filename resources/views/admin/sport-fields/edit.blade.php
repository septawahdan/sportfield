@extends('layouts.admin')

@section('title', 'Edit Data Lapangan')
@section('heading', 'Edit Data Lapangan')

@section('content')

<style>
    .form-container {
        max-width: 850px;
        margin: 0 auto;
    }

    .form-header {
        background: linear-gradient(135deg, #173b2b, #286b45);
        color: white;
        padding: 25px 30px;
        border-radius: 12px 12px 0 0;
    }

    .form-header h3 {
        margin: 0 0 8px;
        font-size: 22px;
    }

    .form-header p {
        margin: 0;
        color: #d5e9dc;
        font-size: 14px;
    }

    .form-card {
        background: white;
        padding: 30px;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 9px;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        background: white;
    }

    .form-control:focus {
        border-color: #25834c;
        box-shadow: 0 0 0 3px rgba(37,131,76,0.10);
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .current-image {
        margin-top: 12px;
    }

    .current-image img {
        width: 180px;
        height: 120px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid #ddd;
        display: block;
        margin-top: 8px;
    }

    .form-hint {
        color: #888;
        font-size: 12px;
        margin-top: 7px;
    }

    .btn-submit {
        background: #218348;
        color: white;
        border: none;
        padding: 12px 22px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-submit:hover {
        background: #176638;
    }

    .btn-cancel {
        display: inline-block;
        background: #eee;
        color: #333;
        text-decoration: none;
        padding: 12px 22px;
        border-radius: 8px;
        margin-right: 8px;
        font-weight: 600;
    }

    .btn-cancel:hover {
        background: #ddd;
    }

    .error-message {
        color: #dc3545;
        font-size: 12px;
        margin-top: 6px;
    }

    @media(max-width: 600px) {
        .form-card {
            padding: 20px;
        }

        .form-header {
            padding: 22px;
        }
    }
</style>

<div class="form-container">

    <div class="form-header">
        <h3>Edit Informasi Lapangan</h3>
        <p>Perbarui informasi lapangan olahraga yang sudah terdaftar.</p>
    </div>

    <div class="form-card">

        @if ($errors->any())
            <div style="background:#ffe5e5;color:#b42318;padding:14px;border-radius:8px;margin-bottom:20px;">
                Mohon periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <form action="{{ route('admin.sport-fields.update', $sportField->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lapangan</label>
                <input type="text"
                       name="nama_lapangan"
                       class="form-control"
                       value="{{ old('nama_lapangan', $sportField->nama_lapangan) }}"
                       required>
                @error('nama_lapangan')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Jenis Olahraga</label>
                <select name="jenis" class="form-control" required>
                    <option value="">-- Pilih Jenis Olahraga --</option>
                    @foreach (['Futsal', 'Sepak Bola', 'Badminton', 'Basket', 'Voli'] as $jenis)
                        <option value="{{ $jenis }}"
                            {{ old('jenis', $sportField->jenis) == $jenis ? 'selected' : '' }}>
                            {{ $jenis }}
                        </option>
                    @endforeach
                </select>
                @error('jenis')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Lokasi Lapangan</label>
                <textarea name="lokasi"
                          class="form-control"
                          required>{{ old('lokasi', $sportField->lokasi) }}</textarea>
                @error('lokasi')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Kondisi Lapangan</label>
                <select name="kondisi" class="form-control" required>
                    <option value="">-- Pilih Kondisi --</option>
                    @foreach (['Baik', 'Perawatan', 'Rusak'] as $kondisi)
                        <option value="{{ $kondisi }}"
                            {{ old('kondisi', $sportField->kondisi) == $kondisi ? 'selected' : '' }}>
                            {{ $kondisi }}
                        </option>
                    @endforeach
                </select>
                @error('kondisi')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Gambar Lapangan</label>

                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept="image/jpeg,image/png,image/jpg,image/webp">

                <div class="form-hint">
                    Kosongkan jika tidak ingin mengganti gambar.
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </div>

                @if ($sportField->gambar)
                    <div class="current-image">
                        <strong>Gambar Saat Ini:</strong>
                        <img src="{{ asset('storage/' . $sportField->gambar) }}"
                             alt="Gambar {{ $sportField->nama_lapangan }}">
                    </div>
                @endif

                @error('gambar')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <hr style="border:0;border-top:1px solid #eee;margin:25px 0;">

            <div style="text-align:right;">
                <a href="{{ route('admin.sport-fields.index') }}"
                   class="btn-cancel">Batal</a>

                <button type="submit" class="btn-submit">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection