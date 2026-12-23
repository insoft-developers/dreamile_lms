@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
        box-sizing: border-box;
        position: relative;
    }

    .exam-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .exam-header h3 {
        color: #253047;
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .exam-header p {
        color: #8992a5;
        font-size: 14px;
        margin: 0;
    }

    .exam-class-info {
        background: #fff;
        border: 1px solid #edf0f5;
        padding: 18px 22px;
        border-radius: 12px;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }

    .exam-class-info span {
        color: #8992a5;
        font-size: 12px;
    }

    .exam-class-info strong {
        color: #27334b;
        font-size: 15px;
    }

    .exam-table-wrapper {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(30, 45, 70, .04);
    }

    .exam-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .exam-table th {
        background: #f8f9fc;
        color: #68738a;
        font-size: 12px;
        font-weight: 700;
        padding: 15px 16px;
        white-space: nowrap;
        border-bottom: 1px solid #edf0f5;
    }

    .exam-table td {
        padding: 16px;
        color: #566176;
        font-size: 13px;
        border-bottom: 1px solid #f0f1f5;
        vertical-align: middle;
    }

    .exam-table tr:last-child td {
        border-bottom: 0;
    }

    .student-name {
        color: #27334b;
        font-weight: 700;
        font-size: 14px;
    }

    .student-subtitle {
        color: #929bad;
        font-size: 12px;
        margin-top: 4px;
    }

    .exam-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-success {
        background: #e8f8ef;
        color: #20965a;
    }

    .status-warning {
        background: #fff4df;
        color: #b77b13;
    }

    .status-info {
        background: #edf0ff;
        color: #5265d8;
    }

    .btn-grade {
        background: #5265d8;
        color: #fff !important;
        border: 0;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .btn-grade:hover {
        background: #4052c4;
    }

    .exam-empty {
        text-align: center;
        padding: 55px 20px;
        color: #8992a5;
    }

    .exam-empty i {
        font-size: 42px;
        color: #aab2c2;
        margin-bottom: 12px;
    }

    .exam-empty h5 {
        color: #27334b;
        font-weight: 700;
    }

    @media(max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width: 767px) {
        .exam-table-wrapper {
            overflow-x: auto;
        }

        .exam-table {
            min-width: 850px;
        }
    }

    @media(max-width: 576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }

        .exam-header h3 {
            font-size: 21px;
        }
    }
</style>

<div class="lms-content">

    <div class="exam-header">
        <div>
            <h3>Hasil Ujian</h3>
            <p>Daftar mahasiswa yang telah mengumpulkan ujian.</p>
        </div>

        <a href="{{ route('teacher.ujian.index', $kelas->id) }}"
            class="btn btn-sm btn-light">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="exam-class-info">

        <div>
            <span>Nama Ujian</span><br>
            <strong>{{ $exam->title }}</strong>
        </div>

        <div>
            <span>Kelas</span><br>
            <strong>{{ $kelas->name }}</strong>
        </div>

        <div>
            <span>Kode Kelas</span><br>
            <strong>{{ $kelas->code }}</strong>
        </div>

        <div>
            <span>Mahasiswa Mengumpulkan</span><br>
            <strong>{{ $attempts->count() }} mahasiswa</strong>
        </div>

    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
    @endif

    <div class="exam-table-wrapper">

        @if($attempts->count())

        <table class="exam-table">

            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Mahasiswa</th>
                    <th>Percobaan</th>
                    <th>Waktu Selesai</th>
                    <th>Nilai</th>
                    <th>Status Koreksi</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($attempts as $attempt)

                @php
                $essayAnswers = $attempt->answers->filter(function ($answer) {
                return $answer->question &&
                $answer->question->type === 'essay';
                });

                $pendingEssay = $essayAnswers->filter(function ($answer) {
                return $answer->score === null;
                })->count();

                $totalEssay = $essayAnswers->count();
                @endphp

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <div class="student-name">
                            {{ $attempt->customer->fullname ?? 'Nama tidak tersedia' }}
                        </div>

                        <div class="student-subtitle">
                            ID: {{ $attempt->customer_id }}
                        </div>
                    </td>

                    <td>
                        Percobaan ke-{{ $attempt->attempt_number }}
                    </td>

                    <td>
                        @if($attempt->finished_at)
                        {{ $attempt->finished_at->format('d/m/Y H:i') }}
                        @else
                        -
                        @endif
                    </td>

                    <td>
                        <strong style="color:#27334b;font-size:15px;">
                            {{ number_format((float) $attempt->total_score, 2, ',', '.') }}
                        </strong>

                        @if($pendingEssay > 0)
                        <div class="student-subtitle">
                            Nilai sementara
                        </div>
                        @endif
                    </td>

                    <td>

                        @if($totalEssay === 0)

                        <span class="exam-status status-info">
                            Tidak ada jawaban esai
                        </span>

                        @elseif($pendingEssay > 0)

                        <span class="exam-status status-warning">
                            {{ $pendingEssay }} esai belum dikoreksi
                        </span>

                        @else

                        <span class="exam-status status-success">
                            Esai sudah dikoreksi
                        </span>

                        @endif

                    </td>

                    <td>
                        <a href="{{ route('teacher.ujian.detail', [
                                $kelas->id,
                                $exam->id,
                                $attempt->id
                            ]) }}"
                            class="exam-action"
                            style="background:#eef0ff;color:#5265d8;"
                            title="Lihat Detail Hasil">
                            <i class="ri-eye-line"></i>
                        </a>
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

        @else

        <div class="exam-empty">
            <i class="fas fa-clipboard-list"></i>

            <h5>Belum Ada Hasil Ujian</h5>

            <p>
                Belum ada mahasiswa yang mengumpulkan ujian ini.
            </p>
        </div>

        @endif

    </div>

</div>

@endsection