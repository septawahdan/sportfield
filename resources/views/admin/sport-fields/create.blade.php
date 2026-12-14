@extends('layouts.admin')

@section('title', 'Tambah Data Lapangan')
@section('heading', 'Tambah Data Lapangan')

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
        background: #fff;
    }

    .form-control:focus {
        border-color: #25834c;
        box-shadow: 0 0 0 3px rgba(37,131,76,0.10);
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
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
        <h3>Tambah Lapangan Baru</h3>
        <p>Lengkapi informasi lapangan olahraga di bawah ini.</p>
    </div>

    <div class="form-card">

        @if ($errors->any())
            <div style="background:#ffe5e5;color:#b42318;padding:14px;border-radius:8px;margin-bottom:20px;">
                Mohon periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <form action="{{ route('admin.sport-fields.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Nama Lapangan</label>
                <input type="text"
                       name="nama_lapangan"
                       class="form-control"
                       value="{{ old('nama_lapangan') }}"
                       placeholder="Contoh: Lapangan Futsal Sport Center"
                       required>
                @error('nama_lapangan')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Jenis Olahraga</label>
                <select name="jenis" class="form-control" required>
                    <option value="">-- Pilih Jenis Olahraga --</option>
                    <option value="Futsal" {{ old('jenis') == 'Futsal' ? 'selected' : '' }}>Futsal</option>
                    <option value="Sepak Bola" {{ old('jenis') == 'Sepak Bola' ? 'selected' : '' }}>Sepak Bola</option>
                    <option value="Badminton" {{ old('jenis') == 'Badminton' ? 'selected' : '' }}>Badminton</option>
                    <option value="Basket" {{ old('jenis') == 'Basket' ? 'selected' : '' }}>Basket</option>
                    <option value="Voli" {{ old('jenis') == 'Voli' ? 'selected' : '' }}>Voli</option>
                </select>
                @error('jenis')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Lokasi Lapangan</label>
                <textarea name="lokasi"
                          class="form-control"
                          placeholder="Masukkan alamat atau lokasi lapangan"
                          required>{{ old('lokasi') }}</textarea>
                @error('lokasi')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Kondisi Lapangan</label>
                <select name="kondisi" class="form-control" required>
                    <option value="">-- Pilih Kondisi --</option>
                    <option value="Baik" {{ old('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Perawatan" {{ old('kondisi') == 'Perawatan' ? 'selected' : '' }}>Perawatan</option>
                    <option value="Rusak" {{ old('kondisi') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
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
                <div class="form-hint">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                @error('gambar')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <hr style="border:0;border-top:1px solid #eee;margin:25px 0;">

            <div style="text-align:right;">
                <a href="{{ route('admin.sport-fields.index') }}"
                   class="btn-cancel">Batal</a>

                <button type="submit" class="btn-submit">
                    + Simpan Data
                </button>
            </div>

        </form>
    </div>
</div>

@endsection