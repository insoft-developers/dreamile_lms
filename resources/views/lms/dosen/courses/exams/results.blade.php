@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: 100vh;
        background: #f8fafc;
    }

    .result-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .result-title {
        font-size: 23px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .result-subtitle {
        color: #64748b;
        font-size: 14px;
    }

    .result-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .result-card h5 {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 18px;
    }

    .result-table {
        width: 100%;
        border-collapse: collapse;
    }

    .result-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        padding: 13px;
        text-align: left;
        border-bottom: 1px solid #edf0f5;
        white-space: nowrap;
    }

    .result-table td {
        padding: 14px 13px;
        border-bottom: 1px solid #edf0f5;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
    }

    .student-name {
        font-weight: 700;
        color: #1e293b;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-submitted {
        background: #fff7ed;
        color: #c2410c;
    }

    .status-graded {
        background: #dcfce7;
        color: #15803d;
    }

    .status-progress {
        background: #eff6ff;
        color: #2563eb;
    }

    .status-passed {
        background: #dcfce7;
        color: #15803d;
    }

    .status-failed {
        background: #fee2e2;
        color: #b91c1c;
    }

    .btn-review {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #4055b5;
        color: #fff;
        padding: 8px 13px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: none;
    }

    .btn-review:hover {
        background: #33449a;
        color: #fff;
    }

    .empty-result {
        text-align: center;
        padding: 45px 20px;
        color: #94a3b8;
    }

    .empty-result i {
        font-size: 35px;
        margin-bottom: 12px;
    }

    .exam-info {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        color: #64748b;
        font-size: 13px;
    }

    .exam-info strong {
        color: #334155;
    }

    @media(max-width: 768px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 85px 15px 30px;
        }

        .result-card {
            padding: 15px;
        }

        .table-responsive {
            overflow-x: auto;
        }
    }
</style>

<div class="lms-content">

    <div class="result-header">
        <div>
            <div class="result-title">Hasil Ujian</div>
            <div class="result-subtitle">
                Daftar peserta dan hasil pengerjaan ujian kursus.
            </div>
        </div>

        <a href="{{ route('teacher.courses.exams.index', $course->id) }}"
           class="btn btn-light border">
            <i class="ri-arrow-left-line"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="result-card">

        <h5>{{ $exam->title }}</h5>

        <div class="exam-info">
            <div>
                Jumlah soal:
                <strong>{{ $exam->questions_count }}</strong>
            </div>

            <div>
                Durasi:
                <strong>{{ $exam->duration_minutes }} menit</strong>
            </div>

            <div>
                Passing score:
                <strong>{{ $exam->passing_score }}</strong>
            </div>

            <div>
                Total peserta:
                <strong>{{ $attempts->total() }}</strong>
            </div>
        </div>

    </div>

    <div class="result-card">

        <h5>Daftar Peserta</h5>

        @if($attempts->count())

            <div class="table-responsive">
                <table class="result-table">
                    <thead>
                        <tr>
                            <th width="50">No.</th>
                            <th>Nama Peserta</th>
                            <th>Mulai</th>
                            <th>Dikirim</th>
                            <th>Nilai</th>
                            <th>Status</th>
                            <th width="130">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($attempts as $index => $attempt)

                            @php
                                $student = $attempt->studentAccount;
                                $studentName = $student?->display_name ?? 'Pengguna LMS';

                                $statusLabels = [
                                    'in_progress' => 'Sedang Mengerjakan',
                                    'submitted' => 'Menunggu Penilaian',
                                    'graded' => 'Sudah Dinilai',
                                ];

                                $statusClass = [
                                    'in_progress' => 'status-progress',
                                    'submitted' => 'status-submitted',
                                    'graded' => 'status-graded',
                                ];
                            @endphp

                            <tr>
                                <td>
                                    {{ $attempts->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="student-name">
                                        {{ $studentName }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $student?->email ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $attempt->started_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                                <td>
                                    {{ $attempt->submitted_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                                <td>
                                    @if($attempt->status === 'graded')
                                        <strong>
                                            {{ number_format((float) $attempt->score, 2) }}
                                        </strong>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <span class="status-badge {{ $statusClass[$attempt->status] ?? 'status-progress' }}">
                                        {{ $statusLabels[$attempt->status] ?? $attempt->status }}
                                    </span>

                                    @if($attempt->status === 'graded')
                                        <div class="mt-1">
                                            <span class="status-badge {{ $attempt->is_passed ? 'status-passed' : 'status-failed' }}">
                                                {{ $attempt->is_passed ? 'Lulus' : 'Tidak Lulus' }}
                                            </span>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    @if(in_array($attempt->status, ['submitted', 'graded']))
                                        <a href="{{ route('teacher.courses.exams.results.show', [
                                            'course' => $course->id,
                                            'exam' => $exam->id,
                                            'attempt' => $attempt->id,
                                        ]) }}" class="btn-review">
                                            <i class="ri-eye-line"></i>
                                            {{ $attempt->status === 'graded' ? 'Lihat' : 'Periksa' }}
                                        </a>
                                    @else
                                        <span class="text-muted">Belum selesai</span>
                                    @endif
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $attempts->links() }}
            </div>

        @else

            <div class="empty-result">
                <i class="ri-file-list-3-line"></i>
                <div>Belum ada peserta yang mengerjakan ujian ini.</div>
            </div>

        @endif

    </div>

</div>

@endsection
