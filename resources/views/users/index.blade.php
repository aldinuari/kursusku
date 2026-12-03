
@extends('layouts.app')

@section('title', 'Kelola Akun')

@section('content')
<style>
    .users-page {
        max-width: 1100px;
        margin: 28px auto;
        padding: 0 18px;
        color: #202744;
    }

    .users-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        padding: 23px 26px;
        border-radius: 17px;
        background: linear-gradient(120deg, #171d3b, #5546a8);
        color: white;
    }

    .users-header h1 {
        margin: 0 0 6px;
        font-size: 25px;
        font-weight: 700;
    }

    .users-header p {
        margin: 0;
        color: #e5e7ff;
        font-size: 14px;
    }

    .add-button {
        display: inline-block;
        padding: 11px 16px;
        border-radius: 9px;
        background: white;
        color: #5947b5;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
    }

    .add-button:hover {
        background: #eeeaff;
    }

    .users-card {
        background: white;
        border: 1px solid #e8e8f5;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 18px rgba(40, 35, 100, .04);
    }

    .table-heading {
        margin-bottom: 15px;
    }

    .table-heading h2 {
        margin: 0 0 4px;
        font-size: 18px;
        font-weight: 700;
    }

    .table-heading p {
        margin: 0;
        color: #777d96;
        font-size: 13px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .users-table th {
        padding: 13px 14px;
        background: #f2efff;
        color: #5947b5;
        text-align: left;
        font-size: 13px;
        font-weight: 700;
    }

    .users-table th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .users-table th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .users-table td {
        padding: 14px;
        border-bottom: 1px solid #eeeef5;
        font-size: 13px;
        vertical-align: middle;
    }

    .users-table tbody tr:last-child td {
        border-bottom: none;
    }

    .users-table tbody tr:hover {
        background: #faf9ff;
    }

    .user-name {
        font-weight: 700;
        color: #202744;
    }

    .user-email {
        color: #777d96;
    }

    .role-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #eeeaff;
        color: #5947b5;
        font-size: 12px;
        font-weight: 700;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .edit-button,
    .delete-button {
        border: none;
        border-radius: 7px;
        padding: 7px 11px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .edit-button {
        background: #eeeaff;
        color: #5947b5;
    }

    .edit-button:hover {
        background: #5947b5;
        color: white;
    }

    .delete-button {
        background: #fff0f0;
        color: #c24141;
    }

    .delete-button:hover {
        background: #c24141;
        color: white;
    }

    .delete-form {
        display: inline;
        margin: 0;
    }

    .empty-message {
        padding: 25px;
        text-align: center;
        color: #777d96;
    }

    @media (max-width: 650px) {
        .users-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .users-header h1 {
            font-size: 22px;
        }

        .users-card {
            padding: 13px;
        }
    }
</style>

<div class="users-page">

    <div class="users-header">
        <div>
            <h1>Kelola Akun</h1>
            <p>Daftar akun Admin dan Operator KursusKu.</p>
        </div>

        <a href="{{ route('users.create') }}" class="add-button">
            + Tambah Akun
        </a>
    </div>

    <div class="users-card">

        <div class="table-heading">
            <h2>Daftar Pengguna</h2>
            <p>Informasi akun yang terdaftar dalam sistem.</p>
        </div>

        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th style="width: 55px;">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th style="width: 160px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="user-name">
                                    {{ $user->name }}
                                </span>
                            </td>

                            <td>
                                <span class="user-email">
                                    {{ $user->email }}
                                </span>
                            </td>

                            <td>
                                <span class="role-badge">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="edit-button">
                                        Edit
                                    </a>

                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user->id) }}"
                                              method="POST"
                                              class="delete-form"
                                              onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete-button">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-message">
                                Belum ada akun yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
