
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Profil Mahasiswa - Dreamile International</title>

    <style>
      
       
        @page {
            size: A4 portrait;
            margin: 32px 38px 42px 38px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #263248;
            font-size: 11px;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        /* HEADER */
        .header {
            border-bottom: 3px solid #263b69;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #263b69;
            letter-spacing: 1px;
        }

        .brand-subtitle {
            font-size: 10px;
            color: #8993a4;
            margin-top: 4px;
        }

        /* JUDUL DOKUMEN */
        .document-title {
            margin: 0 0 18px;
            text-align: center;
        }

        .document-title h2 {
            font-size: 20px;
            color: #263b69;
            margin: 0 0 5px;
        }

        .document-title p {
            color: #8993a4;
            font-size: 10px;
            margin: 0;
        }

        /* IDENTITAS UTAMA */
        .identity {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .identity td {
            vertical-align: middle;
        }

        .identity-main {
            padding: 14px 16px;
            background: #f3f5fa;
            border: 1px solid #e1e6ef;
            vertical-align: middle;
        }

        .student-name {
            font-size: 19px;
            font-weight: bold;
            color: #263b69;
            margin-bottom: 5px;
        }

        .student-subtitle {
            color: #68758a;
            font-size: 11px;
            margin-bottom: 4px;
        }

        .status {
            display: inline-block;
            background: #e5f3eb;
            color: #28764a;
            padding: 4px 8px;
            font-size: 9px;
            margin-top: 7px;
            margin-right: 4px;
        }

        /* FOTO MAHASISWA */
        .identity-photo {
            width: 105px;
            padding: 10px;
            background: #f3f5fa;
            border: 1px solid #e1e6ef;
            text-align: center;
            vertical-align: middle;
        }

        .student-photo {
            width: 82px;
            height: 100px;
        }

        .photo-placeholder {
            width: 82px;
            height: 100px;
            line-height: 100px;
            background: #e5eaf2;
            color: #8993a4;
            font-size: 11px;
            text-align: center;
        }

        /* SECTION */
        .section {
            margin-top: 17px;
        }

        .section-title {
            background: #263b69;
            color: #fff;
            padding: 9px 11px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 0;
            page-break-after: avoid;
        }

        /* TABEL DATA */
        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data tr {
            page-break-inside: avoid;
        }

        table.data td {
            border: 1px solid #e4e8ef;
            padding: 8px 10px;
            vertical-align: top;
        }

        table.data td.label {
            width: 25%;
            color: #68758a;
            background: #f7f8fb;
            font-size: 10px;
            font-weight: normal;
        }

        table.data td.value {
            color: #263248;
            font-size: 11px;
            font-weight: normal;
            word-wrap: break-word;
        }

        .description {
            white-space: pre-line;
            font-weight: normal !important;
        }

        /* PENDIDIKAN, PENGALAMAN, SERTIFIKAT, PRESTASI */
        .item {
            border: 1px solid #e3e8f0;
            padding: 11px 13px;
            margin-bottom: 9px;
            page-break-inside: avoid;
        }

        .item-title {
            font-size: 12px;
            font-weight: bold;
            color: #263b69;
            margin-bottom: 4px;
        }

        .item-subtitle {
            font-size: 11px;
            color: #56647a;
        }

        .item-description {
            margin-top: 7px;
            color: #56647a;
            white-space: pre-line;
            font-size: 10px;
            line-height: 1.6;
        }

        .item-meta {
            font-size: 10px;
            color: #68758a;
            margin-top: 5px;
        }

        /* SKILLS */
        .skill {
            display: inline-block;
            background: #edf1fa;
            color: #334b83;
            padding: 6px 10px;
            margin: 0 4px 5px 0;
            font-size: 10px;
        }

        /* DATA KOSONG */
        .empty {
            border: 1px solid #e4e8ef;
            padding: 12px;
            text-align: center;
            color: #8993a4;
            font-size: 10px;
        }

        /* TEKS PENDUKUNG */
        .muted {
            color: #8993a4;
        }

        /* KOLOM */
        .two-column {
            width: 100%;
            border-collapse: collapse;
        }

        .two-column td {
            width: 50%;
            vertical-align: top;
            padding: 0 5px 8px 0;
        }

        /* FOOTER */
        .footer {
            width: 100%;
            border-top: 1px solid #e1e6ef;
            padding-top: 8px;
            margin-top: 20px;
            color: #8993a4;
            font-size: 9px;
        }

        .footer-left {
            float: left;
        }

        .footer-right {
            float: right;
        }


    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <div class="brand">DREAMILE INTERNATIONAL</div>
        <div class="brand-subtitle">
            DREAMILE INTERNATIONAL | STUDENT INFORMATION SYSTEM
        </div>
    </div>

    {{-- JUDUL --}}
    <div class="document-title">
        <h2>PROFIL LENGKAP MAHASISWA</h2>
        <p>Dokumen Administrasi dan Profil Profesional Mahasiswa</p>
    </div>

    {{-- IDENTITAS UTAMA --}}

  
  
    <table class="identity">

        <tr>
            <td width="105" class="identity-photo">


              @php
                $photo = $account->photo_profile
                    ?? $account->customer?->photo;

                $photoPath = null;

                if ($photo) {
                    // Mendukung path relatif maupun URL lengkap
                    $photoPath = parse_url($photo, PHP_URL_PATH) ?: $photo;

                    $photoPath = preg_replace('#^/?storage/#', '', $photoPath);

                    $fullPhotoPath = \Illuminate\Support\Facades\Storage::disk('public')
                        ->path($photoPath);

                    if (file_exists($fullPhotoPath)) {
                        $photoData = base64_encode(file_get_contents($fullPhotoPath));
                        $photoSrc = 'data:image/jpeg;base64,' . $photoData;
                    } else {
                        $photoSrc = null;
                    }
                } else {
                    $photoSrc = null;
                }
            @endphp

            @if($photoSrc)
                <img src="{{ $photoSrc }}" class="student-photo">
            @else
                <div class="photo-placeholder">FOTO</div>
            @endif
            </td>

            <td class="identity-main">
                <div class="student-name">
                    {{ $account->display_name }}
                </div>

                <div class="student-subtitle">
                    {{ $account->customer?->major ?? 'Jurusan belum diisi' }}
                    @if($account->customer?->class)
                        | {{ $account->customer->class }}
                    @endif
                </div>

                <div class="student-subtitle">
                    Email LMS: {{ $account->email }}
                </div>

                <div class="status">
                    STATUS LMS:
                    {{ $account->is_active ? 'AKTIF' : 'NONAKTIF' }}
                </div>

                <div class="status">
                    PUBLIC PROFILE:
                    {{ $account->publicProfile?->is_published
                        ? 'DIPUBLIKASIKAN'
                        : 'BELUM DIPUBLIKASIKAN' }}
                </div>
            </td>
        </tr>
    </table>


    {{-- DATA CUSTOMER --}}
    <div class="section">
        <div class="section-title">01. DATA IDENTITAS MAHASISWA</div>

        <table class="data">
            <tr>
                <td class="label">Nama Lengkap</td>
                <td class="value">{{ $account->customer?->fullname ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Email</td>
                <td class="value">{{ $account->customer?->email ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Nomor Telepon</td>
                <td class="value">{{ $account->customer?->phone_number ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Kelamin</td>
                <td class="value">{{ $account->customer?->gender ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tempat Lahir</td>
                <td class="value">{{ $account->customer?->tempat_lahir ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Lahir</td>
                <td class="value">
                    {{ $account->customer?->tanggal_lahir
                        ? \Carbon\Carbon::parse($account->customer->tanggal_lahir)->format('d F Y')
                        : '-' }}
                </td>
            </tr>
            <tr>
                <td class="label">Asal Sekolah</td>
                <td class="value">{{ $account->customer?->school_from ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Kelas</td>
                <td class="value">{{ $account->customer?->class ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Jurusan</td>
                <td class="value">{{ $account->customer?->major ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td class="value">{{ $account->customer?->full_address ?? '-' }}</td>
            </tr>
        </table>
    </div>

    {{-- AKUN LMS --}}
    <div class="section">
        <div class="section-title">02. INFORMASI AKUN LMS</div>

        <table class="data">
            <tr>
                <td class="label">Email Login</td>
                <td class="value">{{ $account->email }}</td>
            </tr>
            <tr>
                <td class="label">Status Akun</td>
                <td class="value">
                    {{ $account->is_active ? 'Aktif' : 'Nonaktif' }}
                </td>
            </tr>
            <tr>
                <td class="label">Login Terakhir</td>
                <td class="value">
                    {{ $account->last_login_at
                        ? \Carbon\Carbon::parse($account->last_login_at)->format('d/m/Y H:i')
                        : 'Belum pernah login' }}
                </td>
            </tr>
            <tr>
                <td class="label">Tanggal Pembuatan</td>
                <td class="value">
                    {{ $account->created_at
                        ? \Carbon\Carbon::parse($account->created_at)->format('d F Y H:i')
                        : '-' }}
                </td>
            </tr>
        </table>
    </div>

    {{-- PUBLIC PROFILE --}}
    <div class="section">
        <div class="section-title">03. BIODATA PUBLIC PROFILE</div>

        @if($account->publicProfile)

            <table class="data">
                <tr>
                    <td class="label">Nama Profil</td>
                    <td class="value">{{ $account->publicProfile->full_name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Headline</td>
                    <td class="value">{{ $account->publicProfile->headline ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Tempat Lahir</td>
                    <td class="value">{{ $account->publicProfile->place_of_birth ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Tanggal Lahir</td>
                    <td class="value">
                        {{ $account->publicProfile->date_of_birth
                            ? \Carbon\Carbon::parse($account->publicProfile->date_of_birth)->format('d F Y')
                            : '-' }}
                    </td>
                </tr>
                <tr>
                    <td class="label">Jenis Kelamin</td>
                    <td class="value">{{ $account->publicProfile->gender ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Kota</td>
                    <td class="value">{{ $account->publicProfile->city ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Alamat</td>
                    <td class="value">{{ $account->publicProfile->address ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Email</td>
                    <td class="value">{{ $account->publicProfile->email ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Telepon</td>
                    <td class="value">{{ $account->publicProfile->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Website</td>
                    <td class="value">{{ $account->publicProfile->website ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">LinkedIn</td>
                    <td class="value">{{ $account->publicProfile->linkedin ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Instagram</td>
                    <td class="value">{{ $account->publicProfile->instagram ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Tentang Saya</td>
                    <td class="value description">{{ $account->publicProfile->bio ?? '-' }}</td>
                </tr>
            </table>

        @else
            <div class="empty">
                Mahasiswa belum membuat Public Profile.
            </div>
        @endif
    </div>

    {{-- PENDIDIKAN --}}
    <div class="section">
        <div class="section-title">04. RIWAYAT PENDIDIKAN</div>

        @forelse($account->profileEducations as $education)

            <div class="item">
                <div class="item-title">
                    {{ $education->institution }}
                </div>

                <div class="item-subtitle">
                    {{ $education->education_level ?? '-' }}
                    @if($education->major)
                        | {{ $education->major }}
                    @endif
                    @if($education->city)
                        | {{ $education->city }}
                    @endif
                </div>

                <div class="item-meta">
                    Periode:
                    {{ $education->start_year ?? '-' }}
                    -
                    {{ $education->end_year ?: 'Sekarang' }}
                    |
                    Visibilitas: {{ $education->is_visible ? 'Publik' : 'Privat' }}
                </div>

                @if($education->description)
                    <div class="item-description">
                        {{ $education->description }}
                    </div>
                @endif
            </div>

        @empty
            <div class="empty">Belum ada riwayat pendidikan.</div>
        @endforelse
    </div>

    {{-- PENGALAMAN --}}
    <div class="section">
        <div class="section-title">05. PENGALAMAN KERJA</div>

        @forelse($account->profileExperiences as $experience)

            <div class="item">
                <div class="item-title">
                    {{ $experience->position }}
                </div>

                <div class="item-subtitle">
                    {{ $experience->company }}
                </div>

                <div class="item-meta">
                    {{ $experience->employment_type ?? '-' }}
                    |
                    {{ $experience->location ?? '-' }}
                    |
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
                    |
                    Visibilitas: {{ $experience->is_visible ? 'Publik' : 'Privat' }}
                </div>

                @if($experience->description)
                    <div class="item-description">
                        {{ $experience->description }}
                    </div>
                @endif
            </div>

        @empty
            <div class="empty">Belum ada pengalaman kerja.</div>
        @endforelse
    </div>

    {{-- SKILL --}}
    <div class="section">
        <div class="section-title">06. KEAHLIAN / SKILLS</div>

        @forelse($account->profileSkills as $skill)

            <div class="item">
                <div class="item-title">
                    {{ $skill->skill_name }}
                </div>

                <div class="item-meta">
                    Tingkat:
                    {{ $skill->proficiency ?? '-' }}
                    |
                    Visibilitas: {{ $skill->is_visible ? 'Publik' : 'Privat' }}
                </div>
            </div>

        @empty
            <div class="empty">Belum ada keahlian.</div>
        @endforelse
    </div>

    {{-- SERTIFIKAT --}}
    <div class="section">
        <div class="section-title">07. SERTIFIKAT DAN PELATIHAN</div>

        @forelse($account->profileCertificates as $certificate)

            <div class="item">
                <div class="item-title">
                    {{ $certificate->certificate_name }}
                </div>

                <div class="item-subtitle">
                    Penerbit: {{ $certificate->issuer ?? '-' }}
                </div>

                <div class="item-meta">
                    Tanggal Terbit:
                    {{ $certificate->issue_date
                        ? \Carbon\Carbon::parse($certificate->issue_date)->format('d M Y')
                        : '-' }}

                    @if($certificate->expiry_date)
                        | Berlaku Sampai:
                        {{ \Carbon\Carbon::parse($certificate->expiry_date)->format('d M Y') }}
                    @endif

                    | Visibilitas: {{ $certificate->is_visible ? 'Publik' : 'Privat' }}
                </div>

                @if($certificate->credential_number)
                    <div class="item-meta">
                        Nomor Kredensial: {{ $certificate->credential_number }}
                    </div>
                @endif

                @if($certificate->description)
                    <div class="item-description">
                        {{ $certificate->description }}
                    </div>
                @endif

                @if($certificate->credential_url)
                    <div class="item-meta">
                        URL Kredensial: {{ $certificate->credential_url }}
                    </div>
                @endif
            </div>

        @empty
            <div class="empty">Belum ada sertifikat atau pelatihan.</div>
        @endforelse
    </div>

    {{-- PRESTASI --}}
    <div class="section">
        <div class="section-title">08. PRESTASI</div>

        @forelse($account->profileAchievements as $achievement)

            <div class="item">
                <div class="item-title">
                    {{ $achievement->achievement_name }}
                </div>

                <div class="item-subtitle">
                    Penyelenggara: {{ $achievement->organizer ?? '-' }}
                </div>

                <div class="item-meta">
                    Tanggal:
                    {{ $achievement->achievement_date
                        ? \Carbon\Carbon::parse($achievement->achievement_date)->format('d M Y')
                        : '-' }}

                    @if($achievement->level)
                        | Tingkat: {{ $achievement->level }}
                    @endif

                    | Visibilitas: {{ $achievement->is_visible ? 'Publik' : 'Privat' }}
                </div>

                @if($achievement->description)
                    <div class="item-description">
                        {{ $achievement->description }}
                    </div>
                @endif
            </div>

        @empty
            <div class="empty">Belum ada prestasi.</div>
        @endforelse
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        <div class="footer-left">
            DREAMILE CIRCLE | Dokumen Profil Mahasiswa
        </div>

        <div class="footer-right">
            Halaman <span class="page-number"></span>
        </div>
    </div>

</body>
</html>
