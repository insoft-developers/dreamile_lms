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
        padding: 22px 16px;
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

    .landing-status {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 20px;
        border: 1px solid var(--dc-border);
        border-radius: 12px;
        margin-bottom: 25px;
        background: #fff;
    }

    .landing-status-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        width: 100%;
        color: inherit;
        text-decoration: none !important;
    }

    .landing-status-link:hover {
        color: inherit;
    }

    .landing-status-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .landing-status-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 0;
        border-radius: 7px;
        padding: 9px 13px;
        background: var(--dc-primary);
        color: #fff;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
    }

    .landing-status-button:hover {
        background: #33479f;
        color: #fff;
    }

    .landing-status-button.unpublish {
        background: #fff0f0;
        color: #c03945;
    }

    .landing-status-button.unpublish:hover {
        background: #ffe2e2;
        color: #a92e39;
    }

    .landing-status-badge.published {
        background: #e8f7ee;
        color: #21834b;
    }

    .landing-status h5 {
        font-size: 15px;
        font-weight: 700;
        color: var(--dc-text);
        margin-bottom: 5px;
    }

    .landing-status p {
        font-size: 12px;
        color: var(--dc-muted);
        margin-bottom: 0;
    }

    .landing-status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background: #fff4e5;
        color: #c17b16;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .landing-section-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--dc-text);
        margin-bottom: 5px;
    }

    .landing-section-subtitle {
        font-size: 12px;
        color: var(--dc-muted);
        margin-bottom: 18px;
    }

    .landing-module-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .landing-module-card {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 17px 15px;
        border: 1px solid var(--dc-border);
        border-radius: 12px;
        text-decoration: none !important;
        background: #fff;
        transition: all .2s ease;
        min-height: 105px;
    }

    .landing-module-card:hover {
        border-color: var(--dc-primary);
        box-shadow: 0 6px 20px rgba(64, 85, 181, .09);
        transform: translateY(-2px);
    }

    .landing-module-icon {
        width: 43px;
        height: 43px;
        min-width: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: var(--dc-primary-light);
        color: var(--dc-primary);
        font-size: 18px;
    }

    .landing-module-info h6 {
        font-size: 13px;
        font-weight: 700;
        color: var(--dc-text);
        margin: 2px 0 5px;
    }

    .landing-module-info p {
        font-size: 11px;
        line-height: 1.5;
        color: var(--dc-muted);
        margin: 0;
    }

    .landing-info {
        display: flex;
        gap: 12px;
        padding: 15px;
        margin-top: 22px;
        border-radius: 10px;
        background: #f5f7ff;
        border: 1px solid #e8ecff;
    }

    .landing-info i {
        color: var(--dc-primary);
        font-size: 17px;
        margin-top: 2px;
    }

    .landing-info p {
        color: #58647d;
        font-size: 12px;
        line-height: 1.6;
        margin: 0;
    }

    @media (max-width: 991px) {
        .landing-module-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .student-dashboard {
            padding: 110px 20px 35px;
        }
    }

    @media (max-width: 575px) {
        .landing-module-grid {
            grid-template-columns: 1fr;
        }

        .landing-status {
            align-items: flex-start;
            flex-direction: column;
        }

        .landing-status-link {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="container student-dashboard">
    <div class="row">

        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">

            <div class="student-content-card">

                <h4 class="student-page-title">
                    Landing Page Profesional
                </h4>

                <p class="student-page-subtitle">
                    Kelola profil profesional Anda dan tampilkan perjalanan pendidikan,
                    pengalaman, serta pencapaian dalam satu halaman.
                </p>

                {{-- STATUS DAN PUBLIKASI PROFIL --}}
                <div class="landing-status">
                    @if($profile && $profile->is_published)
                        <a href="{{ route('lms.public-profile', $profile->slug) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="landing-status-link"
                           title="Buka profil publik di tab baru">
                            <div>
                                <h5>Profil Profesional Saya</h5>
                                <p>Profil Anda sudah dapat dilihat oleh publik. Klik untuk membuka halaman profil.</p>
                            </div>

                            <span class="landing-status-badge published">
                                <i class="fas fa-check-circle mr-1"></i>
                                Sudah Dipublikasikan
                            </span>
                        </a>
                    @else
                        <div style="width:100%;">
                            <div class="landing-status-link">
                                <div>
                                    <h5>Profil Profesional Saya</h5>
                                    <p>Lengkapi informasi profil Anda, lalu publikasikan agar dapat dilihat oleh publik.</p>
                                </div>

                                <span class="landing-status-badge">
                                    <i class="fas fa-eye-slash mr-1"></i>
                                    Belum Dipublikasikan
                                </span>
                            </div>

                            @if($profile)
                                <div class="landing-status-actions mt-3">
                                    <form action="{{ route('lms.mahasiswa.landing-page.publish') }}"
                                          method="POST"
                                          onsubmit="return confirm('Publikasikan profil Anda sekarang? Profil akan dapat diakses oleh siapa saja yang memiliki tautannya.')">
                                        @csrf
                                        <button type="submit" class="landing-status-button">
                                            <i class="fas fa-globe"></i>
                                            Publikasikan Profil
                                        </button>
                                    </form>
                                </div>
                            @else
                                <p class="mt-3 mb-0" style="font-size:11px;color:#c17b16;">
                                    Silakan lengkapi biodata terlebih dahulu agar profil dapat dibuat dan dipublikasikan.
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- DAFTAR MODUL --}}
                <h5 class="landing-section-title">
                    Pengaturan Profil
                </h5>

                <p class="landing-section-subtitle">
                    Pilih bagian yang ingin Anda lengkapi atau perbarui.
                </p>

                <div class="landing-module-grid">

                    {{-- BIODATA --}}
                    <a href="{{ route('lms.mahasiswa.landing-page.biodata') }}" class="landing-module-card">
                        <div class="landing-module-icon">
                            <i class="fas fa-user"></i>
                        </div>

                        <div class="landing-module-info">
                            <h6>Biodata</h6>
                            <p>
                                Informasi pribadi, foto profil, tempat tanggal lahir,
                                dan deskripsi diri.
                            </p>
                        </div>
                    </a>

                    {{-- BANNER PROFIL --}}
                    <a href="{{ route('lms.mahasiswa.landing-page.banner') }}" class="landing-module-card">
                        <div class="landing-module-icon">
                            <i class="fas fa-image"></i>
                        </div>

                        <div class="landing-module-info">
                            <h6>Banner Profil</h6>
                            <p>
                                Tambahkan gambar banner untuk mempercantik
                                halaman profil profesional Anda.
                            </p>
                        </div>
                    </a>

                    {{-- PENDIDIKAN --}}
                    <a href="{{ route('lms.mahasiswa.landing-page.education') }}" class="landing-module-card">
                        <div class="landing-module-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>

                        <div class="landing-module-info">
                            <h6>Riwayat Pendidikan</h6>
                            <p>
                                Tambahkan riwayat pendidikan mulai dari SD
                                hingga pendidikan terakhir.
                            </p>
                        </div>
                    </a>

                    {{-- PENGALAMAN KERJA --}}
                    <a href="{{ route('lms.mahasiswa.landing-page.experience') }}" class="landing-module-card">
                        <div class="landing-module-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>

                        <div class="landing-module-info">
                            <h6>Pengalaman Kerja</h6>
                            <p>
                                Tampilkan pengalaman pekerjaan, jabatan,
                                perusahaan, dan periode kerja.
                            </p>
                        </div>
                    </a>

                    {{-- KEAHLIAN --}}
                    <a href="{{ route('lms.mahasiswa.landing-page.skill') }}" class="landing-module-card">
                        <div class="landing-module-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>

                        <div class="landing-module-info">
                            <h6>Keahlian</h6>
                            <p>
                                Cantumkan kemampuan dan kompetensi
                                yang Anda miliki.
                            </p>
                        </div>
                    </a>

                    {{-- SERTIFIKASI --}}
                    <a href="{{ route('lms.mahasiswa.landing-page.certificate') }}" class="landing-module-card">
                        <div class="landing-module-icon">
                            <i class="fas fa-certificate"></i>
                        </div>

                        <div class="landing-module-info">
                            <h6>Sertifikasi</h6>
                            <p>
                                Tampilkan sertifikat pelatihan, kursus,
                                dan kompetensi profesional.
                            </p>
                        </div>
                    </a>

                    {{-- PRESTASI --}}
                    <a href="{{ route('lms.mahasiswa.landing-page.achievement') }}" class="landing-module-card">
                        <div class="landing-module-icon">
                            <i class="fas fa-trophy"></i>
                        </div>

                        <div class="landing-module-info">
                            <h6>Prestasi</h6>
                            <p>
                                Dokumentasikan penghargaan dan pencapaian
                                akademik maupun non-akademik.
                            </p>
                        </div>
                    </a>

                </div>

                <div class="landing-info">
                    <i class="fas fa-info-circle"></i>

                    <p>
                        <strong>Informasi:</strong>
                        Profil profesional ini dapat terus diperbarui,
                        termasuk setelah Anda menyelesaikan pendidikan
                        di Dreamile Circle.
                    </p>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection