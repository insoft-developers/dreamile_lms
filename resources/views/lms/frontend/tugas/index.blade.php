@extends('lms.frontend.master')

@section('mcontent')

<style>
    :root {
        --dc-primary: #4055b5;
        --dc-primary-light: #eef1ff;
        --dc-text: #263248;
        --dc-muted: #8490a3;
        --dc-border: #edf0f5;
    }

    .student-dashboard {
        padding: 165px 0 60px;
        min-height: 100vh;
    }

    .student-content-card {
        background: #fff;
        border: 1px solid var(--dc-border);
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
    }

    .student-page-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--dc-text);
        margin-bottom: 5px;
    }

    .student-page-subtitle {
        font-size: 12px;
        color: var(--dc-muted);
        margin-bottom: 22px;
    }

    .assignment-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .assignment-card {
        border: 1px solid var(--dc-border);
        border-radius: 12px;
        padding: 18px;
        transition: .2s;
        min-width: 0;
    }

    .assignment-card:hover {
        border-color: #cbd3fa;
        box-shadow: 0 7px 20px rgba(30, 45, 80, .06);
        transform: translateY(-2px);
    }

    .assignment-class {
        display: inline-block;
        background: var(--dc-primary-light);
        color: var(--dc-primary);
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 11px;
        margin-bottom: 12px;
    }

    .assignment-card h6 {
        font-size: 15px;
        font-weight: 700;
        color: var(--dc-text);
        margin-bottom: 8px;
    }

    .assignment-description {
        color: var(--dc-muted);
        font-size: 12px;
        line-height: 1.6;
        min-height: 38px;
        margin-bottom: 15px;
    }

    .assignment-info {
        border-top: 1px solid var(--dc-border);
        padding-top: 12px;
        margin-top: 12px;
        font-size: 11px;
        color: var(--dc-muted);
    }

    .assignment-info div {
        margin-bottom: 7px;
    }

    .assignment-status {
        font-size: 10px;
        font-weight: 600;
        padding: 5px 9px;
        border-radius: 5px;
        display: inline-block;
    }

    .status-pending {
        background: #fff4df;
        color: #bd801d;
    }

    .status-progress {
        background: #eaf1ff;
        color: #4055b5;
    }

    .status-submitted {
        background: #e8f8ef;
        color: #29945a;
    }

    .status-graded {
        background: #e8f8ef;
        color: #29945a;
    }

    .assignment-link {
        display: inline-block;
        background: var(--dc-primary);
        color: #fff;
        border-radius: 7px;
        padding: 8px 13px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
    }

    .assignment-link:hover {
        color: #fff;
        background: #30449e;
    }

    .empty-state {
        text-align: center;
        padding: 45px 15px;
        color: var(--dc-muted);
        grid-column: 1 / -1;
    }

    .empty-state i {
        font-size: 35px;
        margin-bottom: 15px;
        color: #b8c0d0;
    }

    @media(max-width: 991px) {
        .student-sidebar {
            position: static;
            margin-bottom: 20px;
        }
    }

    @media(max-width: 767px) {
        .student-dashboard {
            padding: 110px 0 35px;
        }

        .assignment-grid {
            grid-template-columns: 1fr;
        }

        .student-content-card {
            padding: 16px;
        }
    }

    @media (max-width: 767px) {
    .student-dashboard {
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
}
</style>

<div class="container student-dashboard">
    <div class="row">

        {{-- SIDEBAR --}}
        @include('lms.frontend.partials.sidebar')

        {{-- CONTENT --}}
        <div class="col-lg-9">

            <h4 class="student-page-title">Tugas Saya</h4>
            <p class="student-page-subtitle">
                Daftar tugas dari kelas yang sedang Anda ikuti.
            </p>

            <div class="student-content-card">
                <div class="assignment-grid">

                    @forelse($assignments as $assignment)

                    @php
                        $studentAttempts = $attempts->get($assignment->id, collect())
                            ->sortByDesc('attempt_number');

                        $latestAttempt = $studentAttempts->first();

                        $status = 'pending';
                        $statusText = 'Belum dikerjakan';

                        if ($latestAttempt) {
                            if ($latestAttempt->status === 'in_progress') {
                                $status = 'progress';
                                $statusText = 'Sedang dikerjakan';
                            } elseif ($latestAttempt->status === 'submitted') {
                                $status = 'submitted';
                                $statusText = 'Sudah dikirim';
                            } elseif ($latestAttempt->status === 'revision_requested') {
                                $status = 'progress';
                                $statusText = 'Perlu revisi';
                            } elseif ($latestAttempt->status === 'graded') {
                                $status = 'graded';
                                $statusText = 'Sudah dinilai';
                            }
                        }
                    @endphp

                    <article class="assignment-card">

                        <span class="assignment-class">
                            <i class="fas fa-graduation-cap mr-1"></i>
                            {{ $assignment->kelas->name ?? 'Kelas' }}
                        </span>

                        <h6>{{ $assignment->title }}</h6>

                        <p class="assignment-description">
                            {{ $assignment->description
                                ? \Illuminate\Support\Str::limit(strip_tags($assignment->description), 120)
                                : 'Tugas pembelajaran' }}
                        </p>

                        <span class="assignment-status status-{{ $status }}">
                            {{ $statusText }}
                        </span>

                        <div class="assignment-info">

                            <div>
                                <i class="fas fa-question-circle mr-1"></i>
                                {{ $assignment->questions->count() }} soal
                            </div>

                            <div>
                                <i class="fas fa-calendar-alt mr-1"></i>
                                Deadline:
                                @if($assignment->deadline_at)
                                    {{ $assignment->deadline_at->format('d M Y, H:i') }}
                                @else
                                    Tidak ditentukan
                                @endif
                            </div>

                            @if($latestAttempt)
                            <div>
                                <i class="fas fa-redo mr-1"></i>
                                Percobaan ke-{{ $latestAttempt->attempt_number }}
                                @if($assignment->allow_resubmission)
                                    / {{ $assignment->max_attempts ?? 'Tidak terbatas' }}
                                @endif
                            </div>
                            @endif

                        </div>

                        <div class="mt-3">
                            <a href="{{ route('lms.mahasiswa.tugas.show', $assignment->id) }}"
                                class="assignment-link">
                                Lihat Tugas
                                <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>

                    </article>

                    @empty

                    <div class="empty-state">
                        <i class="fas fa-clipboard-list d-block"></i>
                        <h6>Belum Ada Tugas</h6>
                        <p class="mb-0">
                            Tugas akan muncul setelah dosen mempublikasikannya.
                        </p>
                    </div>

                    @endforelse

                </div>

                <div class="mt-3">
                    {{ $assignments->links() }}
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
