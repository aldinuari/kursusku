```blade
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Akun</h2>
    <p>Perbarui informasi akun Admin atau Operator.</p>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label>Nama</label><br>
            <input type="text" name="name"
                value="{{ old('name', $user->name) }}"
                required style="width: 100%; padding: 10px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Email</label><br>
            <input type="email" name="email"
                value="{{ old('email', $user->email) }}"
                required style="width: 100%; padding: 10px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Password Baru (kosongkan jika tidak diganti)</label><br>
            <input type="password" name="password"
                style="width: 100%; padding: 10px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Konfirmasi Password Baru</label><br>
            <input type="password" name="password_confirmation"
                style="width: 100%; padding: 10px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Role</label><br>
            <select name="role" required style="width: 100%; padding: 10px;">
                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>
                <option value="operator" {{ old('role', $user->role) == 'operator' ? 'selected' : '' }}>
                    Operator
                </option>
            </select>
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('users.index') }}">Kembali</a>
    </form>
</div>
@endsection
```