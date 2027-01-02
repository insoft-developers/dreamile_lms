@extends('crm.master')

@section('content')

@php
$customer = $account->customer;
$profile = $account->publicProfile;
@endphp

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
        box-sizing: border-box;
    }

    .lms-page-title {
        font-size: 23px;
        font-weight: 700;
        color: #253047;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .035);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .detail-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .detail-section-title {
        font-size: 15px;
        font-weight: 700;
        color: #253047;
        margin: 0;
    }

    .detail-body {
        padding: 22px;
    }

    .detail-label {
        color: #8993a4;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .detail-value {
        color: #253047;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .detail-avatar {
        width: 85px;
        height: 85px;
        border-radius: 50%;
        object-fit: cover;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eef0ff;
        color: #5965e9;
        font-size: 30px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .detail-item {
        padding: 16px;
        border: 1px solid #edf0f5;
        border-radius: 10px;
        margin-bottom: 12px;
        background: #fff;
    }

    .detail-item:last-child {
        margin-bottom: 0;
    }

    .detail-item h6 {
        font-size: 14px;
        font-weight: 700;
        color: #253047;
        margin-bottom: 5px;
    }

    .detail-item p {
        font-size: 13px;
        color: #68758a;
        margin-bottom: 5px;
        white-space: pre-line;
    }

    .detail-muted {
        color: #8993a4;
        font-size: 12px;
    }

    .detail-empty {
        padding: 25px;
        text-align: center;
        color: #929caf;
        font-size: 13px;
        background: #fafbfe;
        border-radius: 8px;
    }

    .detail-badge {
        font-size: 11px;
        padding: 5px 9px;
        border-radius: 20px;
        display: inline-block;
    }

    .detail-divider {
        border-top: 1px solid #edf0f5;
        margin: 22px 0;
    }

    .detail-skill {
        display: inline-block;
        padding: 8px 12px;
        margin: 0 7px 8px 0;
        background: #f0f3ff;
        color: #4055b5;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    @media(max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 20px 15px;
        }
    }
</style>

<div class="lms-content">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="lms-page-title mb-1">Detail Mahasiswa</h4>
            <p class="text-muted mb-0">
                Informasi lengkap mahasiswa dan profil profesional
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('lms.admin.mahasiswa.detail.pdf', $account->id) }}"
                class="btn btn-primary"
                target="_blank">
                <i class="ri-file-pdf-line me-1"></i>
                Cetak PDF
            </a>

            <a href="{{ route('lms.admin.mahasiswa.index') }}"
                class="btn btn-light">
                <i class="ri-arrow-left-line me-1"></i>
                Kembali
            </a>

        </div>
    </div>

    {{-- HEADER IDENTITAS --}}
    <div class="detail-card">
        <div class="detail-body">

            <div class="d-flex align-items-center gap-3 flex-wrap">

                @if($customer?->photo)
                <img src="{{ asset('storage/' . $customer->photo) }}"
                    class="detail-avatar"
                    alt="Foto Mahasiswa">
                @else
                <div class="detail-avatar">
                    {{ strtoupper(substr($account->display_name, 0, 1)) }}
                </div>
                @endif

                <div>
                    <h5 class="fw-bold mb-1">
                        {{ $account->display_name }}
                    </h5>

                    <div class="text-muted small">
                        {{ $customer?->major ?? '-' }}
                        @if($customer?->class)
                        · {{ $customer->class }}
                        @endif
                    </div>

                    <div class="mt-2">
                        @if($account->is_active)
                        <span class="badge bg-success">Akun Aktif</span>
                        @else
                        <span class="badge bg-danger">Akun Nonaktif</span>
                        @endif

                        @if($profile?->is_published)
                        <span class="badge bg-primary">Profil Dipublikasikan</span>
                        @else
                        <span class="badge bg-secondary">Profil Belum Dipublikasikan</span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- DATA CUSTOMER --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <h6 class="detail-section-title">
                <i class="ri-user-line me-1"></i>
                Data Identitas Mahasiswa
            </h6>
        </div>

        <div class="detail-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <div class="detail-label">Nama Lengkap</div>
                    <div class="detail-value">{{ $customer?->fullname ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Email Customer</div>
                    <div class="detail-value">{{ $customer?->email ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Nomor Telepon</div>
                    <div class="detail-value">{{ $customer?->phone_number ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Jenis Kelamin</div>
                    <div class="detail-value">{{ $customer?->gender ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Tempat Lahir</div>
                    <div class="detail-value">{{ $customer?->tempat_lahir ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Tanggal Lahir</div>
                    <div class="detail-value">
                        {{ $customer?->tanggal_lahir
                            ? \Carbon\Carbon::parse($customer->tanggal_lahir)->format('d F Y')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Asal Sekolah</div>
                    <div class="detail-value">{{ $customer?->school_from ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Kelas</div>
                    <div class="detail-value">{{ $customer?->class ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Jurusan</div>
                    <div class="detail-value">{{ $customer?->major ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Tanggal Terdaftar</div>
                    <div class="detail-value">
                        {{ $customer?->created_at
                            ? \Carbon\Carbon::parse($customer->created_at)->format('d F Y')
                            : '-' }}
                    </div>
                </div>

            </div>

            <div class="detail-divider"></div>

            <h6 class="fw-bold mb-3">Alamat Mahasiswa</h6>

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="detail-label">Alamat Lengkap</div>
                    <div class="detail-value">{{ $customer?->full_address ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">RT / RW</div>
                    <div class="detail-value">
                        {{ $customer?->rt ?? '-' }} / {{ $customer?->rw ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Desa / Kelurahan</div>
                    <div class="detail-value">{{ $customer?->village_name ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Kecamatan</div>
                    <div class="detail-value">{{ $customer?->district_name ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Kabupaten / Kota</div>
                    <div class="detail-value">{{ $customer?->regency_name ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Provinsi</div>
                    <div class="detail-value">{{ $customer?->province_name ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Kode Pos</div>
                    <div class="detail-value">{{ $customer?->kode_pos ?? '-' }}</div>
                </div>

            </div>

            <div class="detail-divider"></div>

            <h6 class="fw-bold mb-3">Data Orang Tua</h6>

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="detail-label">Nama Ayah</div>
                    <div class="detail-value">{{ $customer?->nama_ayah ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Tempat / Tanggal Lahir Ayah</div>
                    <div class="detail-value">
                        {{ $customer?->tempat_lahir_ayah ?? '-' }}
                        @if($customer?->tanggal_lahir_ayah)
                        , {{ \Carbon\Carbon::parse($customer->tanggal_lahir_ayah)->format('d/m/Y') }}
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Nama Ibu</div>
                    <div class="detail-value">{{ $customer?->nama_ibu ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Tempat / Tanggal Lahir Ibu</div>
                    <div class="detail-value">
                        {{ $customer?->tempat_lahir_ibu ?? '-' }}
                        @if($customer?->tanggal_lahir_ibu)
                        , {{ \Carbon\Carbon::parse($customer->tanggal_lahir_ibu)->format('d/m/Y') }}
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- AKUN LMS --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <h6 class="detail-section-title">
                <i class="ri-shield-user-line me-1"></i>
                Informasi Akun LMS
            </h6>
        </div>

        <div class="detail-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <div class="detail-label">Email Login</div>
                    <div class="detail-value">{{ $account->email }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Status Akun</div>
                    <div class="detail-value">
                        {{ $account->is_active ? 'Aktif' : 'Nonaktif' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Login Terakhir</div>
                    <div class="detail-value">
                        {{ $account->last_login_at
                            ? \Carbon\Carbon::parse($account->last_login_at)->format('d/m/Y H:i')
                            : 'Belum pernah login' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Akun Dibuat</div>
                    <div class="detail-value">
                        {{ $account->created_at
                            ? \Carbon\Carbon::parse($account->created_at)->format('d F Y H:i')
                            : '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- PUBLIC PROFILE --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <h6 class="detail-section-title">
                <i class="ri-global-line me-1"></i>
                Biodata Public Profile
            </h6>

            @if($profile?->is_published)
            <span class="badge bg-success">Published</span>
            @else
            <span class="badge bg-secondary">Draft</span>
            @endif
        </div>

        <div class="detail-body">

            @if($profile)

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="detail-label">Nama Profil</div>
                    <div class="detail-value">{{ $profile->full_name ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Headline</div>
                    <div class="detail-value">{{ $profile->headline ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Tempat Lahir</div>
                    <div class="detail-value">{{ $profile->place_of_birth ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Tanggal Lahir</div>
                    <div class="detail-value">
                        {{ $profile->date_of_birth
                                ? \Carbon\Carbon::parse($profile->date_of_birth)->format('d F Y')
                                : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Jenis Kelamin</div>
                    <div class="detail-value">{{ $profile->gender ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Kota</div>
                    <div class="detail-value">{{ $profile->city ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Email Profil</div>
                    <div class="detail-value">{{ $profile->email ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Telepon Profil</div>
                    <div class="detail-value">{{ $profile->phone ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Website</div>
                    <div class="detail-value">{{ $profile->website ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">LinkedIn</div>
                    <div class="detail-value">{{ $profile->linkedin ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Instagram</div>
                    <div class="detail-value">{{ $profile->instagram ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Slug Profil</div>
                    <div class="detail-value">{{ $profile->slug }}</div>
                </div>

                <div class="col-12">
                    <div class="detail-label">Alamat Profil</div>
                    <div class="detail-value">{{ $profile->address ?? '-' }}</div>
                </div>

                <div class="col-12">
                    <div class="detail-label">Tentang Saya / Bio</div>
                    <div class="detail-value" style="white-space: pre-line;">
                        {{ $profile->bio ?? '-' }}
                    </div>
                </div>

            </div>

            @if($profile->is_published)
            <a href="{{ route('lms.admin.mahasiswa.public-profile', $account->id) }}"
                target="_blank"
                class="btn btn-primary btn-sm mt-4">
                <i class="ri-external-link-line me-1"></i>
                Lihat Public Profile
            </a>
            @endif

            @else

            <div class="detail-empty">
                Mahasiswa belum membuat Public Profile.
            </div>

            @endif

        </div>
    </div>

    {{-- PENDIDIKAN --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <h6 class="detail-section-title">
                <i class="ri-graduation-cap-line me-1"></i>
                Riwayat Pendidikan
            </h6>
            <span class="badge bg-primary">
                {{ $account->profileEducations->count() }} Data
            </span>
        </div>

        <div class="detail-body">

            @forelse($account->profileEducations as $education)

            <div class="detail-item">

                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <h6>{{ $education->institution }}</h6>

                    <span class="detail-badge bg-light text-dark">
                        {{ $education->is_visible ? 'Ditampilkan' : 'Disembunyikan' }}
                    </span>
                </div>

                <p>
                    {{ $education->education_level ?? '-' }}
                    @if($education->major)
                    · {{ $education->major }}
                    @endif
                    @if($education->city)
                    · {{ $education->city }}
                    @endif
                </p>

                <div class="detail-muted">
                    {{ $education->start_year ?? '-' }}
                    -
                    {{ $education->end_year ?: 'Sekarang' }}
                </div>

                @if($education->description)
                <p class="mt-2 mb-0">{{ $education->description }}</p>
                @endif

            </div>

            @empty

            <div class="detail-empty">
                Belum ada riwayat pendidikan.
            </div>

            @endforelse

        </div>
    </div>

    {{-- PENGALAMAN KERJA --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <h6 class="detail-section-title">
                <i class="ri-briefcase-line me-1"></i>
                Pengalaman Kerja
            </h6>
            <span class="badge bg-primary">
                {{ $account->profileExperiences->count() }} Data
            </span>
        </div>

        <div class="detail-body">

            @forelse($account->profileExperiences as $experience)

            <div class="detail-item">

                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <h6>{{ $experience->position }}</h6>

                    <span class="detail-badge bg-light text-dark">
                        {{ $experience->is_visible ? 'Ditampilkan' : 'Disembunyikan' }}
                    </span>
                </div>

                <p>
                    {{ $experience->company }}

                    @if($experience->employment_type)
                    · {{ $experience->employment_type }}
                    @endif

                    @if($experience->location)
                    · {{ $experience->location }}
                    @endif
                </p>

                <div class="detail-muted">
                    {{ $experience->start_date
                            ? \Carbon\Carbon::parse($experience->start_date)->format('M Y')
                            : '-' }}

                    -

                    @if($experience->is_current)
                    Sekarang
                    @elseif($experience->end_date)
                    {{ \Carbon\Carbon::parse($experience->end_date)->format('M Y') }}
                    @else
                    -
                    @endif
                </div>

                @if($experience->description)
                <p class="mt-2 mb-0">{{ $experience->description }}</p>
                @endif

            </div>

            @empty

            <div class="detail-empty">
                Belum ada pengalaman kerja.
            </div>

            @endforelse

        </div>
    </div>

    {{-- KEAHLIAN --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <h6 class="detail-section-title">
                <i class="ri-lightbulb-line me-1"></i>
                Keahlian / Skills
            </h6>
            <span class="badge bg-primary">
                {{ $account->profileSkills->count() }} Data
            </span>
        </div>

        <div class="detail-body">

            @forelse($account->profileSkills as $skill)

            <div class="detail-skill">
                {{ $skill->skill_name }}

                @if($skill->proficiency)
                · {{ $skill->proficiency }}
                @endif

                <span class="ms-1">
                    ({{ $skill->is_visible ? 'Publik' : 'Privat' }})
                </span>
            </div>

            @empty

            <div class="detail-empty">
                Belum ada keahlian yang ditambahkan.
            </div>

            @endforelse

        </div>
    </div>

    {{-- SERTIFIKAT --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <h6 class="detail-section-title">
                <i class="ri-award-line me-1"></i>
                Sertifikat dan Pelatihan
            </h6>
            <span class="badge bg-primary">
                {{ $account->profileCertificates->count() }} Data
            </span>
        </div>

        <div class="detail-body">

            @forelse($account->profileCertificates as $certificate)

            <div class="detail-item">

                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <h6>{{ $certificate->certificate_name }}</h6>

                    <span class="detail-badge bg-light text-dark">
                        {{ $certificate->is_visible ? 'Ditampilkan' : 'Disembunyikan' }}
                    </span>
                </div>

                <p>
                    Penerbit:
                    {{ $certificate->issuer ?: '-' }}
                </p>

                <div class="detail-muted">
                    Tanggal Terbit:
                    {{ $certificate->issue_date
                            ? \Carbon\Carbon::parse($certificate->issue_date)->format('d M Y')
                            : '-' }}
                </div>

                @if($certificate->expiry_date)
                <div class="detail-muted">
                    Berlaku Sampai:
                    {{ \Carbon\Carbon::parse($certificate->expiry_date)->format('d M Y') }}
                </div>
                @endif

                @if($certificate->credential_number)
                <div class="detail-muted mt-1">
                    Nomor Kredensial:
                    {{ $certificate->credential_number }}
                </div>
                @endif

                @if($certificate->description)
                <p class="mt-2 mb-0">{{ $certificate->description }}</p>
                @endif

                @if($certificate->credential_url)
                <div class="mt-2">
                    <a href="{{ $certificate->credential_url }}"
                        target="_blank"
                        rel="noopener noreferrer">
                        Lihat Kredensial
                        <i class="ri-external-link-line"></i>
                    </a>
                </div>
                @endif

                @if($certificate->file_path)
                <div class="mt-2">
                    <a href="{{ asset('storage/' . $certificate->file_path) }}"
                        target="_blank">
                        Lihat File Sertifikat
                        <i class="ri-file-download-line"></i>
                    </a>
                </div>
                @endif

            </div>

            @empty

            <div class="detail-empty">
                Belum ada sertifikat atau pelatihan.
            </div>

            @endforelse

        </div>
    </div>

    {{-- PRESTASI --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <h6 class="detail-section-title">
                <i class="ri-trophy-line me-1"></i>
                Prestasi
            </h6>
            <span class="badge bg-primary">
                {{ $account->profileAchievements->count() }} Data
            </span>
        </div>

        <div class="detail-body">

            @forelse($account->profileAchievements as $achievement)

            <div class="detail-item">

                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <h6>{{ $achievement->achievement_name }}</h6>

                    <span class="detail-badge bg-light text-dark">
                        {{ $achievement->is_visible ? 'Ditampilkan' : 'Disembunyikan' }}
                    </span>
                </div>

                <p>
                    Penyelenggara:
                    {{ $achievement->organizer ?: '-' }}
                </p>

                <div class="detail-muted">
                    Tanggal:
                    {{ $achievement->achievement_date
                            ? \Carbon\Carbon::parse($achievement->achievement_date)->format('d M Y')
                            : '-' }}

                    @if($achievement->level)
                    · Tingkat: {{ $achievement->level }}
                    @endif
                </div>

                @if($achievement->description)
                <p class="mt-2 mb-0">{{ $achievement->description }}</p>
                @endif

                @if($achievement->file_path)
                <div class="mt-2">
                    <a href="{{ asset('storage/' . $achievement->file_path) }}"
                        target="_blank">
                        Lihat Bukti Prestasi
                        <i class="ri-external-link-line"></i>
                    </a>
                </div>
                @endif

            </div>

            @empty

            <div class="detail-empty">
                Belum ada prestasi yang ditambahkan.
            </div>

            @endforelse

        </div>
    </div>

</div>

@endsection