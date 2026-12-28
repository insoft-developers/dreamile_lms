
@extends('lms.frontend.master')

@section('mcontent')

@php
    // DATA DUMMY PROFIL
    $profile = [
        'name' => 'Budi Santoso',
        'title' => 'Digital Marketing Specialist',
        'location' => 'Medan, Sumatera Utara',
        'email' => 'budi.santoso@email.com',
        'phone' => '+62 812 3456 7890',
        'website' => 'www.budisantoso.com',
        'bio' => 'Saya adalah seorang profesional di bidang digital marketing dengan pengalaman lebih dari 5 tahun dalam mengembangkan strategi pemasaran digital, mengelola kampanye online, serta meningkatkan pertumbuhan bisnis melalui pendekatan berbasis data.',
        'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=500',
        'banner' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1600',
        'linkedin' => 'https://linkedin.com',
        'instagram' => 'https://instagram.com',
    ];

    $educations = [
        [
            'school' => 'Universitas Sumatera Utara',
            'degree' => 'S1 Manajemen',
            'period' => '2015 - 2019',
            'description' => 'Fokus pada manajemen pemasaran dan strategi bisnis.'
        ],
        [
            'school' => 'SMA Negeri 1 Medan',
            'degree' => 'Sekolah Menengah Atas',
            'period' => '2012 - 2015',
            'description' => 'Jurusan Ilmu Pengetahuan Sosial.'
        ],
    ];

    $experiences = [
        [
            'company' => 'PT Digital Nusantara',
            'position' => 'Digital Marketing Manager',
            'period' => '2022 - Sekarang',
            'location' => 'Medan',
            'description' => 'Memimpin strategi pemasaran digital, mengelola kampanye iklan, serta melakukan analisis performa pemasaran.'
        ],
        [
            'company' => 'PT Media Kreatif Indonesia',
            'position' => 'Digital Marketing Specialist',
            'period' => '2019 - 2022',
            'location' => 'Medan',
            'description' => 'Mengelola media sosial, SEO, Google Ads, dan pengembangan konten pemasaran.'
        ],
    ];

    $skills = [
        'Digital Marketing',
        'SEO',
        'Google Ads',
        'Social Media Management',
        'Content Strategy',
        'Data Analysis',
        'Project Management',
        'Communication',
    ];

    $certificates = [
        [
            'name' => 'Google Digital Marketing Certificate',
            'issuer' => 'Google',
            'year' => '2024',
        ],
        [
            'name' => 'Meta Social Media Marketing',
            'issuer' => 'Meta',
            'year' => '2023',
        ],
        [
            'name' => 'Professional SEO Training',
            'issuer' => 'Digital Academy',
            'year' => '2022',
        ],
    ];

    $achievements = [
        [
            'name' => 'Best Digital Marketing Campaign',
            'issuer' => 'Indonesia Digital Award',
            'year' => '2024',
        ],
        [
            'name' => 'Top 10 Marketing Innovation',
            'issuer' => 'National Business Competition',
            'year' => '2023',
        ],
    ];
@endphp

<style>
    .professional-page {
        background: #f5f7fb;
        color: #263248;
        padding-bottom: 60px;
        font-family: inherit;
    }

    .profile-hero {
        position: relative;
        height: 340px;
        background-image:
            linear-gradient(90deg, rgba(20,35,75,.25), rgba(20,35,75,.05)),
            url('{{ $profile['banner'] }}');
        background-size: cover;
        background-position: center;
    }

    .profile-container {
        max-width: 1100px;
        margin: auto;
        padding: 0 20px;
    }

    .profile-header-card {
        position: relative;
        background: #fff;
        border-radius: 15px;
        padding: 0 35px 30px;
        margin-top: -75px;
        box-shadow: 0 8px 35px rgba(30,45,80,.07);
        z-index: 2;
    }

    .profile-photo {
        width: 145px;
        height: 145px;
        object-fit: cover;
        border-radius: 50%;
        border: 6px solid #fff;
        margin-top: -72px;
        background: #fff;
    }

    .profile-main {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
    }

    .profile-name {
        font-size: 27px;
        font-weight: 800;
        margin: 12px 0 4px;
        color: #1e293b;
    }

    .profile-title {
        font-size: 15px;
        color: #64748b;
        margin-bottom: 10px;
    }

    .profile-location {
        font-size: 13px;
        color: #8490a3;
    }

    .profile-actions {
        display: flex;
        gap: 9px;
        margin-bottom: 8px;
        flex-wrap: wrap;
    }

    .profile-btn {
        padding: 10px 17px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        display: inline-block;
    }

    .profile-btn-primary {
        color: #fff !important;
        background: #4055b5;
    }

    .profile-btn-outline {
        color: #4055b5 !important;
        border: 1px solid #4055b5;
        background: #fff;
    }

    .profile-content {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 22px;
        margin-top: 25px;
    }

    .profile-section {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 25px;
        margin-bottom: 20px;
    }

    .section-heading {
        font-size: 16px;
        font-weight: 750;
        margin-bottom: 20px;
        color: #263248;
    }

    .about-text {
        font-size: 13px;
        line-height: 1.9;
        color: #64748b;
        margin: 0;
    }

    .timeline-item {
        position: relative;
        padding-left: 25px;
        padding-bottom: 25px;
        border-left: 2px solid #e8ecff;
        margin-left: 5px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
        border-left-color: transparent;
    }

    .timeline-item:before {
        content: '';
        position: absolute;
        left: -7px;
        top: 3px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #4055b5;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #e8ecff;
    }

    .timeline-title {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
        color: #263248;
    }

    .timeline-subtitle {
        font-size: 12px;
        font-weight: 600;
        color: #4055b5;
        margin-bottom: 5px;
    }

    .timeline-period {
        font-size: 11px;
        color: #94a3b8;
        margin-bottom: 8px;
    }

    .timeline-description {
        font-size: 12px;
        line-height: 1.7;
        color: #64748b;
        margin: 0;
    }

    .skill-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .skill-item {
        background: #eef1ff;
        color: #4055b5;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
    }

    .certificate-item {
        display: flex;
        gap: 13px;
        padding: 13px 0;
        border-bottom: 1px solid #f0f2f6;
    }

    .certificate-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .certificate-icon {
        width: 38px;
        height: 38px;
        min-width: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff5e8;
        color: #dc922f;
        border-radius: 9px;
    }

    .certificate-name {
        font-size: 12px;
        font-weight: 700;
        color: #263248;
        margin-bottom: 4px;
    }

    .certificate-issuer {
        font-size: 11px;
        color: #8490a3;
        margin: 0;
    }

    .contact-item {
        display: flex;
        gap: 12px;
        align-items: center;
        padding: 11px 0;
        border-bottom: 1px solid #f0f2f6;
        font-size: 12px;
        color: #64748b;
        overflow-wrap: anywhere;
    }

    .contact-item:last-child {
        border-bottom: 0;
    }

    .contact-item i {
        width: 18px;
        color: #4055b5;
        font-size: 15px;
    }

    .profile-footer {
        text-align: center;
        padding: 35px 15px 0;
        font-size: 11px;
        color: #94a3b8;
    }

    @media(max-width: 767px) {
        .profile-hero {
            height: 220px;
        }

        .profile-header-card {
            padding: 0 20px 22px;
            margin-top: -55px;
        }

        .profile-photo {
            width: 110px;
            height: 110px;
            margin-top: -55px;
        }

        .profile-main {
            display: block;
        }

        .profile-name {
            font-size: 22px;
        }

        .profile-actions {
            margin-top: 18px;
        }

        .profile-content {
            grid-template-columns: 1fr;
        }

        .profile-section {
            padding: 20px;
        }
    }
</style>

<div class="professional-page">

    {{-- BANNER --}}
    <div class="profile-hero"></div>

    <div class="profile-container">

        {{-- HEADER PROFIL --}}
        <div class="profile-header-card">

            <div class="profile-main">

                <div>
                    <img src="{{ $profile['photo'] }}"
                         alt="Foto {{ $profile['name'] }}"
                         class="profile-photo">

                    <h1 class="profile-name">
                        {{ $profile['name'] }}
                    </h1>

                    <div class="profile-title">
                        {{ $profile['title'] }}
                    </div>

                    <div class="profile-location">
                        <i class="fas fa-map-marker-alt mr-1"></i>
                        {{ $profile['location'] }}
                    </div>
                </div>

                <div class="profile-actions">
                    <a href="mailto:{{ $profile['email'] }}"
                       class="profile-btn profile-btn-primary">
                        <i class="fas fa-envelope mr-1"></i>
                        Hubungi Saya
                    </a>

                    <a href="#pengalaman"
                       class="profile-btn profile-btn-outline">
                        Lihat Pengalaman
                    </a>
                </div>

            </div>

        </div>

        {{-- KONTEN PROFIL --}}
        <div class="profile-content">

            <div>

                {{-- TENTANG SAYA --}}
                <section class="profile-section">
                    <h3 class="section-heading">Tentang Saya</h3>
                    <p class="about-text">
                        {{ $profile['bio'] }}
                    </p>
                </section>

                {{-- PENDIDIKAN --}}
                <section class="profile-section">
                    <h3 class="section-heading">
                        <i class="fas fa-graduation-cap mr-2"></i>
                        Riwayat Pendidikan
                    </h3>

                    @foreach($educations as $education)
                        <div class="timeline-item">
                            <h4 class="timeline-title">
                                {{ $education['school'] }}
                            </h4>
                            <div class="timeline-subtitle">
                                {{ $education['degree'] }}
                            </div>
                            <div class="timeline-period">
                                {{ $education['period'] }}
                            </div>
                            <p class="timeline-description">
                                {{ $education['description'] }}
                            </p>
                        </div>
                    @endforeach
                </section>

                {{-- PENGALAMAN KERJA --}}
                <section class="profile-section" id="pengalaman">
                    <h3 class="section-heading">
                        <i class="fas fa-briefcase mr-2"></i>
                        Pengalaman Kerja
                    </h3>

                    @foreach($experiences as $experience)
                        <div class="timeline-item">
                            <h4 class="timeline-title">
                                {{ $experience['position'] }}
                            </h4>
                            <div class="timeline-subtitle">
                                {{ $experience['company'] }}
                            </div>
                            <div class="timeline-period">
                                {{ $experience['period'] }} |
                                {{ $experience['location'] }}
                            </div>
                            <p class="timeline-description">
                                {{ $experience['description'] }}
                            </p>
                        </div>
                    @endforeach
                </section>

                {{-- KEAHLIAN --}}
                <section class="profile-section">
                    <h3 class="section-heading">
                        <i class="fas fa-lightbulb mr-2"></i>
                        Keahlian
                    </h3>

                    <div class="skill-list">
                        @foreach($skills as $skill)
                            <span class="skill-item">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>
                </section>

                {{-- SERTIFIKASI --}}
                <section class="profile-section">
                    <h3 class="section-heading">
                        <i class="fas fa-certificate mr-2"></i>
                        Sertifikasi dan Pelatihan
                    </h3>

                    @foreach($certificates as $certificate)
                        <div class="certificate-item">
                            <div class="certificate-icon">
                                <i class="fas fa-award"></i>
                            </div>
                            <div>
                                <div class="certificate-name">
                                    {{ $certificate['name'] }}
                                </div>
                                <p class="certificate-issuer">
                                    {{ $certificate['issuer'] }} |
                                    {{ $certificate['year'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </section>

                {{-- PRESTASI --}}
                <section class="profile-section">
                    <h3 class="section-heading">
                        <i class="fas fa-trophy mr-2"></i>
                        Prestasi
                    </h3>

                    @foreach($achievements as $achievement)
                        <div class="certificate-item">
                            <div class="certificate-icon">
                                <i class="fas fa-medal"></i>
                            </div>
                            <div>
                                <div class="certificate-name">
                                    {{ $achievement['name'] }}
                                </div>
                                <p class="certificate-issuer">
                                    {{ $achievement['issuer'] }} |
                                    {{ $achievement['year'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </section>

            </div>

            {{-- SIDEBAR KONTAK --}}
            <div>

                <section class="profile-section">
                    <h3 class="section-heading">Informasi Kontak</h3>

                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        {{ $profile['email'] }}
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        {{ $profile['phone'] }}
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-globe"></i>
                        {{ $profile['website'] }}
                    </div>

                    <div class="contact-item">
                        <i class="fab fa-linkedin"></i>
                        LinkedIn
                    </div>

                    <div class="contact-item">
                        <i class="fab fa-instagram"></i>
                        Instagram
                    </div>
                </section>

                <section class="profile-section">
                    <h3 class="section-heading">Profil Profesional</h3>

                    <p class="about-text">
                        Alumni Dreamile Circle
                    </p>

                    <p class="about-text mt-2">
                        <i class="fas fa-check-circle text-success mr-1"></i>
                        Profil profesional
                    </p>
                </section>

            </div>

        </div>

        <div class="profile-footer">
            Profil Profesional {{ $profile['name'] }} |
            Dreamile Circle
        </div>

    </div>
</div>

@endsection
