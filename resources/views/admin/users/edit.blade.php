@extends('layouts.admin')

@section('title', 'Edit User')
@section('heading', 'Edit User')

@section('content')
<div class="content-card">
    <h3>Form Edit User</h3>

    @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="name"
                   value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username"
                   value="{{ old('username', $user->username) }}" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone"
                   value="{{ old('phone', $user->phone) }}">
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address" rows="3">{{ old('address', $user->address) }}</textarea>
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role" required>
                <option value="user" @selected(old('role', $user->role) == 'user')>User</option>
                <option value="admin" @selected(old('role', $user->role) == 'admin')>Admin</option>
            </select>
        </div>

        <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="password"
                   placeholder="Kosongkan jika tidak ingin mengganti password">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection