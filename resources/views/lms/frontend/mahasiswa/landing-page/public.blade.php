@extends('lms.frontend.master')

@section('mcontent')

@php
    $bannerUrl = $profile['banner'] ?? null;
    $photoUrl = $profile['photo'] ?? null;
    $educations = $profile['educations'] ?? collect();
    $experiences = $profile['experiences'] ?? collect();
    $skills = $profile['skills'] ?? collect();
    $certificates = $profile['certificates'] ?? collect();
    $achievements = $profile['achievements'] ?? collect();
@endphp

<style>
    .professional-page {
        background: #f5f7fb;
        color: #263248;
        padding-bottom: 60px;
        font-family: inherit;
        min-height: 100vh;
    }
    .profile-hero {
        position: relative;
        height: 340px;
        background-color: #29488f;
        background-image: linear-gradient(90deg, rgba(20,35,75,.20), rgba(20,35,75,.02)),
            url('{{ $bannerUrl ?: '' }}');
        background-size: cover;
        background-position: center;
    }
    .profile-container { max-width: 1100px; margin: auto; padding: 0 20px; }
    .profile-header-card {
        position: relative; background: #fff; border-radius: 15px;
        padding: 0 35px 30px; margin-top: -75px;
        box-shadow: 0 8px 35px rgba(30,45,80,.07); z-index: 2;
    }
    .profile-photo {
        width: 145px; height: 145px; object-fit: cover; border-radius: 50%;
        border: 6px solid #fff; margin-top: -72px; background: #eef1ff;
    }
    .profile-photo-placeholder {
        width: 145px; height: 145px; margin-top: -72px; border: 6px solid #fff;
        border-radius: 50%; background: #eef1ff; color: #4055b5;
        display: flex; align-items: center; justify-content: center; font-size: 48px;
    }
    .profile-main { display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; }
    .profile-name { font-size: 27px; font-weight: 800; margin: 12px 0 4px; color: #1e293b; }
    .profile-title { font-size: 15px; color: #64748b; margin-bottom: 10px; }
    .profile-location { font-size: 13px; color: #8490a3; }
    .profile-actions { display: flex; gap: 9px; margin-bottom: 8px; flex-wrap: wrap; }
    .profile-btn {
        padding: 10px 17px; border-radius: 8px; font-size: 12px; font-weight: 600;
        text-decoration: none !important; display: inline-block;
    }
    .profile-btn-primary { color: #fff !important; background: #4055b5; }
    .profile-btn-outline { color: #4055b5 !important; border: 1px solid #4055b5; background: #fff; }
    .profile-content { display: grid; grid-template-columns: minmax(0, 1fr) 310px; gap: 22px; margin-top: 25px; }
    .profile-section {
        background: #fff; border: 1px solid #edf0f5; border-radius: 13px;
        padding: 25px; margin-bottom: 20px;
    }
    .section-heading { font-size: 16px; font-weight: 750; margin-bottom: 20px; color: #263248; }
    .about-text { font-size: 13px; line-height: 1.9; color: #64748b; margin: 0; white-space: pre-line; }
    .timeline-item { position: relative; padding-left: 25px; padding-bottom: 25px; border-left: 2px solid #e8ecff; margin-left: 5px; }
    .timeline-item:last-child { padding-bottom: 0; border-left-color: transparent; }
    .timeline-item:before {
        content: ''; position: absolute; left: -7px; top: 3px; width: 12px; height: 12px;
        border-radius: 50%; background: #4055b5; border: 2px solid #fff; box-shadow: 0 0 0 2px #e8ecff;
    }
    .timeline-title { font-size: 14px; font-weight: 700; margin-bottom: 4px; color: #263248; }
    .timeline-subtitle { font-size: 12px; font-weight: 600; color: #4055b5; margin-bottom: 5px; }
    .timeline-period { font-size: 11px; color: #94a3b8; margin-bottom: 8px; }
    .timeline-description { font-size: 12px; line-height: 1.7; color: #64748b; margin: 0; white-space: pre-line; }
    .skill-list { display: flex; flex-wrap: wrap; gap: 8px; }
    .skill-item { background: #eef1ff; color: #4055b5; padding: 8px 12px; border-radius: 7px; font-size: 11px; font-weight: 600; }
    .certificate-item { display: flex; gap: 13px; padding: 13px 0; border-bottom: 1px solid #f0f2f6; }
    .certificate-item:last-child { border-bottom: 0; padding-bottom: 0; }
    .certificate-icon {
        width: 38px; height: 38px; min-width: 38px; display: flex; align-items: center;
        justify-content: center; background: #fff5e8; color: #dc922f; border-radius: 9px;
    }
    .certificate-name { font-size: 12px; font-weight: 700; color: #263248; margin-bottom: 4px; }
    .certificate-issuer { font-size: 11px; color: #8490a3; margin: 0; }
    .certificate-link { display: inline-block; margin-top: 6px; font-size: 11px; color: #4055b5; }
    .contact-item {
        display: flex; gap: 12px; align-items: center; padding: 11px 0;
        border-bottom: 1px solid #f0f2f6; font-size: 12px; color: #64748b; overflow-wrap: anywhere;
    }
    .contact-item:last-child { border-bottom: 0; }
    .contact-item i { width: 18px; color: #4055b5; font-size: 15px; }
    .contact-item a { color: #64748b; text-decoration: none; overflow-wrap: anywhere; }
    .empty-section { color: #94a3b8; font-size: 12px; margin: 0; }
    .profile-footer { text-align: center; padding: 35px 15px 0; font-size: 11px; color: #94a3b8; }
    @media(max-width: 767px) {
        .profile-hero { height: 220px; }
        .profile-header-card { padding: 0 20px 22px; margin-top: -55px; }
        .profile-photo, .profile-photo-placeholder { width: 110px; height: 110px; margin-top: -55px; }
        .profile-photo-placeholder { font-size: 36px; }
        .profile-main { display: block; }
        .profile-name { font-size: 22px; }
        .profile-actions { margin-top: 18px; }
        .profile-content { grid-template-columns: 1fr; }
        .profile-section { padding: 20px; }
    }
</style>

<div class="professional-page">
    {{-- BANNER PROFIL --}}
    <div class="profile-hero"></div>

    <div class="profile-container">
        {{-- HEADER PROFIL --}}
        <div class="profile-header-card">
            <div class="profile-main">
                <div>
                    @if($photoUrl)
                        <img src="{{ $photoUrl }}" alt="Foto {{ $profile['name'] ?? 'Mahasiswa' }}" class="profile-photo">
                    @else
                        <div class="profile-photo-placeholder"><i class="fas fa-user"></i></div>
                    @endif

                    <h1 class="profile-name">{{ $profile['name'] ?? '-' }}</h1>
                    @if(!empty($profile['title']))
                        <div class="profile-title">{{ $profile['title'] }}</div>
                    @endif
                    @if(!empty($profile['location']))
                        <div class="profile-location"><i class="fas fa-map-marker-alt mr-1"></i>{{ $profile['location'] }}</div>
                    @endif
                </div>

                <div class="profile-actions">
                    @if(!empty($profile['email']))
                        <a href="mailto:{{ $profile['email'] }}" class="profile-btn profile-btn-primary">
                            <i class="fas fa-envelope mr-1"></i> Hubungi Saya
                        </a>
                    @endif
                    <a href="#pengalaman" class="profile-btn profile-btn-outline">Lihat Pengalaman</a>
                </div>
            </div>
        </div>

        <div class="profile-content">
            <div>
                {{-- TENTANG SAYA --}}
                @if(!empty($profile['bio']))
                    <section class="profile-section">
                        <h3 class="section-heading">Tentang Saya</h3>
                        <p class="about-text">{{ $profile['bio'] }}</p>
                    </section>
                @endif

                {{-- PENDIDIKAN --}}
                @if($educations->isNotEmpty())
                    <section class="profile-section">
                        <h3 class="section-heading"><i class="fas fa-graduation-cap mr-2"></i>Riwayat Pendidikan</h3>
                        @foreach($educations as $education)
                            <div class="timeline-item">
                                <h4 class="timeline-title">{{ $education->institution }}</h4>
                                <div class="timeline-subtitle">
                                    {{ $education->education_level }}
                                    @if($education->major) · {{ $education->major }} @endif
                                    @if($education->city) · {{ $education->city }} @endif
                                </div>
                                <div class="timeline-period">
                                    {{ $education->start_year ?? '-' }} – {{ $education->end_year ?: 'Sekarang' }}
                                </div>
                                @if($education->description)
                                    <p class="timeline-description">{{ $education->description }}</p>
                                @endif
                            </div>
                        @endforeach
                    </section>
                @endif

                {{-- PENGALAMAN KERJA --}}
                @if($experiences->isNotEmpty())
                    <section class="profile-section" id="pengalaman">
                        <h3 class="section-heading"><i class="fas fa-briefcase mr-2"></i>Pengalaman Kerja</h3>
                        @foreach($experiences as $experience)
                            <div class="timeline-item">
                                <h4 class="timeline-title">{{ $experience->position }}</h4>
                                <div class="timeline-subtitle">{{ $experience->company }}</div>
                                <div class="timeline-period">
                                    @if($experience->start_date){{ \Carbon\Carbon::parse($experience->start_date)->format('M Y') }}@endif
                                    –
                                    @if($experience->is_current)Sekarang
                                    @elseif($experience->end_date){{ \Carbon\Carbon::parse($experience->end_date)->format('M Y') }}
                                    @else-@endif
                                    @if($experience->location) · {{ $experience->location }} @endif
                                    @if($experience->employment_type) · {{ $experience->employment_type }} @endif
                                </div>
                                @if($experience->description)
                                    <p class="timeline-description">{{ $experience->description }}</p>
                                @endif
                            </div>
                        @endforeach
                    </section>
                @endif

                {{-- KEAHLIAN --}}
                @if($skills->isNotEmpty())
                    <section class="profile-section">
                        <h3 class="section-heading"><i class="fas fa-lightbulb mr-2"></i>Keahlian</h3>
                        <div class="skill-list">
                            @foreach($skills as $skill)
                                <span class="skill-item">
                                    {{ $skill->skill_name }}
                                    @if($skill->proficiency) · {{ $skill->proficiency }} @endif
                                </span>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- SERTIFIKASI --}}
                @if($certificates->isNotEmpty())
                    <section class="profile-section">
                        <h3 class="section-heading"><i class="fas fa-certificate mr-2"></i>Sertifikasi dan Pelatihan</h3>
                        @foreach($certificates as $certificate)
                            <div class="certificate-item">
                                <div class="certificate-icon"><i class="fas fa-award"></i></div>
                                <div>
                                    <div class="certificate-name">{{ $certificate->certificate_name }}</div>
                                    <p class="certificate-issuer">
                                        {{ $certificate->issuer ?: 'Penerbit tidak dicantumkan' }}
                                        @if($certificate->issue_date) · {{ \Carbon\Carbon::parse($certificate->issue_date)->format('Y') }} @endif
                                    </p>
                                    @if($certificate->credential_url)
                                        <a href="{{ $certificate->credential_url }}" target="_blank" rel="noopener" class="certificate-link">Lihat kredensial</a>
                                    @elseif($certificate->file_path)
                                        <a href="{{ asset('storage/' . $certificate->file_path) }}" target="_blank" rel="noopener" class="certificate-link">Lihat sertifikat</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </section>
                @endif

                {{-- PRESTASI --}}
                @if($achievements->isNotEmpty())
                    <section class="profile-section">
                        <h3 class="section-heading"><i class="fas fa-trophy mr-2"></i>Prestasi</h3>
                        @foreach($achievements as $achievement)
                            <div class="certificate-item">
                                <div class="certificate-icon"><i class="fas fa-medal"></i></div>
                                <div>
                                    <div class="certificate-name">{{ $achievement->achievement_name }}</div>
                                    <p class="certificate-issuer">
                                        {{ $achievement->organizer ?: 'Penyelenggara tidak dicantumkan' }}
                                        @if($achievement->achievement_date) · {{ \Carbon\Carbon::parse($achievement->achievement_date)->format('d M Y') }} @endif
                                        @if($achievement->level) · {{ $achievement->level }} @endif
                                    </p>
                                    @if($achievement->description)
                                        <p class="timeline-description mt-2">{{ $achievement->description }}</p>
                                    @endif
                                    @if($achievement->file_path)
                                        <a href="{{ asset('storage/' . $achievement->file_path) }}" target="_blank" rel="noopener" class="certificate-link">Lihat bukti prestasi</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </section>
                @endif
            </div>

            {{-- SIDEBAR KONTAK --}}
            <div>
                <section class="profile-section">
                    <h3 class="section-heading">Informasi Kontak</h3>
                    @if(!empty($profile['email']))
                        <div class="contact-item"><i class="fas fa-envelope"></i><a href="mailto:{{ $profile['email'] }}">{{ $profile['email'] }}</a></div>
                    @endif
                    @if(!empty($profile['phone']))
                        <div class="contact-item"><i class="fas fa-phone"></i><a href="tel:{{ $profile['phone'] }}">{{ $profile['phone'] }}</a></div>
                    @endif
                    @if(!empty($profile['website']))
                        <div class="contact-item"><i class="fas fa-globe"></i><a href="{{ \Illuminate\Support\Str::startsWith($profile['website'], ['http://', 'https://']) ? $profile['website'] : 'https://' . $profile['website'] }}" target="_blank" rel="noopener">{{ $profile['website'] }}</a></div>
                    @endif
                    @if(!empty($profile['linkedin']))
                        <div class="contact-item"><i class="fab fa-linkedin"></i><a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener">LinkedIn</a></div>
                    @endif
                    @if(!empty($profile['instagram']))
                        <div class="contact-item"><i class="fab fa-instagram"></i><a href="{{ $profile['instagram'] }}" target="_blank" rel="noopener">Instagram</a></div>
                    @endif
                    @if(empty($profile['email']) && empty($profile['phone']) && empty($profile['website']) && empty($profile['linkedin']) && empty($profile['instagram']))
                        <p class="empty-section">Informasi kontak belum ditambahkan.</p>
                    @endif
                </section>

                <section class="profile-section">
                    <h3 class="section-heading">Profil Profesional</h3>
                    <p class="about-text">Dreamile Circle</p>
                    <p class="about-text mt-2"><i class="fas fa-check-circle text-success mr-1"></i> Profil profesional mahasiswa</p>
                </section>
            </div>
        </div>

        <div class="profile-footer">
            Profil Profesional {{ $profile['name'] ?? '' }} | Dreamile Circle
        </div>
    </div>
</div>

@endsection
