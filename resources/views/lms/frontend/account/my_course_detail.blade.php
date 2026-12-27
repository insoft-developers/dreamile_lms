@extends('lms.frontend.master')

@section('mcontent')

<style>
    .learning-page {
        padding: 155px 0 60px;
        min-height: 100vh;
        background: #fff;
    }

    .learning-header {
        background: linear-gradient(120deg, #344ba7, #6379d5);
        color: #fff;
        border-radius: 15px;
        padding: 26px 30px;
        margin-bottom: 25px;
    }

    .learning-header h3 {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 10px;
        color: #fff;
    }

    .learning-header p {
        color: rgba(255, 255, 255, .85);
        font-size: 13px;
        margin-bottom: 0;
        line-height: 1.7;
    }

    .learning-info {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        margin-top: 18px;
        font-size: 12px;
    }

    .learning-back {
        display: inline-block;
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, .5);
        padding: 9px 15px;
        border-radius: 8px;
        font-size: 12px;
        text-decoration: none !important;
        margin-bottom: 18px;
    }

    .learning-back:hover {
        background: rgba(255, 255, 255, .12);
    }

    /* AREA MATERI */

    .lesson-main {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 14px;
        padding: 25px;
        min-height: 480px;
    }

    .lesson-main-title {
        font-size: 19px;
        font-weight: 800;
        color: #263248;
        margin-bottom: 8px;
    }

    .lesson-main-meta {
        font-size: 12px;
        color: #8490a3;
        margin-bottom: 22px;
    }

    .lesson-content {
        color: #475467;
        font-size: 14px;
        line-height: 1.9;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    /* VIDEO */

    .dc-preview-media {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
        background: #151b2b;
        margin-bottom: 22px;
    }

    .dc-preview-video {
        width: 100%;
        aspect-ratio: 16 / 9;
        position: relative;
        overflow: hidden;
    }

    .dc-preview-video iframe {
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
    }

    /* PDF */

    .dc-pdf-viewer {
        width: 100%;
        margin-bottom: 18px;
        background: #e9edf5;
        border-radius: 12px;
        overflow: hidden;
    }

    .dc-pdf-container {
        position: relative;
        padding: 15px;
        overflow: auto;
        background: #e9edf5;
    }

    .dc-pdf-pages {
        width: 100%;
        min-height: 300px;
    }

    .dc-pdf-pages canvas {
        max-width: 100%;
        height: auto !important;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .12);
    }

    .dc-pdf-loading {
        padding: 60px 15px;
        text-align: center;
        color: #667085;
        font-size: 13px;
    }

    .dc-preview-note {
        font-size: 11px;
        color: #8490a3;
        margin-bottom: 20px;
    }

    /* WATERMARK */

    .dc-protected-area,
    .dc-article-protected {
        position: relative;
    }

    /* NAVIGASI MATERI */

    .lesson-navigation {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        border-top: 1px solid #edf0f5;
        padding-top: 20px;
        margin-top: 30px;
    }

    .lesson-navigation a {
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .lesson-navigation .nav-next {
        margin-left: auto;
    }

    .lesson-empty {
        text-align: center;
        padding: 90px 20px;
        color: #8490a3;
    }

    .lesson-empty i {
        font-size: 45px;
        margin-bottom: 18px;
        color: #c3cbe0;
    }

    /* SIDEBAR NAVIGASI KURSUS */

    .course-navigation {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 14px;
        overflow: hidden;
        position: sticky;
        top: 25px;
    }

    .course-navigation-header {
        padding: 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .course-navigation-header h5 {
        font-size: 16px;
        font-weight: 800;
        color: #263248;
        margin-bottom: 5px;
    }

    .course-navigation-header small {
        color: #8490a3;
        font-size: 11px;
    }

    .course-navigation-body {
        padding: 12px;
        max-height: 650px;
        overflow-y: auto;
    }

    .course-chapter {
        border: 1px solid #edf0f5;
        border-radius: 9px;
        margin-bottom: 10px;
        overflow: hidden;
    }

    .course-chapter summary {
        list-style: none;
        cursor: pointer;
        padding: 14px;
        background: #f8f9fc;
        color: #344054;
        font-size: 13px;
        font-weight: 750;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .course-chapter summary::-webkit-details-marker {
        display: none;
    }

    .course-chapter summary:after {
        content: "\f107";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        color: #8490a3;
    }

    .course-chapter[open] summary:after {
        content: "\f106";
    }

    .chapter-number {
        display: inline-flex;
        width: 25px;
        height: 25px;
        border-radius: 7px;
        background: #e9edff;
        color: #4055b5;
        align-items: center;
        justify-content: center;
        margin-right: 7px;
        font-size: 11px;
        flex-shrink: 0;
    }

    .chapter-name {
        flex: 1;
    }

    .chapter-lessons {
        padding: 5px 0;
    }

    .chapter-lesson {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 13px;
        color: #667085;
        text-decoration: none !important;
        border-left: 3px solid transparent;
        transition: .2s;
    }

    .chapter-lesson:hover {
        background: #f5f7ff;
        color: #4055b5;
    }

    .chapter-lesson.active {
        background: #eef1ff;
        color: #344ba7;
        border-left-color: #4055b5;
    }

    .chapter-lesson-icon {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        background: #f0f2f6;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 11px;
    }

    .chapter-lesson.active .chapter-lesson-icon {
        background: #dce3ff;
        color: #344ba7;
    }

    .chapter-lesson-info {
        min-width: 0;
        flex: 1;
    }

    .chapter-lesson-info strong {
        display: block;
        font-size: 12px;
        font-weight: 650;
        line-height: 1.5;
    }

    .chapter-lesson-info small {
        display: block;
        font-size: 10px;
        color: #98a2b3;
        margin-top: 3px;
    }

    .chapter-empty {
        padding: 15px;
        color: #98a2b3;
        font-size: 12px;
    }

    .course-progress-info {
        padding: 15px 18px;
        border-top: 1px solid #edf0f5;
        font-size: 11px;
        color: #8490a3;
    }

    @media(max-width:991px) {
        .course-navigation {
            position: static;
            margin-top: 20px;
        }

        .course-navigation-body {
            max-height: 450px;
        }
    }

    @media(max-width:767px) {
        .learning-page {
            padding-top: 115px;
        }

        .learning-header {
            padding: 20px;
        }

        .learning-header h3 {
            font-size: 19px;
        }

        .lesson-main {
            padding: 18px;
        }

        .lesson-main-title {
            font-size: 17px;
        }

        .learning-info {
            gap: 12px;
        }
    }

    .dc-pdf-toolbar {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 12px;
    }

    .dc-pdf-toolbar button {
        background: #2563eb;
        color: #fff;
        border: none;
        padding: 9px 16px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .dc-pdf-toolbar button:hover {
        background: #1d4ed8;
    }

    .dc-pdf-fullscreen {
        background: #e5e7eb;
        padding: 20px;
        overflow: auto;
    }

    .dc-pdf-fullscreen:fullscreen {
        width: 100vw;
        height: 100vh;
        max-width: none;
        box-sizing: border-box;
        background: #e5e7eb;
        padding: 20px;
        overflow: auto;
    }

    .dc-pdf-fullscreen:fullscreen #dcPdfPages {
        width: 100%;
        min-height: calc(100vh - 90px);
        padding: 10px 0;
        box-sizing: border-box;
    }

    .dc-pdf-fullscreen:fullscreen #dcPdfPages canvas {
        max-width: none !important;
        height: auto !important;
    }

    /* COURSE PROGRESS */
    .course-progress-box {
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .course-progress-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        font-size: 12px;
        font-weight: 700;
        color: #344054;
    }

    .course-progress-track {
        height: 9px;
        background: #edf0f5;
        border-radius: 20px;
        overflow: hidden;
    }

    .course-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #4055b5, #7187e8);
        border-radius: 20px;
        transition: width .3s ease;
    }

    /* COMPLETE LESSON */
    .lesson-completion {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-top: 25px;
        padding: 17px 20px;
        background: #f8f9fc;
        border: 1px solid #edf0f5;
        border-radius: 10px;
    }

    .lesson-completion p {
        margin: 0;
        color: #667085;
        font-size: 12px;
    }

    .btn-complete-lesson {
        border: 0;
        background: #4055b5;
        color: #fff;
        padding: 10px 17px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-complete-lesson:hover {
        background: #344ba7;
        color: #fff;
    }

    .lesson-completed-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #16834a;
        font-size: 12px;
        font-weight: 700;
    }

    .chapter-lesson-completed {
        color: #16834a;
        font-size: 13px;
        flex-shrink: 0;
    }

    @media(max-width:767px) {
        .lesson-completion {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 767px) {
    .learning-page {
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
}



</style>

<div class="container learning-page">

    {{-- HEADER COURSE --}}
    <div class="learning-header">

        <a href="{{ route('lms.mahasiswa.my-courses.index') }}"
            class="learning-back">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali ke Kursus Saya
        </a>

        <h3>{{ $course->title }}</h3>

        <p>{{ $course->description }}</p>

        <div class="learning-info">

            <span>
                <i class="fas fa-user-tie mr-1"></i>
                {{ $course->teacher->name ?? 'Dreamile Circle' }}
            </span>

            <span>
                <i class="fas fa-book-open mr-1"></i>
                {{ $course->sections->count() }} Bab
            </span>

            <span>
                <i class="fas fa-play-circle mr-1"></i>
                {{ $totalLessons }} Materi
            </span>

            <span>
                <i class="fas fa-calendar-check mr-1"></i>
                @if($enrollment->expires_at)
                Berlaku sampai
                {{ $enrollment->expires_at->translatedFormat('d F Y') }}
                @else
                Akses tanpa batas waktu
                @endif
            </span>

        </div>
    </div>



    <div class="row">

        {{-- AREA MATERI DI KIRI --}}
        <div class="col-lg-8">

            <div class="lesson-main">

                @if($selectedLesson)

                <h4 class="lesson-main-title">
                    {{ $selectedLesson->title }}
                </h4>

                <div class="lesson-main-meta">
                    <i class="fas fa-book-open mr-1"></i>
                    {{ $selectedLesson->section->title ?? 'Materi Kursus' }}

                    <span class="mx-2">·</span>

                    {{ ucfirst($selectedLesson->type ?? 'materi') }}

                    @if($selectedLesson->duration_minutes)
                    <span class="mx-2">·</span>
                    {{ $selectedLesson->duration_minutes }} menit
                    @endif
                </div>

                {{-- MATERI ARTIKEL --}}
                @if($selectedLesson->type === 'article')

                <div class="dc-preview-article-area dc-article-protected"
                    id="dcArticleProtectedArea">

                    <div class="lesson-content dc-preview-article">
                        {!! nl2br(e($selectedLesson->content)) !!}
                    </div>

                    @include('lms.frontend.partials.watermark')

                </div>

                {{-- MATERI VIDEO BUNNY STREAM --}}
                @elseif($selectedLesson->type === 'video')

                @if($videoEmbedUrl)

                <div class="dc-protected-area dc-preview-media">

                    <div class="dc-preview-video">
                        <iframe
                            src="{{ $videoEmbedUrl }}"
                            title="{{ $selectedLesson->title }}"
                            loading="lazy"
                            allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen>
                        </iframe>
                    </div>

                    @include('lms.frontend.partials.watermark')

                </div>

                @else

                <div class="lesson-empty">
                    <i class="fas fa-video"></i>
                    <p>Video pembelajaran belum tersedia.</p>
                </div>

                @endif

                {{-- MATERI PDF --}}
                @elseif($selectedLesson->type === 'file')

                @if($selectedLesson->file_path)

                <div class="dc-pdf-viewer" id="dcPdfViewer">

                    <div class="dc-pdf-container dc-protected-area"
                        id="dcPdfProtectedArea">
                        <div class="dc-pdf-toolbar">
                            <button type="button" id="dcPdfFullscreen">
                                <i class="fas fa-expand mr-2"></i>
                                Fullscreen
                            </button>
                        </div>

                        <div class="dc-pdf-pages" id="dcPdfPages">
                            <div class="dc-pdf-loading">
                                <i class="fas fa-spinner fa-spin mr-2"></i>
                                Memuat materi PDF...
                            </div>
                        </div>

                        @include('lms.frontend.partials.watermark')

                    </div>

                </div>

                <div class="dc-preview-note">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Materi PDF ditampilkan dalam mode preview.
                </div>

                @else

                <div class="lesson-empty">
                    <i class="fas fa-file-pdf"></i>
                    <p>File materi belum tersedia.</p>
                </div>

                @endif

                @else

                <div class="lesson-empty">
                    <i class="fas fa-file-alt"></i>
                    <p>Jenis materi belum didukung.</p>
                </div>

                @endif

                {{-- STATUS PENYELESAIAN MATERI --}}
                <div class="lesson-completion">

                    <div>
                        @if($selectedLessonCompleted)
                        <div class="lesson-completed-label">
                            <i class="fas fa-check-circle"></i>
                            Materi ini sudah diselesaikan
                        </div>
                        <p>Progress pembelajaran Anda sudah tersimpan.</p>
                        @else
                        <strong style="font-size:13px;color:#344054;">
                            Sudah selesai mempelajari materi ini?
                        </strong>
                        <p>Tandai materi ini selesai untuk memperbarui progress kursus.</p>
                        @endif
                    </div>

                    @if(!$selectedLessonCompleted)
                    <form method="POST"
                        action="{{ route('lms.mahasiswa.my-courses.lesson.complete', [
                                  'slug' => $course->slug,
                                  'lesson' => $selectedLesson->id
                              ]) }}">

                        @csrf

                        <button type="submit" class="btn-complete-lesson">
                            <i class="fas fa-check mr-1"></i>
                            Tandai Sudah Selesai
                        </button>

                    </form>
                    @endif

                </div>

                {{-- NAVIGASI SEBELUMNYA / BERIKUTNYA --}}
                @php
                $lessonIds = $course->sections
                ->flatMap(function ($section) {
                return $section->lessons;
                })
                ->values();

                $currentIndex = $lessonIds->search(function ($lesson) use ($selectedLesson) {
                return $lesson->id == $selectedLesson->id;
                });

                $previousLesson = $currentIndex !== false && $currentIndex > 0
                ? $lessonIds[$currentIndex - 1]
                : null;

                $nextLesson = $currentIndex !== false
                && $currentIndex < $lessonIds->count() - 1
                    ? $lessonIds[$currentIndex + 1]
                    : null;
                    @endphp

                    <div class="lesson-navigation">

                        @if($previousLesson)
                        <a href="{{ route('lms.mahasiswa.my-courses.show', [
                                'slug' => $course->slug,
                                'lesson' => $previousLesson->id
                            ]) }}">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Materi Sebelumnya
                        </a>
                        @endif

                        @if($nextLesson)
                        <a class="nav-next"
                            href="{{ route('lms.mahasiswa.my-courses.show', [
                                   'slug' => $course->slug,
                                   'lesson' => $nextLesson->id
                               ]) }}">
                            Materi Berikutnya
                            <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                        @endif

                    </div>

                    @else

                    <div class="lesson-empty">
                        <i class="fas fa-book-open"></i>
                        <h5>Selamat Datang di Kursus Ini</h5>
                        <p>
                            Silakan pilih bab dan materi pembelajaran
                            melalui navigasi di sebelah kanan.
                        </p>
                    </div>

                    @endif

            </div>

        </div>

        {{-- SIDEBAR NAVIGASI DI KANAN --}}
        <div class="col-lg-4">

            <div class="course-navigation">

                <div class="course-navigation-header">
                    <h5>
                        <i class="fas fa-list-ul mr-2"
                            style="color:#4055b5;"></i>
                        Navigasi Kursus
                    </h5>

                    <small>
                        Pilih bab dan materi yang ingin dipelajari.
                    </small>
                </div>
                <div class="course-progress-box">

                    <div class="course-progress-top">
                        <span>Progress Pembelajaran</span>
                        <span>{{ $progressPercentage }}%</span>
                    </div>

                    <div class="course-progress-track">
                        <div class="course-progress-fill"
                            style="width: {{ $progressPercentage }}%;">
                        </div>
                    </div>

                    <small style="display:block;margin-top:9px;color:#8490a3;">
                        {{ $completedCount }} dari {{ $totalLessons }} materi selesai
                    </small>

                </div>

                <div class="course-navigation-body">

                    @forelse($course->sections as $section)

                    <details class="course-chapter"
                        {{ $selectedSectionId == $section->id ? 'open' : '' }}>

                        <summary>
                            <span class="chapter-number">
                                {{ $loop->iteration }}
                            </span>

                            <span class="chapter-name">
                                {{ $section->title }}
                            </span>

                            <span style="font-size:10px;color:#98a2b3;">
                                {{ $section->lessons->count() }}
                            </span>
                        </summary>

                        <div class="chapter-lessons">

                            @forelse($section->lessons as $lesson)

                            <a href="{{ route('lms.mahasiswa.my-courses.show', [
                                        'slug' => $course->slug,
                                        'lesson' => $lesson->id
                                    ]) }}"
                                class="chapter-lesson {{ $selectedLesson && $selectedLesson->id == $lesson->id ? 'active' : '' }}">

                                <div class="chapter-lesson-icon">

                                    @if($lesson->type === 'video')
                                    <i class="fas fa-play"></i>
                                    @elseif($lesson->type === 'file')
                                    <i class="fas fa-file-pdf"></i>
                                    @else
                                    <i class="fas fa-align-left"></i>
                                    @endif

                                </div>

                                <div class="chapter-lesson-info">

                                    <strong>{{ $lesson->title }}</strong>

                                    <small>
                                        {{ ucfirst($lesson->type ?? 'materi') }}

                                        @if($lesson->duration_minutes)
                                        · {{ $lesson->duration_minutes }} menit
                                        @endif
                                    </small>

                                </div>
                                @if($completedLessons->has($lesson->id))
                                <i class="fas fa-check-circle chapter-lesson-completed"
                                    title="Materi selesai"></i>
                                @elseif($selectedLesson && $selectedLesson->id == $lesson->id)
                                <i class="fas fa-play-circle"
                                    style="color:#4055b5;font-size:13px;"></i>
                                @endif

                            </a>

                            @empty

                            <div class="chapter-empty">
                                Belum ada materi pada bab ini.
                            </div>

                            @endforelse

                        </div>

                    </details>

                    @empty

                    <div class="lesson-empty" style="padding:30px 10px;">
                        <i class="fas fa-book-open"></i>
                        <p>Materi kursus belum tersedia.</p>
                    </div>

                    @endforelse

                </div>
                {{-- UJIAN COURSE --}}
                @if($courseExams->isNotEmpty())

                <div style="padding:18px;border-top:1px solid #edf0f5;">

                    <h6 style="font-size:14px;font-weight:800;color:#263248;margin-bottom:5px;">
                        <i class="fas fa-file-signature mr-2" style="color:#4055b5;"></i>
                        Ujian Course
                    </h6>

                    <p style="font-size:11px;color:#98a2b3;margin-bottom:14px;">
                        Selesaikan ujian untuk memenuhi persyaratan sertifikat.
                    </p>

                    @foreach($courseExams as $exam)

                    @php
                    $inProgress = $exam->in_progress_attempt;
                    $latestAttempt = $exam->latest_attempt;
                    @endphp

                    <a href="{{ route('lms.mahasiswa.my-courses.exams.show', [
            'slug' => $course->slug,
            'exam' => $exam->id
        ]) }}"
                        style="
                display:block;
                padding:13px;
                margin-bottom:9px;
                border:1px solid #edf0f5;
                border-radius:9px;
                background:#fff;
                text-decoration:none;
                color:#263248;
            ">

                        <div style="display:flex;align-items:flex-start;gap:10px;">

                            <div style="
                    width:30px;
                    height:30px;
                    flex-shrink:0;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    border-radius:8px;
                    background:#eef1ff;
                    color:#4055b5;
                ">
                                <i class="fas fa-file-alt"></i>
                            </div>

                            <div style="flex:1;min-width:0;">

                                <strong style="
                        display:block;
                        font-size:12px;
                        line-height:1.5;
                        margin-bottom:5px;
                    ">
                                    {{ $exam->title }}
                                </strong>

                                <small style="display:block;color:#8490a3;font-size:10px;">
                                    {{ $exam->questions_count }} soal
                                    · {{ $exam->duration_minutes }} menit
                                </small>

                                @if($inProgress)

                                <small style="display:block;color:#b7791f;margin-top:7px;font-size:10px;">
                                    <i class="fas fa-hourglass-half mr-1"></i>
                                    Sedang dikerjakan
                                </small>

                                @elseif($latestAttempt && $latestAttempt->status === 'submitted')

                                <small style="display:block;color:#b7791f;margin-top:7px;font-size:10px;">
                                    <i class="fas fa-clock mr-1"></i>
                                    Menunggu penilaian
                                </small>

                                @elseif($latestAttempt && $latestAttempt->status === 'graded' && $latestAttempt->is_passed)

                                <small style="display:block;color:#16834a;margin-top:7px;font-size:10px;">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Lulus
                                </small>

                                @elseif($latestAttempt && $latestAttempt->status === 'graded')

                                <small style="display:block;color:#dc3545;margin-top:7px;font-size:10px;">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Belum lulus
                                </small>

                                @else

                                <small style="display:block;color:#8490a3;margin-top:7px;font-size:10px;">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Belum dikerjakan
                                </small>

                                @endif

                            </div>

                            <i class="fas fa-chevron-right"
                                style="font-size:11px;color:#98a2b3;margin-top:8px;"></i>

                        </div>

                    </a>

                    @endforeach

                </div>

                @endif

                {{-- SERTIFIKAT KURSUS --}}
                @php
                $requiredCourseExams = $courseExams->where('is_required', true);

                $allRequiredExamsPassed = $requiredCourseExams->isNotEmpty()
                && $requiredCourseExams->every(function ($exam) {
                $attempt = $exam->latest_attempt;

                return $attempt
                && $attempt->status === 'graded'
                && $attempt->is_passed;
                });

                $allLessonsCompleted = $totalLessons > 0
                && $completedCount >= $totalLessons;

                $certificateEligible = $allLessonsCompleted
                && $allRequiredExamsPassed;
                @endphp

                <div style="padding:18px;border-top:1px solid #edf0f5;">

                    <h6 style="font-size:14px;font-weight:800;color:#263248;margin-bottom:8px;">
                        <i class="fas fa-certificate mr-2" style="color:#4055b5;"></i>
                        Sertifikat Kursus
                    </h6>

                    @if($certificateEligible)

                    <p style="font-size:12px;color:#16834a;margin-bottom:13px;">
                        <i class="fas fa-check-circle mr-1"></i>
                        Selamat! Anda telah memenuhi persyaratan sertifikat kursus ini.
                    </p>

                    <form method="POST"
                        action="{{ route('lms.mahasiswa.my-courses.certificates.issue', $course->slug) }}">

                        @csrf

                        <button type="submit"
                            style="
                    width:100%;
                    border:0;
                    background:#4055b5;
                    color:#fff;
                    padding:12px;
                    border-radius:8px;
                    font-size:12px;
                    font-weight:700;
                    cursor:pointer;
                ">
                            <i class="fas fa-award mr-2"></i>
                            Terbitkan Sertifikat
                        </button>

                    </form>

                    @else

                    <p style="font-size:11px;color:#8490a3;margin-bottom:12px;">
                        Selesaikan seluruh materi dan lulus ujian wajib untuk memperoleh sertifikat.
                    </p>

                    <div style="font-size:11px;line-height:2;color:#667085;">

                        <div>
                            <i class="fas {{ $allLessonsCompleted ? 'fa-check-circle text-success' : 'fa-circle text-muted' }} mr-1"></i>
                            Materi: {{ $completedCount }}/{{ $totalLessons }} selesai
                        </div>

                        <div>
                            <i class="fas {{ $allRequiredExamsPassed ? 'fa-check-circle text-success' : 'fa-circle text-muted' }} mr-1"></i>
                            Ujian wajib: {{ $allRequiredExamsPassed ? 'Lulus' : 'Belum lulus seluruhnya' }}
                        </div>

                    </div>

                    @endif

                </div>


                <div class="course-progress-info">
                    <i class="fas fa-check-circle mr-1"></i>
                    {{ $completedCount }} materi selesai dari {{ $totalLessons }} materi
                </div>

            </div>

        </div>

    </div>

</div>

{{-- PDF.JS --}}
@if(isset($selectedLesson) && $selectedLesson && $selectedLesson->type === 'file' && $selectedLesson->file_path)

@php
$pdfUrl = route('lms.mahasiswa.my-courses.lesson.file', [
'slug' => $course->slug,
'lesson' => $selectedLesson->id,
]);
@endphp


<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', async function() {

        const container = document.getElementById('dcPdfPages');
        const fullscreenBtn = document.getElementById('dcPdfFullscreen');

        if (!container || typeof pdfjsLib === 'undefined') {
            return;
        }

        // Elemen pembungkus PDF sekaligus area fullscreen.
        const pdfWrapper = document.getElementById('dcPdfProtectedArea');

        if (!pdfWrapper) {
            return;
        }

        pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';



        const pdfUrl = @json($pdfUrl);

        let pdf = null;
        let renderVersion = 0;

        async function renderPDF() {

            if (!pdf) return;

            const thisRender = ++renderVersion;
            container.innerHTML = '';

            // Ambil lebar terbaru setelah ukuran layar berubah.
            const availableWidth = Math.max(300, container.clientWidth - 30);

            for (let pageNumber = 1; pageNumber <= pdf.numPages; pageNumber++) {

                if (thisRender !== renderVersion) return;

                const page = await pdf.getPage(pageNumber);
                const originalViewport = page.getViewport({
                    scale: 1
                });

                // PDF mengikuti lebar area, baik mode normal maupun fullscreen.
                const scale = Math.min(
                    1.5,
                    availableWidth / originalViewport.width
                );

                const viewport = page.getViewport({
                    scale: scale
                });
                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                const pixelRatio = window.devicePixelRatio || 1;

                canvas.width = Math.floor(viewport.width * pixelRatio);
                canvas.height = Math.floor(viewport.height * pixelRatio);

                canvas.style.width = viewport.width + 'px';
                canvas.style.height = viewport.height + 'px';
                canvas.style.maxWidth = 'none';
                canvas.style.display = 'block';
                canvas.style.margin = '0 auto 18px';

                container.appendChild(canvas);

                await page.render({
                    canvasContext: context,
                    viewport: viewport,
                    transform: pixelRatio !== 1 ? [pixelRatio, 0, 0, pixelRatio, 0, 0] : null
                }).promise;
            }
        }

        try {

            pdf = await pdfjsLib.getDocument({
                url: pdfUrl,
                withCredentials: true
            }).promise;

            await renderPDF();

            if (fullscreenBtn) {

                fullscreenBtn.addEventListener('click', async function() {

                    try {

                        if (!document.fullscreenElement) {
                            await pdfWrapper.requestFullscreen();
                        } else {
                            await document.exitFullscreen();
                        }

                    } catch (error) {
                        console.error('Fullscreen Error:', error);
                    }

                });

                document.addEventListener('fullscreenchange', async function() {

                    const isFullscreen = document.fullscreenElement === pdfWrapper;

                    fullscreenBtn.innerHTML = isFullscreen ?
                        '<i class="fas fa-compress mr-2"></i> Keluar Fullscreen' :
                        '<i class="fas fa-expand mr-2"></i> Fullscreen';

                    // Tunggu browser menerapkan ukuran fullscreen, lalu render ulang.
                    requestAnimationFrame(async function() {
                        requestAnimationFrame(async function() {
                            await renderPDF();
                        });
                    });

                });
            }

            // Jika ukuran jendela berubah, sesuaikan ulang ukuran halaman PDF.
            let resizeTimer;

            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    renderPDF();
                }, 200);
            });

        } catch (error) {

            console.error('PDF Error:', error);

            container.innerHTML = `
            <div class="dc-pdf-loading">
                <i class="fas fa-exclamation-circle mr-2"></i>
                Materi PDF gagal dimuat. Silakan muat ulang halaman.
            </div>
        `;
        }

    });
</script>

@endif

{{-- PERLINDUNGAN KONTEN ARTIKEL --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const protectedAreas = document.querySelectorAll(
            '.dc-article-protected, .dc-protected-area'
        );

        protectedAreas.forEach(function(area) {

            area.addEventListener('contextmenu', function(e) {
                e.preventDefault();
            });

            area.addEventListener('copy', function(e) {
                e.preventDefault();
            });

            area.addEventListener('cut', function(e) {
                e.preventDefault();
            });

            area.addEventListener('dragstart', function(e) {
                e.preventDefault();
            });

        });

        document.addEventListener('keydown', function(e) {

            if (!(e.ctrlKey || e.metaKey)) {
                return;
            }

            const key = e.key.toLowerCase();

            if (['s', 'p', 'u'].includes(key)) {
                e.preventDefault();
            }

        });

    });
</script>

@endsection