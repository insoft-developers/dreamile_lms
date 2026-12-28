@extends('lms.frontend.master')

@section('mcontent')

<div class="container student-dashboard">
    <div class="row">

        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">

            <div class="student-content-card">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="student-page-title">Biodata Profesional</h4>
                        <p class="student-page-subtitle mb-0">
                            Lengkapi informasi diri untuk membangun profil profesional Anda.
                        </p>
                    </div>

                    <a href="{{ route('lms.mahasiswa.landing-page.index') }}"
                       class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa kembali data Anda.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('lms.mahasiswa.landing-page.biodata.update') }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    {{-- INFORMASI DASAR --}}
                    <div class="profile-form-section">

                        <h6>Informasi Dasar</h6>
                        <p>Informasi identitas dan profesi Anda.</p>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label>Nama Lengkap</label>
                                <input type="text"
                                       name="full_name"
                                       class="form-control readonly-field"
                                       value="{{ old('full_name', $profile->full_name ?? $customer->fullname ?? '') }}"
                                       readonly>
                                <small class="form-note">
                                    Nama mengikuti data akun mahasiswa.
                                </small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Headline Profesional</label>
                                <input type="text"
                                       name="headline"
                                       class="form-control"
                                       placeholder="Contoh: Digital Marketing Specialist"
                                       value="{{ old('headline', $profile->headline ?? '') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Tempat Lahir</label>
                                <input type="text"
                                       name="place_of_birth"
                                       class="form-control"
                                       value="{{ old('place_of_birth', $profile->place_of_birth ?? $customer->tempat_lahir ?? '') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Tanggal Lahir</label>
                                <input type="date"
                                       name="date_of_birth"
                                       class="form-control"
                                       value="{{ old('date_of_birth', isset($profile->date_of_birth) ? $profile->date_of_birth->format('Y-m-d') : ($customer->tanggal_lahir ?? '')) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Jenis Kelamin</label><br>

                                @php
                                    $gender = old(
                                        'gender',
                                        $profile->gender ?? $customer->gender ?? ''
                                    );

                                    if (in_array(strtolower($gender), ['l', 'male', 'pria'])) {
                                        $gender = 'Laki-laki';
                                    } elseif (in_array(strtolower($gender), ['p', 'female', 'wanita'])) {
                                        $gender = 'Perempuan';
                                    }
                                @endphp

                                <select name="gender" class="form-control">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki"
                                        {{ $gender == 'Laki-laki' ? 'selected' : '' }}>
                                        Laki-laki
                                    </option>
                                    <option value="Perempuan"
                                        {{ $gender == 'Perempuan' ? 'selected' : '' }}>
                                        Perempuan
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Kota Domisili</label>
                                <input type="text"
                                       name="city"
                                       class="form-control"
                                       value="{{ old('city', $profile->city ?? $customer->regency_name ?? '') }}">
                            </div>

                            <div class="col-12 mb-3">
                                <label>Alamat Lengkap</label>
                                <textarea name="address"
                                          class="form-control"
                                          rows="2">{{ old('address', $profile->address ?? $customer->full_address ?? '') }}</textarea>
                            </div>

                        </div>
                    </div>

                    {{-- INFORMASI KONTAK --}}
                    <div class="profile-form-section">

                        <h6>Informasi Kontak</h6>
                        <p>Informasi yang dapat digunakan untuk menghubungi Anda.</p>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label>Email</label>
                                <input type="email"
                                       name="email"
                                       class="form-control readonly-field"
                                       value="{{ old('email', $profile->email ?? $customer->email ?? '') }}"
                                       readonly>
                                <small class="form-note">
                                    Email mengikuti data akun mahasiswa.
                                </small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Nomor Telepon / WhatsApp</label>
                                <input type="text"
                                       name="phone"
                                       class="form-control"
                                       value="{{ old('phone', $profile->phone ?? $customer->phone_number ?? '') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Website</label>
                                <input type="text"
                                       name="website"
                                       class="form-control"
                                       placeholder="https://website.com"
                                       value="{{ old('website', $profile->website ?? '') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>LinkedIn</label>
                                <input type="text"
                                       name="linkedin"
                                       class="form-control"
                                       placeholder="https://linkedin.com/in/username"
                                       value="{{ old('linkedin', $profile->linkedin ?? '') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Instagram</label>
                                <input type="text"
                                       name="instagram"
                                       class="form-control"
                                       placeholder="https://instagram.com/username"
                                       value="{{ old('instagram', $profile->instagram ?? '') }}">
                            </div>

                        </div>
                    </div>

                    {{-- TENTANG SAYA --}}
                    <div class="profile-form-section">

                        <h6>Tentang Saya</h6>
                        <p>
                            Ceritakan pengalaman, latar belakang, dan tujuan profesional Anda.
                        </p>

                        <div class="mb-3">
                            <label>Deskripsi Profil</label>
                            <textarea name="bio"
                                      class="form-control"
                                      rows="6"
                                      placeholder="Tuliskan deskripsi singkat tentang diri dan perjalanan profesional Anda...">{{ old('bio', $profile->bio ?? '') }}</textarea>
                        </div>

                    </div>

                    <div class="profile-form-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Biodata
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<style>

.profile-form-section {
    border-bottom: 1px solid #edf0f5;
    padding-bottom: 22px;
    margin-bottom: 24px;
}

.profile-form-section h6 {
    font-size: 14px;
    font-weight: 700;
    color: #263248;
    margin-bottom: 5px;
}

.profile-form-section p {
    font-size: 12px;
    color: #8490a3;
    margin-bottom: 20px;
}

.profile-form-section label {
    font-size: 12px;
    font-weight: 600;
    color: #46536a;
    margin-bottom: 7px;
}

.profile-form-section .form-control {
    font-size: 13px;
    min-height: 42px;
    border: 1px solid #e4e8f0;
    border-radius: 7px;
    box-shadow: none;
}

.profile-form-section textarea.form-control {
    min-height: auto;
}

.profile-form-section .form-control:focus {
    border-color: #4055b5;
    box-shadow: 0 0 0 3px rgba(64, 85, 181, .08);
}

.profile-form-section .readonly-field {
    background: #f5f6f9;
    color: #687386;
    cursor: not-allowed;
}

.profile-form-section .form-note {
    display: block;
    font-size: 10px;
    color: #929bad;
    margin-top: 5px;
}

.profile-form-footer {
    display: flex;
    justify-content: flex-end;
}

.profile-form-footer .btn-primary {
    background: #4055b5;
    border-color: #4055b5;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    padding: 11px 20px;
}

.student-dashboard {
    margin-top: 165px;
}

@media (max-width: 767px) {
    .profile-form-footer .btn {
        width: 100%;
    }
}

</style>

@endsection
