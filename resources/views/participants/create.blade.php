@extends('layouts.app')

@section('title', 'Form Pendaftaran - KursusKu')

@section('content')
<style>
    :root {
        --kk-dark: #10152b;
        --kk-purple: #7357f6;
        --kk-blue: #38bdf8;
        --kk-light: #f5f6fc;
        --kk-muted: #788097;
    }

    .kk-register-page {
        min-height: 85vh;
        padding: 65px 15px 80px;
        background:
            radial-gradient(circle at 10% 10%, rgba(115,87,246,.10), transparent 28%),
            radial-gradient(circle at 90% 80%, rgba(56,189,248,.12), transparent 28%),
            var(--kk-light);
        color: var(--kk-dark);
    }

    .kk-register-heading {
        margin-bottom: 32px;
        text-align: center;
    }

    .kk-register-label {
        display: inline-block;
        padding: 8px 16px;
        border: 1px solid #ded8ff;
        border-radius: 30px;
        background: #eeeaff;
        color: #6247df;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .kk-register-heading h1 {
        margin: 17px 0 10px;
        color: var(--kk-dark);
        font-size: clamp(28px, 4vw, 39px);
        font-weight: 850;
        letter-spacing: -1px;
    }

    .kk-register-heading p {
        max-width: 550px;
        margin: 0 auto;
        color: var(--kk-muted);
        font-size: 15px;
        line-height: 1.8;
    }

    .kk-register-card {
        max-width: 700px;
        margin: 0 auto;
        padding: 35px;
        border: 1px solid #e9eaf4;
        border-radius: 22px;
        background: white;
        box-shadow: 0 18px 50px rgba(30,35,80,.08);
    }

    .kk-form-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 27px;
        padding-bottom: 22px;
        border-bottom: 1px solid #edf0f6;
    }

    .kk-form-icon {
        display: flex;
        width: 49px;
        height: 49px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #eeeaff;
        font-size: 23px;
    }

    .kk-form-heading h2 {
        margin: 0 0 4px;
        font-size: 19px;
        font-weight: 800;
    }

    .kk-form-heading p {
        margin: 0;
        color: var(--kk-muted);
        font-size: 13px;
    }

    .kk-form-group {
        margin-bottom: 21px;
    }

    .kk-form-group label {
        display: block;
        margin-bottom: 9px;
        color: #292e45;
        font-size: 14px;
        font-weight: 700;
    }

    .kk-required {
        color: #e05275;
    }

    .kk-form-control {
        display: block;
        width: 100%;
        min-height: 48px;
        padding: 12px 15px;
        border: 1px solid #dfe2ee;
        border-radius: 11px;
        background: #fcfcff;
        color: var(--kk-dark);
        font-size: 14px;
        outline: none;
        transition: .2s ease;
    }

    .kk-form-control:focus {
        border-color: var(--kk-purple);
        background: white;
        box-shadow: 0 0 0 3px rgba(115,87,246,.12);
    }

    .kk-form-control::placeholder {
        color: #a3a8b8;
    }

    .kk-form-help {
        display: block;
        margin-top: 8px;
        color: #858ca0;
        font-size: 12px;
        line-height: 1.6;
    }

    .kk-upload-box {
        padding: 20px;
        border: 1px dashed #bcb2f7;
        border-radius: 13px;
        background: #faf9ff;
    }

    .kk-upload-box input[type="file"] {
        width: 100%;
        color: #697087;
        font-size: 13px;
    }

    .kk-upload-box input[type="file"]::file-selector-button {
        margin-right: 12px;
        padding: 9px 14px;
        border: 0;
        border-radius: 8px;
        background: #eeeaff;
        color: #6247df;
        font-weight: 700;
        cursor: pointer;
    }

    .kk-error {
        margin-top: 7px;
        color: #dc3545;
        font-size: 12px;
    }

    .kk-form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 30px;
        padding-top: 23px;
        border-top: 1px solid #edf0f6;
    }

    .kk-back-btn,
    .kk-submit-btn {
        display: inline-flex;
        min-height: 47px;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        border-radius: 11px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: .25s ease;
        cursor: pointer;
    }

    .kk-back-btn {
        border: 1px solid #e0e2ed;
        background: white;
        color: #626b82;
    }

    .kk-back-btn:hover {
        border-color: #c9c0ff;
        background: #f7f5ff;
        color: #6247df;
    }

    .kk-submit-btn {
        border: 0;
        background: linear-gradient(100deg, #8065ff, #4e9dff);
        color: white;
        box-shadow: 0 8px 22px rgba(99,102,241,.23);
    }

    .kk-submit-btn:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 12px 27px rgba(99,102,241,.35);
    }

    @media (max-width: 576px) {
        .kk-register-page {
            padding: 42px 12px 55px;
        }

        .kk-register-card {
            padding: 23px 18px;
            border-radius: 17px;
        }

        .kk-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .kk-back-btn,
        .kk-submit-btn {
            width: 100%;
        }
    }
</style>

<div class="kk-register-page">

    <div class="container">

        {{-- JUDUL HALAMAN --}}
        <div class="kk-register-heading">
            <span class="kk-register-label">✦ JOIN KURSUSKU</span>

            <h1>Form Pendaftaran</h1>

            <p>
                Lengkapi data dirimu dengan benar untuk memulai
                perjalanan belajar bersama KursusKu.
            </p>
        </div>

        {{-- FORM PENDAFTARAN --}}
        <div class="kk-register-card">

            <div class="kk-form-heading">
                <div class="kk-form-icon">📝</div>
                <div>
                    <h2>Data Diri Peserta</h2>
                    <p>Silakan isi informasi diri di bawah ini.</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Pendaftaran belum berhasil.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('participants.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                {{-- NAMA --}}
                <div class="kk-form-group">
                    <label for="name">
                        Nama Lengkap <span class="kk-required">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="kk-form-control"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('name') }}"
                        maxlength="100"
                        required
                    >

                    @error('name')
                        <div class="kk-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div class="kk-form-group">
                    <label for="email">
                        Email <span class="kk-required">*</span>
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="kk-form-control"
                        placeholder="contoh@email.com"
                        value="{{ old('email') }}"
                        maxlength="120"
                        required
                    >

                    @error('email')
                        <div class="kk-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- TELEPON --}}
                <div class="kk-form-group">
                    <label for="phone">Nomor Telepon</label>

                    <input
                        type="tel"
                        name="phone"
                        id="phone"
                        class="kk-form-control"
                        placeholder="Contoh: 081234567890"
                        value="{{ old('phone') }}"
                        maxlength="20"
                    >

                    <small class="kk-form-help">
                        Masukkan nomor telepon yang masih aktif.
                    </small>

                    @error('phone')
                        <div class="kk-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- FOTO --}}
                <div class="kk-form-group">
                    <label for="photo">
                        Foto Peserta <span class="kk-required">*</span>
                    </label>

                    <div class="kk-upload-box">
                        <input
                            type="file"
                            name="photo"
                            id="photo"
                            class="kk-form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                        >

                        <small class="kk-form-help">
                            Format JPG, JPEG, PNG, atau WEBP.
                            Ukuran maksimal 2 MB.
                        </small>
                    </div>

                    @error('photo')
                        <div class="kk-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- TOMBOL --}}
                <div class="kk-form-actions">
                    <a href="{{ url('/') }}" class="kk-back-btn">
                        ← Kembali
                    </a>

                    <button type="submit" class="kk-submit-btn">
                        ✓ Daftar Sekarang
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
