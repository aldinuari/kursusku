
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Akun</h2>
    <p>Tambahkan akun Admin atau Operator KursusKu.</p>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 15px;">
            <label>Nama Lengkap</label><br>
            <input type="text" name="name"
                value="{{ old('name') }}" required
                style="width: 100%; padding: 10px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Email</label><br>
            <input type="email" name="email"
                value="{{ old('email') }}" required
                style="width: 100%; padding: 10px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Password</label><br>
            <input type="password" name="password"
                required minlength="8"
                style="width: 100%; padding: 10px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Konfirmasi Password</label><br>
            <input type="password" name="password_confirmation"
                required minlength="8"
                style="width: 100%; padding: 10px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label>Role Akun</label><br>
            <select name="role" required
                style="width: 100%; padding: 10px;">
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="operator">Operator</option>
            </select>
        </div>

        <button type="submit">Simpan Akun</button>

        <a href="{{ route('users.index') }}"
            style="margin-left: 10px;">
            Kembali
        </a>
    </form>
</div>
@endsection
