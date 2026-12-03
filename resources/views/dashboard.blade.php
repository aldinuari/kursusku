
@extends('layouts.app')

@section('title', 'Dashboard KursusKu')

@section('content')
<style>
    .dashboard {
        max-width: 1100px;
        margin: 25px auto;
        padding: 0 18px;
        color: #202744;
    }

    .welcome-box {
        background: linear-gradient(120deg, #171d3b, #5546a8);
        color: white;
        padding: 25px 28px;
        border-radius: 18px;
        margin-bottom: 20px;
    }

    .welcome-box h1 {
        font-size: 25px;
        margin: 8px 0;
        font-weight: 700;
    }

    .welcome-box p {
        margin: 0;
        color: #e5e7ff;
        line-height: 1.5;
    }

    .eyebrow {
        font-size: 12px;
        letter-spacing: 1.5px;
        font-weight: 700;
        color: #c4b5fd;
    }

    .account-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }

    .info-card {
        background: white;
        border: 1px solid #e8e8f5;
        border-radius: 13px;
        padding: 14px 17px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .info-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #eeeaff;
        display: grid;
        place-items: center;
        font-size: 19px;
    }

    .info-card small {
        display: block;
        color: #777d96;
        margin-bottom: 3px;
    }

    .info-card strong {
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .section-heading {
        margin-bottom: 13px;
    }

    .section-heading h2 {
        font-size: 20px;
        margin: 0 0 4px;
        font-weight: 700;
    }

    .section-heading p {
        color: #777d96;
        margin: 0;
        font-size: 14px;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .menu-card {
        background: white;
        border: 1px solid #e8e8f5;
        border-radius: 15px;
        padding: 19px;
        transition: .2s;
    }

    .menu-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(40, 35, 100, .09);
    }

    .menu-icon {
        width: 43px;
        height: 43px;
        background: #eeeaff;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 21px;
        margin-bottom: 12px;
    }

    .menu-card h3 {
        font-size: 16px;
        margin: 0 0 7px;
        font-weight: 700;
    }

    .menu-card p {
        font-size: 13px;
        line-height: 1.5;
        color: #777d96;
        min-height: 40px;
        margin: 0 0 13px;
    }

    .menu-link {
        display: inline-block;
        background: #eeeaff;
        color: #5947b5;
        text-decoration: none;
        padding: 8px 13px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .menu-link:hover {
        background: #5947b5;
        color: white;
    }

    .bottom-links {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid #e8e8f5;
    }

    .bottom-links a {
        color: #5947b5;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    @media (max-width: 700px) {
        .menu-grid {
            grid-template-columns: 1fr;
        }

        .account-info {
            grid-template-columns: 1fr;
        }

        .welcome-box {
            padding: 21px;
        }

        .welcome-box h1 {
            font-size: 21px;
        }
    }
</style>

<div class="dashboard">

    <div class="welcome-box">
        <span class="eyebrow">✦ DASHBOARD KURSUSKU</span>
        <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p>Kelola kursus, peserta, dan pendaftaran dengan mudah melalui dashboard ini.</p>
    </div>

    <div class="account-info">
        <div class="info-card">
            <div class="info-icon">✉️</div>
            <div>
                <small>Email Akun</small>
                <strong>{{ auth()->user()->email }}</strong>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon">👤</div>
            <div>
                <small>Role Pengguna</small>
                <strong>{{ ucfirst(auth()->user()->role) }}</strong>
            </div>
        </div>
    </div>

    <div class="section-heading">
        <h2>Menu Pengelolaan</h2>
        <p>Pilih menu yang ingin Anda buka.</p>
    </div>

    <div class="menu-grid">

        <div class="menu-card">
            <div class="menu-icon">📚</div>
            <h3>Kelola Kursus</h3>
            <p>Lihat daftar kursus dan kelola informasi kursus yang tersedia.</p>
            <a href="{{ route('courses.index') }}" class="menu-link">Buka Menu →</a>
        </div>

        <div class="menu-card">
            <div class="menu-icon">📋</div>
            <h3>Data Enrollment</h3>
            <p>Lihat peserta, kursus yang dipilih, dan status pendaftaran.</p>
            <a href="{{ route('enrollments.index') }}" class="menu-link">Buka Menu →</a>
        </div>

        <div class="menu-card">
            <div class="menu-icon">📝</div>
            <h3>Pendaftaran Peserta</h3>
            <p>Buka formulir untuk memasukkan data peserta baru.</p>
            <a href="{{ route('participants.create') }}" class="menu-link">Buka Menu →</a>
        </div>

        @if(auth()->user()->role === 'admin')
            <div class="menu-card">
                <div class="menu-icon">👥</div>
                <h3>Kelola Akun Staf</h3>
                <p>Lihat dan kelola akun Admin serta Operator KursusKu.</p>
                <a href="{{ route('users.index') }}" class="menu-link">
                    Lihat Akun Staf →
                </a>
            </div>
        @endif

    </div>

    <div class="bottom-links">
        <a href="{{ url('/') }}">← Halaman Beranda</a>
        <a href="{{ route('courses.index') }}">Jelajahi Kursus →</a>
    </div>

</div>
@endsection
