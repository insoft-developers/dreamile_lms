@extends('lms.frontend.master')

@section('mcontent')

<style>
    .certificate-page {
        padding: 165px 0 60px;
        min-height: 100vh;
        color: #263248;
    }

    .certificate-title {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .certificate-subtitle {
        color: #8490a3;
        font-size: 13px;
        margin-bottom: 24px;
    }

    .certificate-panel {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
    }

    .certificate-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 19px 0;
        border-bottom: 1px solid #edf0f5;
    }

    .certificate-item:first-child {
        padding-top: 0;
    }

    .certificate-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .certificate-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #eef1ff;
        color: #4055b5;
        font-size: 21px;
    }

    .certificate-info {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .certificate-info h5 {
        color: #263248;
        font-size: 14px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .certificate-meta {
        color: #8490a3;
        font-size: 11px;
        line-height: 1.8;
    }

    .certificate-number {
        color: #4055b5;
        font-weight: 700;
    }

    .certificate-download {
        flex-shrink: 0;
        display: inline-block;
        background: #4055b5;
        color: #fff !important;
        text-decoration: none !important;
        padding: 10px 15px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
    }

    .certificate-download:hover {
        background: #30449e;
    }

    .certificate-empty {
        text-align: center;
        padding: 55px 20px;
    }

    .certificate-empty-icon {
        width: 75px;
        height: 75px;
        margin: 0 auto 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #eef1ff;
        color: #4055b5;
        font-size: 30px;
    }

    .certificate-empty h5 {
        font-size: 16px;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .certificate-empty p {
        color: #8490a3;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .certificate-back {
        display: inline-block;
        color: #4055b5 !important;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
    }

    @media(max-width: 767px) {
        .certificate-page {
            padding: 110px 0 35px;
        }

        .certificate-panel {
            padding: 16px;
        }

        .certificate-item {
            align-items: flex-start;
            flex-direction: column;
        }

        .certificate-download {
            margin-left: 62px;
        }
    }

       @media (max-width: 767px) {
    .certificate-page {
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
</style>

<div class="container certificate-page">
    <div class="row">

        {{-- SIDEBAR --}}
        @include('lms.frontend.partials.sidebar')

        {{-- CONTENT --}}
        <div class="col-lg-9">

            <h3 class="certificate-title">Sertifikat Saya</h3>

            <p class="certificate-subtitle">
                Kumpulan sertifikat kelulusan kursus yang telah berhasil Anda selesaikan.
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-warning">
                    {{ session('error') }}
                </div>
            @endif

            <div class="certificate-panel">

                @forelse($certificates as $certificate)

                    <div class="certificate-item">

                        <div class="certificate-info">

                            <div class="certificate-icon">
                                <i class="fas fa-certificate"></i>
                            </div>

                            <div>
                                <h5>{{ $certificate->course_title }}</h5>

                                <div class="certificate-meta">
                                    <div>
                                        Nomor:
                                        <span class="certificate-number">
                                            {{ $certificate->certificate_number }}
                                        </span>
                                    </div>

                                    <div>
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        Diterbitkan:
                                        {{ $certificate->issued_at->translatedFormat('d F Y') }}
                                    </div>
                                </div>
                            </div>

                        </div>

                        <a href="{{ route('lms.mahasiswa.certificates.download', $certificate->id) }}"
                           class="certificate-download">
                            <i class="fas fa-file-pdf mr-1"></i>
                            Download PDF
                        </a>

                    </div>

                @empty

                    <div class="certificate-empty">

                        <div class="certificate-empty-icon">
                            <i class="fas fa-award"></i>
                        </div>

                        <h5>Belum Ada Sertifikat</h5>

                        <p>
                            Sertifikat akan tersedia setelah Anda menyelesaikan
                            seluruh materi dan lulus ujian wajib pada kursus.
                        </p>

                        <a href="{{ route('lms.mahasiswa.my-courses.index') }}"
                           class="certificate-back">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Lihat Kursus Saya
                        </a>

                    </div>

                @endforelse

            </div>

            <div class="mt-3">
                {{ $certificates->links() }}
            </div>

        </div>

    </div>
</div>

@endsection
