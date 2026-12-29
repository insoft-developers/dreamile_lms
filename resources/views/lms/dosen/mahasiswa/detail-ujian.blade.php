@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
    }

    .exam-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .exam-header h3 {
        font-size: 21px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
    }

    .exam-header p {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 0;
    }

    .exam-info {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-top: 22px;
    }

    .info-item {
        background: #f8faff;
        border: 1px solid #e8edff;
        border-radius: 10px;
        padding: 14px;
    }

    .info-item small {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .info-item strong {
        font-size: 15px;
        color: #1e293b;
    }

    .question-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 18px;
    }

    .question-number {
        display: inline-block;
        background: #eef2ff;
        color: #4055b5;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 7px;
        margin-bottom: 15px;
    }

    .question-text {
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
        line-height: 1.7;
        margin-bottom: 15px;
    }

    .answer-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 15px;
        margin-top: 12px;
    }

    .answer-box small {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 7px;
        font-weight: 600;
    }

    .answer-text {
        font-size: 14px;
        color: #334155;
        white-space: pre-wrap;
        line-height: 1.6;
    }

    .score-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8faff;
        border: 1px solid #e8edff;
        padding: 13px 15px;
        border-radius: 9px;
        margin-top: 15px;
    }

    .score-box strong {
        color: #4055b5;
        font-size: 16px;
    }

    .feedback-box {
        margin-top: 12px;
        padding: 13px 15px;
        background: #fffaf0;
        border: 1px solid #f5e4bd;
        border-radius: 9px;
    }

    .feedback-box small {
        display: block;
        color: #946200;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .feedback-box p {
        color: #78350f;
        font-size: 13px;
        margin: 0;
        white-space: pre-wrap;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-submitted {
        background: #dcfce7;
        color: #166534;
    }

    .status-progress {
        background: #fef3c7;
        color: #92400e;
    }

    .back-button {
        display: inline-block;
        background: #4055b5;
        color: white;
        padding: 10px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .back-button:hover {
        background: #33469d;
        color: white;
    }

    @media(max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 80px 20px 30px;
        }

        .exam-info {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 576px) {
        .exam-info {
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .exam-card,
        .question-card {
            padding: 16px;
        }
    }
</style>

<div class="lms-content">

    <a href="{{ route('teacher.mahasiswa.show', $attempt->customer_id) }}"
       class="back-button">
        <i class="fa fa-arrow-left"></i> Kembali ke Mahasiswa
    </a>

    {{-- INFORMASI UJIAN --}}
    <div class="exam-card">

        <div class="exam-header">
            <h3>{{ $attempt->exam_title }}</h3>
            <p>
                Kelas: {{ $attempt->class_name }}
            </p>
        </div>

        <div class="exam-info">

            <div class="info-item">
                <small>Nama Mahasiswa</small>
                <strong>{{ $attempt->fullname }}</strong>
            </div>

            <div class="info-item">
                <small>Percobaan Ke</small>
                <strong>{{ $attempt->attempt_number }}</strong>
            </div>

            <div class="info-item">
                <small>Nilai Akhir</small>
                <strong>
                    {{ number_format((float) $attempt->total_score, 2, ',', '.') }}
                    / {{ number_format((float) $attempt->max_score, 2, ',', '.') }}
                </strong>
            </div>

            <div class="info-item">
                <small>Status</small>

                @if($attempt->status == 'submitted' || $attempt->status == 'finished')
                    <span class="status-badge status-submitted">
                        Selesai
                    </span>
                @else
                    <span class="status-badge status-progress">
                        {{ ucfirst($attempt->status) }}
                    </span>
                @endif
            </div>

            <div class="info-item">
                <small>Nilai Kelulusan</small>
                <strong>
                    {{ number_format((float) $attempt->passing_score, 2, ',', '.') }}
                </strong>
            </div>

            <div class="info-item">
                <small>Waktu Mulai</small>
                <strong>
                    {{ $attempt->started_at
                        ? \Carbon\Carbon::parse($attempt->started_at)->format('d/m/Y H:i')
                        : '-' }}
                </strong>
            </div>

            <div class="info-item">
                <small>Waktu Selesai</small>
                <strong>
                    {{ $attempt->finished_at
                        ? \Carbon\Carbon::parse($attempt->finished_at)->format('d/m/Y H:i')
                        : '-' }}
                </strong>
            </div>

            <div class="info-item">
                <small>Hasil</small>

                @if($attempt->status == 'submitted' || $attempt->status == 'finished')
                    @if((float) $attempt->total_score >= (float) $attempt->passing_score)
                        <span style="color:#16a34a;font-weight:700;">
                            Lulus
                        </span>
                    @else
                        <span style="color:#dc2626;font-weight:700;">
                            Belum Lulus
                        </span>
                    @endif
                @else
                    <span style="color:#64748b;">Belum selesai</span>
                @endif
            </div>

        </div>
    </div>

    {{-- DAFTAR SOAL DAN JAWABAN --}}
    <div class="exam-card">

        <div class="exam-header">
            <h3>Jawaban Mahasiswa</h3>
            <p>
                Berikut adalah jawaban mahasiswa berdasarkan urutan soal saat ujian berlangsung.
            </p>
        </div>

    </div>

    @forelse($soal as $index => $item)

        <div class="question-card">

            <span class="question-number">
                Soal {{ $index + 1 }}
            </span>

            <div class="question-text">
                {!! nl2br(e($item->question ?? '')) !!}
            </div>

            @if($item->question_image)
                <div style="margin-bottom:15px;">
                    <img
                        src="{{ asset('storage/' . $item->question_image) }}"
                        alt="Gambar soal"
                        style="max-width:100%;max-height:300px;border-radius:8px;"
                    >
                </div>
            @endif

            {{-- PILIHAN JAWABAN --}}
            @if($item->type == 'multiple_choice' && count($item->options))

                <div style="margin-top:15px;">

                    <small style="color:#64748b;font-weight:700;">
                        PILIHAN JAWABAN
                    </small>

                    @foreach($item->options as $key => $option)

                        @php
                            $optionText = is_array($option)
                                ? ($option['text'] ?? '')
                                : $option;

                            $selected = trim((string) $item->answer_text)
                                === trim((string) $optionText);

                            $correct = trim((string) $item->correct_answer)
                                === trim((string) $optionText);
                        @endphp

                        <div style="
                            padding:11px 13px;
                            border:1px solid {{ $selected ? '#4055b5' : '#e2e8f0' }};
                            background:{{ $selected ? '#eef2ff' : '#fff' }};
                            border-radius:8px;
                            margin-top:8px;
                            font-size:13px;
                        ">

                            <strong>{{ $key }}.</strong>
                            {{ $optionText }}

                            @if($selected)
                                <span style="color:#4055b5;font-weight:700;">
                                    (Jawaban Mahasiswa)
                                </span>
                            @endif

                        </div>

                    @endforeach

                </div>

            @endif

            {{-- JAWABAN MAHASISWA --}}
            <div class="answer-box">

                <small>JAWABAN MAHASISWA</small>

                @if($item->answer_text)
                    <div class="answer-text">
                        {{ $item->answer_text }}
                    </div>
                @else
                    <span style="color:#dc2626;font-size:13px;">
                        Tidak ada jawaban
                    </span>
                @endif

                @if($item->answer_image)
                    <div style="margin-top:12px;">
                        <img
                            src="{{ asset('storage/' . $item->answer_image) }}"
                            alt="Gambar jawaban"
                            style="max-width:100%;max-height:300px;border-radius:8px;"
                        >
                    </div>
                @endif

            </div>

            {{-- NILAI --}}
            <div class="score-box">

                <span style="font-size:13px;color:#64748b;">
                    Nilai Soal
                </span>

                <strong>
                    {{ $item->score !== null
                        ? number_format((float) $item->score, 2, ',', '.')
                        : '-' }}
                    / {{ number_format((float) $item->points, 2, ',', '.') }}
                </strong>

            </div>

            {{-- FEEDBACK DOSEN --}}
            @if($item->teacher_feedback)

                <div class="feedback-box">

                    <small>FEEDBACK DOSEN</small>

                    <p>{{ $item->teacher_feedback }}</p>

                </div>

            @endif

        </div>

    @empty

        <div class="exam-card">
            <p style="color:#64748b;margin:0;">
                Belum ada data soal untuk percobaan ujian ini.
            </p>
        </div>

    @endforelse

</div>

@endsection
