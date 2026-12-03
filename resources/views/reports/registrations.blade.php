
@extends('layouts.app')

@section('content')
<style>
    .registration-report {
        max-width: 1250px;
        margin: 0 auto;
        padding: 38px 20px 55px;
        color: #26324b;
    }

    .report-header {
        padding: 28px 30px;
        border-radius: 20px;
        color: white;
        background: linear-gradient(120deg, #252b62, #6652b8);
        box-shadow: 0 10px 25px rgba(45, 43, 105, .15);
        margin-bottom: 25px;
    }

    .report-header h2 {
        font-size: 26px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .report-header p {
        margin: 0;
        color: #e4e2ff;
        font-size: 14px;
    }

    .report-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border: 1px solid #ecebfa;
        border-radius: 17px;
        padding: 21px;
        box-shadow: 0 5px 18px rgba(35, 42, 90, .05);
    }

    .stat-label {
        color: #788099;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .stat-value {
        font-size: 29px;
        font-weight: 800;
        color: #292d68;
    }

    .report-panel {
        background: white;
        border: 1px solid #ecebfa;
        border-radius: 18px;
        padding: 23px;
        box-shadow: 0 5px 20px rgba(35, 42, 90, .05);
    }

    .report-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .report-toolbar h5 {
        font-size: 18px;
        font-weight: 800;
        color: #292d68;
        margin: 0;
    }

    .filter-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .filter-form .form-control,
    .filter-form .form-select {
        min-height: 42px;
        border-radius: 10px;
        border-color: #e2e3f0;
        font-size: 13px;
    }

    .btn-report {
        border: 0;
        border-radius: 10px;
        padding: 10px 17px;
        color: white;
        font-size: 13px;
        font-weight: 700;
        background: linear-gradient(120deg, #5146a5, #7965ce);
        text-decoration: none;
    }

    .btn-report:hover {
        color: white;
        opacity: .9;
    }

    .table-responsive {
        border: 1px solid #ececf5;
        border-radius: 13px;
    }

    .report-table {
        min-width: 1000px;
        margin: 0;
        vertical-align: middle;
    }

    .report-table thead th {
        background: #f4f3fc;
        color: #454477;
        font-size: 12px;
        font-weight: 800;
        padding: 15px 12px;
        border-bottom: 1px solid #e8e7f4;
        white-space: nowrap;
    }

    .report-table tbody td {
        padding: 13px 12px;
        font-size: 13px;
        color: #505970;
        border-color: #f0f0f6;
    }

    .report-table tbody tr:hover {
        background: #faf9ff;
    }

    .participant-photo {
        width: 43px;
        height: 43px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e8e4ff;
    }

    .photo-placeholder {
        width: 43px;
        height: 43px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eeecff;
        color: #6556b5;
        font-size: 18px;
    }

    .participant-name {
        color: #292d68;
        font-weight: 700;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        background: #e7f8ef;
        color: #18834d;
    }

    .status-cancelled {
        background: #fff0f0;
        color: #c34444;
    }

    .report-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 20px;
        color: #7a8195;
        font-size: 12px;
    }

    .report-footer nav {
        margin-left: auto;
    }

    .report-footer .pagination {
        margin-bottom: 0;
    }

    .report-footer .page-link {
        color: #5146a5;
        border-radius: 8px;
        margin: 0 2px;
        font-size: 12px;
    }

    .report-footer .active .page-link {
        background: #5146a5;
        border-color: #5146a5;
        color: white;
    }

    @media (max-width: 700px) {
        .registration-report {
            padding: 25px 12px 40px;
        }

        .report-stats {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .report-header {
            padding: 23px 20px;
        }

        .report-header h2 {
            font-size: 22px;
        }

        .report-panel {
            padding: 15px;
        }

        .report-toolbar {
            align-items: flex-start;
        }
    }

    @media print {
        .kk-navbar,
        .filter-form,
        .btn-report,
        .report-footer nav,
        footer,
        .report-toolbar .btn-report {
            display: none !important;
        }

        .registration-report {
            max-width: 100%;
            padding: 0;
        }

        .report-header {
            background: white !important;
            color: #222 !important;
            box-shadow: none;
            border: 1px solid #ddd;
        }

        .report-header p {
            color: #555 !important;
        }

        .report-panel,
        .stat-card {
            box-shadow: none;
        }
    }
</style>

<div class="registration-report">

    <div class="report-header">
        <h2>📋 Laporan Pendaftaran</h2>
        <p>Rekap data peserta dan kursus yang telah didaftarkan.</p>
    </div>

    <div class="report-stats">
        <div class="stat-card">
            <div class="stat-label">Total Pendaftaran</div>
            <div class="stat-value">{{ $totalRegistrations }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Peserta Terdaftar</div>
            <div class="stat-value">{{ $totalParticipants }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Kursus</div>
            <div class="stat-value">{{ $totalCourses }}</div>
        </div>
    </div>

    <div class="report-panel">

        <div class="report-toolbar">
            <h5>Data Pendaftaran Peserta</h5>

            <button type="button" class="btn-report" onclick="window.print()">
                🖨 Cetak Laporan
            </button>
        </div>

        <form method="GET"
              action="{{ route('reports.registrations') }}"
              class="filter-form">

            <select name="status" class="form-select" style="max-width: 190px;">
                <option value="">Semua Status</option>
                <option value="registered" {{ request('status') === 'registered' ? 'selected' : '' }}>
                    Registered
                </option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                    Cancelled
                </option>
            </select>

            <input
                type="text"
                name="search"
                class="form-control"
                style="max-width: 300px;"
                placeholder="Cari nama, email, atau kursus..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="btn-report">
                🔍 Cari
            </button>

            <a href="{{ route('reports.registrations') }}"
               class="btn btn-light border"
               style="border-radius: 10px; font-size: 13px;">
                Reset
            </a>
        </form>

        <div class="table-responsive">
            <table class="table report-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Foto</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Kursus</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($registrations as $registration)
                        <tr>
                            <td>{{ $registrations->firstItem() + $loop->index }}</td>

                            <td>
                                @if ($registration->participant?->photo)
                                    <img
                                        src="{{ asset('storage/' . $registration->participant->photo) }}"
                                        alt="Foto peserta"
                                        class="participant-photo"
                                    >
                                @else
                                    <span class="photo-placeholder">👤</span>
                                @endif
                            </td>

                            <td>
                                <span class="participant-name">
                                    {{ $registration->participant?->name ?? '-' }}
                                </span>
                            </td>

                            <td>{{ $registration->participant?->email ?? '-' }}</td>
                            <td>{{ $registration->participant?->phone ?? '-' }}</td>
                            <td>{{ $registration->course?->name ?? '-' }}</td>

                            <td>
                                {{ $registration->created_at?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td>
                                @if ($registration->status === 'cancelled')
                                    <span class="status-badge status-cancelled">
                                        Cancelled
                                    </span>
                                @else
                                    <span class="status-badge">
                                        {{ ucfirst($registration->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div style="font-size: 28px;">📭</div>
                                <strong>Belum ada data pendaftaran</strong>
                                <div class="text-muted small mt-1">
                                    Data pendaftaran akan muncul di sini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="report-footer">
            <span>
                Menampilkan {{ $registrations->firstItem() ?? 0 }}
                sampai {{ $registrations->lastItem() ?? 0 }}
                dari {{ $registrations->total() }} data
            </span>

            {{ $registrations->links() }}
        </div>

    </div>
</div>
@endsection
