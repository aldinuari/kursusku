
@extends('layouts.app')

@section('title', 'Daftar Peserta - KursusKu')

@section('content')

<style>
    .participants-page {
        min-height: 100vh;
        padding: 45px 0 70px;
        background:
            radial-gradient(circle at 5% 5%, rgba(128,101,255,.10), transparent 28%),
            #f5f6fc;
    }

    .participants-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 30px;
    }

    .participants-heading .eyebrow {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 30px;
        background: #eeeaff;
        color: #7053e9;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .participants-heading h1 {
        margin: 13px 0 8px;
        color: #10152b;
        font-size: clamp(27px, 4vw, 36px);
        font-weight: 850;
        letter-spacing: -1px;
    }

    .participants-heading p {
        margin: 0;
        color: #7b8296;
        line-height: 1.7;
    }

    .participants-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .participants-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        padding: 12px 19px;
        border-radius: 11px;
        font-size: 14px;
        font-weight: 750;
        text-decoration: none;
        transition: .25s;
    }

    .participants-btn:hover {
        transform: translateY(-2px);
    }

    .participants-btn-add {
        color: white;
        background: linear-gradient(100deg, #8065ff, #4e9dff);
        box-shadow: 0 7px 18px rgba(99,102,241,.22);
    }

    .participants-btn-add:hover {
        color: white;
        box-shadow: 0 11px 23px rgba(99,102,241,.32);
    }

    .participants-alert {
        border: none;
        border-radius: 12px;
        box-shadow: 0 5px 18px rgba(25,35,80,.05);
    }

    .participants-card {
        overflow: hidden;
        border: 1px solid #edf0f8;
        border-radius: 18px;
        background: white;
        box-shadow: 0 15px 45px rgba(25,35,80,.07);
    }

    .participants-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 22px 25px;
        border-bottom: 1px solid #edf0f8;
    }

    .participants-card-header h3 {
        margin: 0;
        color: #10152b;
        font-size: 17px;
        font-weight: 800;
    }

    .participants-card-header span {
        color: #8990a3;
        font-size: 13px;
    }

    .participants-table-wrap {
        overflow-x: auto;
    }

    .participants-table {
        width: 100%;
        min-width: 700px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .participants-table thead th {
        padding: 16px 18px;
        background: #f8f9fd;
        color: #69718a;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        white-space: nowrap;
        border-bottom: 1px solid #edf0f8;
    }

    .participants-table tbody td {
        padding: 17px 18px;
        color: #424a62;
        font-size: 13px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f2f8;
    }

    .participants-table tbody tr:last-child td {
        border-bottom: none;
    }

    .participants-table tbody tr:hover {
        background: #fafaff;
    }

    .participant-number {
        color: #9299aa;
        font-weight: 700;
    }

    .participant-name {
        color: #202741;
        font-weight: 750;
    }

    .participant-email {
        color: #3978d8;
    }

    .participant-phone {
        color: #69718a;
    }

    .participant-action-btn {
        display: inline-block;
        padding: 7px 11px;
        border: 1px solid #ffdcdf;
        border-radius: 8px;
        color: #d34d5c;
        background: #fff0f1;
        font-size: 12px;
        font-weight: 750;
        cursor: pointer;
        transition: .2s;
    }

    .participant-action-btn:hover {
        filter: brightness(.96);
        transform: translateY(-1px);
    }

    .participants-empty {
        padding: 45px 20px !important;
        color: #8990a3 !important;
        text-align: center;
    }

    .participants-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
        padding: 16px 20px;
        border: 1px solid #edf0f8;
        border-radius: 13px;
        background: white;
        color: #69718a;
        font-size: 13px;
    }

    .participants-total strong {
        color: #7053e9;
        font-size: 16px;
    }

    @media (max-width: 576px) {
        .participants-page {
            padding-top: 28px;
        }

        .participants-header {
            align-items: stretch;
        }

        .participants-actions {
            width: 100%;
        }

        .participants-actions a {
            flex: 1;
            text-align: center;
        }

        .participants-card-header {
            padding: 18px;
        }
    }
</style>

<div class="participants-page">
    <div class="container">

        {{-- Header halaman --}}
        <div class="participants-header">
            <div class="participants-heading">
                <span class="eyebrow">✦ KURSUSKU ACADEMY</span>

                <h1>Daftar Peserta</h1>

                <p>
                    Lihat dan kelola informasi peserta yang terdaftar
                    di KursusKu Academy.
                </p>
            </div>

            <div class="participants-actions">
                <a href="{{ route('participants.create') }}"
                   class="participants-btn participants-btn-add">
                    + Tambah Peserta
                </a>
            </div>
        </div>

        {{-- Pesan berhasil --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show participants-alert">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                </button>
            </div>
        @endif

        {{-- Pesan error --}}
        @if ($errors->any())
            <div class="alert alert-danger participants-alert">
                <strong>Terjadi kesalahan:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tabel peserta --}}
        <div class="participants-card">

            <div class="participants-card-header">
                <h3>👥 Data Peserta</h3>
                <span>Informasi peserta KursusKu</span>
            </div>

            <div class="participants-table-wrap">
                <table class="participants-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peserta</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>

                            @if (auth()->user()->role === 'admin')
                                <th class="text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($participants as $participant)
                            <tr>
                                <td>
                                    <span class="participant-number">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>

                                <td>
                                    <span class="participant-name">
                                        {{ $participant->name }}
                                    </span>
                                </td>

                                <td>
                                    <span class="participant-email">
                                        {{ $participant->email }}
                                    </span>
                                </td>

                                <td>
                                    <span class="participant-phone">
                                        {{ $participant->phone ?: '-' }}
                                    </span>
                                </td>

                                @if (auth()->user()->role === 'admin')
                                    <td class="text-center">
                                        <form action="{{ route('participants.destroy', $participant) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="participant-action-btn">
                                                ✕ Hapus
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>

                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}"
                                    class="participants-empty">

                                    <div style="font-size: 35px; margin-bottom: 10px;">
                                        👥
                                    </div>

                                    <strong>Belum ada data peserta</strong>

                                    <p class="mb-0 mt-2">
                                        Silakan tambahkan peserta terlebih dahulu.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

        {{-- Informasi jumlah peserta --}}
        <div class="participants-total">
            <span>Total peserta terdaftar</span>

            <strong>{{ $participants->count() }} Peserta</strong>
        </div>

    </div>
</div>

@endsection
