@extends('layouts.admin')

@section('title', 'Data User')
@section('heading', 'Dashboard')

@section('content')
<div class="content-card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap;">
        <h3>Data User</h3>
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">
            + Tambah Data
        </a>
    </div>

    <div class="table-wrap">
        <table id="tb_users">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>{{ $user->address ?? '-' }}</td>
                    <td>{{ ucfirst($user->role ?? 'user') }}</td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user->id) }}"
                           class="btn btn-warning">Edit</a>

                        @if($user->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $user->id) }}"
                              method="POST" style="display:inline;"
                              onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                Delete
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection