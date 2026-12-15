@extends('layouts.admin')

@section('title', 'Data Lapangan')
@section('heading', 'Manajemen Data Lapangan')

@section('content')

<style>
    .page-info {
        margin-bottom: 20px;
    }

    .page-info p {
        color: #777;
        margin-top: 5px;
    }

    .summary-box {
        background: white;
        padding: 20px;
        border-radius: 7px;
        border-left: 5px solid #198754;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px #0000000d;
    }

    .summary-box h3 {
        margin: 0 0 8px;
        font-size: 15px;
        color: #777;
    }

    .summary-box strong {
        font-size: 28px;
        color: #198754;
    }

    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .action-bar h3 {
        margin: 0;
    }

    .table-wrap img {
        width: 85px;
        height: 60px;
        object-fit: cover;
        border-radius: 5px;
    }

    .aksi {
        display: flex;
        gap: 6px;
        align-items: center;
        flex-wrap: wrap;
    }

    .aksi form {
        margin: 0;
    }

    .btn-pdf {
        display: inline-block;
        background: #dc3545;
        color: white;
        padding: 7px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
    }

    .btn-pdf:hover {
        background: #bb2d3b;
        color: white;
    }

    .badge-kondisi {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        background: #d1e7dd;
        color: #0f5132;
        font-size: 12px;
    }

    .empty-data {
        text-align: center;
        padding: 25px;
        color: #777;
    }
</style>

<div class="page-info">
    <h3>Data Lapangan Olahraga</h3>
    <p>Kelola informasi seluruh lapangan olahraga yang terdaftar di SportField.</p>
</div>

<div class="summary-box">
    <h3>Total Lapangan Terdaftar</h3>
    <strong>{{ $sportFields->count() }}</strong>
    <span>Lapangan</span>
</div>

<div class="content-card">

    <div class="action-bar">
        <h3>Daftar Lapangan</h3>

        <div>
            <a href="{{ route('admin.sport-fields.create') }}"
               class="btn btn-success">
                + Tambah Lapangan
            </a>

            <a href="{{ route('admin.sport-fields.export-pdf') }}"
               class="btn btn-danger"
               target="_blank">
                Export Semua PDF
            </a>
        </div>
    </div>

    <div class="table-wrap">
        <table id="tb_lapangan">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Lapangan</th>
                    <th>Gambar</th>
                    <th>Nama Lapangan</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($sportFields as $field)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $field->id }}</td>

                        <td>
                            @if($field->gambar)
                                <img
                                    src="{{ route('field.image', ['filename' => basename($field->gambar)]) }}"
                                    alt="Gambar {{ $field->nama_lapangan }}"
                                >
                            @else
                                Tidak ada gambar
                            @endif
                        </td>

                        <td>{{ $field->nama_lapangan }}</td>

                        <td>{{ $field->jenis }}</td>

                        <td>{{ $field->lokasi }}</td>

                        <td>
                            <span class="badge-kondisi">
                                {{ $field->kondisi }}
                            </span>
                        </td>

                        <td>
                            <div class="aksi">

                                <a href="{{ route('admin.sport-fields.export-pdf.single', $field->id) }}"
                                   class="btn-pdf"
                                   target="_blank">
                                    PDF
                                </a>

                                <a href="{{ route('admin.sport-fields.edit', $field->id) }}"
                                   class="btn btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.sport-fields.destroy', $field->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus lapangan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="empty-data">
                            Belum ada data lapangan. Silakan tambahkan data terlebih dahulu.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection