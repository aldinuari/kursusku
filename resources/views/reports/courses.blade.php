
@extends('layouts.app')

@section('content')
<style>
    .course-report {
        max-width: 1200px;
        margin: 24px auto;
        padding: 0 16px;
        color: #26324b;
    }

    .report-header {
        background: linear-gradient(120deg, #202b55, #5945a5);
        color: white;
        padding: 20px 24px;
        border-radius: 14px;
        margin-bottom: 16px;
    }

    .report-header h2 {
        font-size: 23px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .report-header p {
        font-size: 13px;
        margin: 0;
        opacity: .9;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 18px;
    }

    .summary-card {
        background: white;
        border: 1px solid #e8eaf2;
        border-radius: 12px;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 3px 12px rgba(30, 40, 80, .04);
    }

    .summary-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .purple { background: #eee9ff; }
    .blue { background: #e6f1ff; }
    .orange { background: #fff1df; }
    .green { background: #e4f8ee; }

    .summary-label {
        color: #788197;
        font-size: 12px;
        margin-bottom: 3px;
    }

    .summary-number {
        font-size: 23px;
        line-height: 1.1;
        font-weight: 750;
        color: #283454;
    }

    .report-panel {
        background: white;
        border: 1px solid #e8eaf2;
        border-radius: 13px;
        padding: 18px;
        box-shadow: 0 3px 12px rgba(30, 40, 80, .04);
    }

    .panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }

    .panel-heading h4 {
        font-size: 17px;
        font-weight: 750;
        margin: 0 0 3px;
    }

    .panel-heading p {
        font-size: 12px;
        color: #7b8498;
        margin: 0;
    }

    .filter-form {
        display: flex;
        align-items: end;
        gap: 9px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .filter-form .form-control,
    .filter-form .form-select {
        min-height: 36px;
        font-size: 13px;
        border-radius: 8px;
        border-color: #dfe3ed;
    }

    .filter-form label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .filter-field {
        min-width: 180px;
    }

    .filter-actions {
        display: flex;
        gap: 7px;
    }

    .filter-form .btn,
    .print-btn {
        font-size: 12px;
        border-radius: 8px;
        padding: 8px 12px;
        white-space: nowrap;
    }

    .table-responsive {
        border: 1px solid #e9ebf2;
        border-radius: 9px;
    }

    .report-table {
        width: 100%;
        margin: 0;
        white-space: nowrap;
        font-size: 12px;
        vertical-align: middle;
    }

    .report-table thead th {
        background: #f2f1fa;
        color: #414b6b;
        font-weight: 700;
        padding: 10px 9px;
        border-bottom: 1px solid #e3e4ee;
    }

    .report-table tbody td {
        padding: 9px;
        border-color: #edf0f5;
    }

    .report-table tbody tr:hover {
        background: #faf9ff;
    }

    /* FOTO PESERTA */
    .participant-photos {
        display: flex;
        align-items: center;
        gap: 5px;
        min-width: 75px;
    }

    .participant-photos img {
        width: 36px;
        height: 36px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid white;
        box-shadow: 0 1px 4px rgba(0, 0, 0, .15);
    }

    .no-photo {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #eee9ff;
        display: grid;
        place-items: center;
        font-size: 17px;
        color: #5945a5;
        flex-shrink: 0;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-open {
        color: #16804b;
        background: #e5f7ed;
    }

    .status-closed {
        color: #a34b35;
        background: #fff0eb;
    }

    .report-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 12px;
        font-size: 12px;
        color: #788197;
    }

    .report-footer .pagination {
        margin: 0;
    }

    .report-footer .page-link {
        font-size: 12px;
        padding: 5px 10px;
    }

    @media (max-width: 768px) {
        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .report-header {
            padding: 17px;
        }

        .report-panel {
            padding: 12px;
        }
    }

    @media (max-width: 420px) {
        .summary-grid {
            gap: 8px;
        }

        .summary-card {
            padding: 10px;
            gap: 8px;
        }

        .summary-icon {
            width: 34px;
            height: 34px;
            font-size: 17px;
        }

        .summary-number {
            font-size: 19px;
        }
    }

    @media print {
        .kk-navbar,
        .filter-form,
        .print-btn,
        .pagination,
        footer,
        .report-footer nav {
            display: none !important;
        }

        .course-report {
            max-width: 100%;
            margin: 0;
        }

        .report-panel,
        .summary-card {
            box-shadow: none;
        }

        .report-table {
            font-size: 10px;
        }
    }
</style>

<div class="course-report">

    {{-- HEADER LAPORAN --}}
    <div class="report-header">
        <h2>📊 Laporan Kursus</h2>
        <p>Ringkasan dan informasi pendaftaran seluruh kursus KursusKu.</p>
    </div>

    {{-- RINGKASAN STATISTIK --}}
    <div class="summary-grid">
        <div class="summary-card">
            <div class="summary-icon purple">📚</div>
            <div>
                <div class="summary-label">Total Kursus</div>
                <div class="summary-number">{{ $totalCourses }}</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon blue">👥</div>
            <div>
                <div class="summary-label">Total Pendaftaran</div>
                <div class="summary-number">{{ $totalEnrollments }}</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon orange">🎯</div>
            <div>
                <div class="summary-label">Total Kapasitas</div>
                <div class="summary-number">{{ $totalCapacity }}</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon green">🪑</div>
            <div>
                <div class="summary-label">Sisa Kuota</div>
                <div class="summary-number">{{ $remainingQuota }}</div>
            </div>
        </div>
    </div>

    {{-- DETAIL LAPORAN --}}
    <div class="report-panel">

        <div class="panel-heading">
            <div>
                <h4>Detail Laporan Kursus</h4>
                <p>Data kursus, foto peserta, dan jumlah pendaftar.</p>
            </div>

            <button type="button" onclick="window.print()"
                    class="btn btn-primary print-btn">
                🖨️ Cetak Laporan
            </button>
        </div>

        {{-- FILTER DAN PENCARIAN --}}
        <form method="GET" action="{{ route('reports.courses') }}"
              class="filter-form">

            <div class="filter-field">
                <label for="search">Cari Kursus</label>
                <input type="text" id="search" name="search"
                       class="form-control"
                       placeholder="Nama atau kode kursus..."
                       value="{{ request('search') }}">
            </div>

            <div class="filter-field">
                <label for="status">Status Kursus</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua Status</option>

                    <option value="open"
                        @selected(request('status') === 'open')>
                        Dibuka
                    </option>

                    <option value="closed"
                        @selected(request('status') === 'closed')>
                        Ditutup
                    </option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    Cari
                </button>

                <a href="{{ route('reports.courses') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>

        {{-- TABEL LAPORAN KURSUS --}}
        <div class="table-responsive">
            <table class="table report-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Kursus</th>
                        <th>Foto Peserta</th>
                        <th>Biaya</th>
                        <th>Kapasitas</th>
                        <th>Terdaftar</th>
                        <th>Sisa Kuota</th>
                        <th>Tanggal Mulai</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($courses as $index => $course)

                        @php
                            $registered = $course->enrollments_count;
                            $remaining = max(0, $course->quota - $registered);
                        @endphp

                        <tr>
                            <td>{{ $courses->firstItem() + $index }}</td>

                            <td>
                                <strong>{{ $course->code }}</strong>
                            </td>

                            <td>
                                <strong>{{ $course->name }}</strong>
                            </td>

                            {{-- FOTO PESERTA --}}
                            <td>
                                <div class="participant-photos">

                                    @forelse ($course->enrollments as $enrollment)

                                        @if ($enrollment->participant?->photo)
                                            <img
                                                src="{{ asset('storage/' . $enrollment->participant->photo) }}"
                                                alt="Foto peserta"
                                                title="{{ $enrollment->participant->name }}"
                                                loading="lazy"
                                            >
                                        @else
                                            <span
                                                class="no-photo"
                                                title="{{ $enrollment->participant?->name ?? 'Peserta' }}"
                                            >👤</span>
                                        @endif

                                    @empty
                                        <span class="text-muted">
                                            Belum ada peserta
                                        </span>
                                    @endforelse

                                </div>
                            </td>

                            <td>
                                Rp{{ number_format($course->fee, 0, ',', '.') }}
                            </td>

                            <td>{{ $course->quota }}</td>

                            <td>{{ $registered }}</td>

                            <td>
                                <strong>{{ $remaining }}</strong>
                            </td>

                            <td>
                                {{ $course->start_date
                                    ? \Carbon\Carbon::parse($course->start_date)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if ($course->status === 'open')
                                    <span class="status-badge status-open">
                                        Dibuka
                                    </span>
                                @else
                                    <span class="status-badge status-closed">
                                        Ditutup
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="10"
                                class="text-center py-4 text-muted">
                                Data kursus tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="report-footer">

            <div>
                Menampilkan {{ $courses->firstItem() ?? 0 }}
                sampai {{ $courses->lastItem() ?? 0 }}
                dari {{ $courses->total() }} kursus.
            </div>

            <div>
                {{ $courses->links() }}
            </div>

        </div>

    </div>
</div>
@endsection
