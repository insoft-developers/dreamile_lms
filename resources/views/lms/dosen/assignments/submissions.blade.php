@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
        box-sizing: border-box;
    }

    .submission-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 22px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .025);
    }

    .submission-table th {
        background: #f8f9fc;
        font-weight: 600;
        white-space: nowrap;
    }

    .submission-table td {
        vertical-align: middle;
    }

    @media(max-width:991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width:576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }
    }
</style>

<div class="lms-content">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <div>
            <h4 class="fw-bold mb-1">Pengumpulan Tugas</h4>

            <p class="text-muted mb-0">
                {{ $assignment->title }}
            </p>

            <small class="text-muted">
                Kelas: {{ $kelas->name }} |
                Kode: {{ $kelas->code }}
            </small>
        </div>

        <div class="mt-3 mt-md-0">
            <a href="{{ route('teacher.tugas.index', $kelas->id) }}"
                class="btn btn-light">
                <i class="ri-arrow-left-line me-1"></i>
                Kembali ke Daftar Tugas
            </a>
        </div>

    </div>

    {{-- STATISTIK --}}
    <div class="row mb-4">

        <div class="col-md-3 mb-3">
            <div class="submission-card">
                <div class="text-muted mb-1">Total Mahasiswa</div>
                <h4 class="fw-bold mb-0">
                    {{ $totalStudents }}
                </h4>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="submission-card">
                <div class="text-muted mb-1">Sudah Mengumpulkan</div>
                <h4 class="fw-bold text-primary mb-0">
                    {{ $submittedCount }}
                </h4>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="submission-card">
                <div class="text-muted mb-1">Sudah Dinilai</div>
                <h4 class="fw-bold text-success mb-0">
                    {{ $gradedCount }}
                </h4>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="submission-card">
                <div class="text-muted mb-1">Belum Mengumpulkan</div>
                <h4 class="fw-bold text-warning mb-0">
                    {{ $notSubmittedCount }}
                </h4>
            </div>
        </div>

    </div>

    {{-- DAFTAR MAHASISWA --}}
    <div class="submission-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

            <h5 class="fw-bold mb-0">
                Daftar Pengumpulan Mahasiswa
            </h5>

            <span class="badge bg-primary mt-2 mt-md-0">
                {{ $kelas->name }}
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover submission-table">

                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Mahasiswa</th>
                        <th>Nomor Percobaan</th>
                        <th>Waktu Pengumpulan</th>
                        <th>Status</th>
                        <th width="130">Nilai</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($submissions as $index => $item)

                    @php
                        $attempt = $item['attempt'];
                        $status = $item['status'];
                    @endphp

                    <tr>

                        <td>{{ $index + 1 }}</td>

                        <td>
                            <strong>
                                {{ $item['student']->customer->fullname ?? 'Mahasiswa tidak ditemukan' }}
                            </strong>
                        </td>

                        <td>
                            @if($attempt)
                                Percobaan ke-{{ $attempt->attempt_number }}
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            @if($attempt && $attempt->submitted_at)
                                {{ $attempt->submitted_at->format('d-m-Y H:i') }}

                                @if($attempt->is_late)
                                    <span class="badge bg-danger ms-1">Terlambat</span>
                                @endif
                            @else
                                -
                            @endif
                        </td>

                      
                        <td>

                            @if($status === 'graded')

                                <span class="badge bg-success">
                                    Sudah Dinilai
                                </span>

                            @elseif($status === 'submitted')

                                <span class="badge bg-primary">
                                    Sudah Mengumpulkan
                                </span>

                            @elseif($status === 'revision_requested')

                                <span class="badge bg-warning text-dark">
                                    Perlu Revisi
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    Belum Mengumpulkan
                                </span>

                            @endif

                            {{-- TOMBOL PERIKSA JAWABAN --}}
                            @if($attempt && in_array($status, [
                                'submitted',
                                'revision_requested',
                                'graded'
                            ]))

                                <div class="mt-2">

                                    <a href="{{ route('teacher.tugas.submissions.show', [
                                        $kelas->id,
                                        $assignment->id,
                                        $attempt->id
                                    ]) }}"
                                        class="btn btn-sm btn-primary">

                                        <i class="ri-search-eye-line me-1"></i>
                                        Periksa Jawaban

                                    </a>

                                </div>

                            @endif

                        </td>


                        <td>
                            @if($attempt && $attempt->total_score !== null)
                                <strong>
                                    {{ number_format((float) $attempt->total_score, 2, ',', '.') }}
                                </strong>
                                <small class="text-muted">
                                    / {{ number_format((float) $assignment->max_score, 2, ',', '.') }}
                                </small>
                            @else
                                -


                            @endif

                            
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center py-5">

                            <i class="ri-user-line fs-1 text-muted"></i>

                            <h6 class="fw-bold mt-2">
                                Belum Ada Mahasiswa
                            </h6>

                            <p class="text-muted mb-0">
                                Belum ada mahasiswa aktif yang terdaftar di kelas ini.
                            </p>

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
