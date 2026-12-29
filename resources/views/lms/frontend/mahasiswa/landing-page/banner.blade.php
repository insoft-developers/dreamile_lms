@extends('lms.frontend.master')

@section('mcontent')

<style>
    .banner-page {
        padding: 165px 0 60px;
        min-height: 100vh;
    }

    .banner-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 4px 20px rgba(30, 45, 80, .035);
    }

    .banner-title {
        font-size: 20px;
        font-weight: 700;
        color: #263248;
        margin-bottom: 5px;
    }

    .banner-subtitle {
        font-size: 12px;
        color: #8490a3;
        margin-bottom: 22px;
    }

    .banner-preview {
        width: 100%;
        aspect-ratio: 1500 / 450;
        border-radius: 10px;
        overflow: hidden;
        background: #f1f3f8;
        border: 1px dashed #d8deea;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
    }

    .banner-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .banner-placeholder {
        text-align: center;
        color: #8490a3;
        padding: 20px;
    }

    .banner-placeholder i {
        font-size: 35px;
        color: #aab4c5;
        margin-bottom: 10px;
    }

    .banner-placeholder p {
        font-size: 13px;
        margin: 0;
    }

    .banner-info {
        background: #f7f8fc;
        border-radius: 9px;
        padding: 13px 15px;
        font-size: 12px;
        color: #68758b;
        margin-bottom: 20px;
    }

    .banner-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #263248;
        margin-bottom: 8px;
    }

    .banner-input {
        width: 100%;
        border: 1px solid #e2e6ee;
        border-radius: 8px;
        padding: 10px;
        font-size: 12px;
        background: #fff;
    }

    .banner-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .btn-banner {
        border: 0;
        border-radius: 7px;
        padding: 10px 17px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .btn-banner-primary {
        background: #4055b5;
        color: #fff;
    }

    .btn-banner-primary:hover {
        background: #33479f;
        color: #fff;
    }

    .btn-banner-back {
        background: #eef1ff;
        color: #4055b5;
    }

    .btn-banner-back:hover {
        background: #e1e6ff;
        color: #33479f;
    }

    .btn-banner-danger {
        background: #fff0f0;
        color: #dc3545;
    }

    .btn-banner-danger:hover {
        background: #ffe1e1;
        color: #c82333;
    }

    @media (max-width: 767px) {
        .banner-page {
            padding: 110px 20px 35px;
        }

        .banner-card {
            padding: 17px;
        }
    }
</style>

<div class="container student-dashboard banner-page">
    <div class="row">
        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">

            <div class="banner-card">

                <div class="mb-3">
                    <a href="{{ route('lms.mahasiswa.landing-page.index') }}"
                       class="btn-banner btn-banner-back">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                </div>

                <h4 class="banner-title">Banner Profil</h4>

                <p class="banner-subtitle">
                    Atur gambar banner yang akan tampil pada bagian atas halaman profil profesional Anda.
                </p>

                @if(session('success'))
                    <div class="alert alert-success" style="font-size:13px;">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger" style="font-size:13px;">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('lms.mahasiswa.landing-page.banner.update') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <label class="banner-label">Preview Banner</label>

                    <div class="banner-preview">
                        @if($profile && $profile->banner_path)
                            <img id="bannerPreview"
                                 src="{{ asset('storage/' . $profile->banner_path) }}"
                                 alt="Banner Profil">
                        @else
                            <div class="banner-placeholder" id="bannerPlaceholder">
                                <i class="fas fa-image"></i>
                                <p>Belum ada banner profil</p>
                            </div>

                            <img id="bannerPreview"
                                 src=""
                                 alt="Preview Banner"
                                 style="display:none;">
                        @endif
                    </div>

                    <div class="banner-info">
                        <strong>Rekomendasi gambar:</strong><br>
                        Ukuran 1500 × 450 piksel, format JPG, JPEG, atau PNG.
                        Ukuran file maksimal 5 MB.
                    </div>

                    <label class="banner-label" for="banner">
                        Pilih Gambar Banner
                    </label>

                    <input type="file"
                           name="banner"
                           id="banner"
                           class="banner-input"
                           accept=".jpg,.jpeg,.png"
                           required>

                    <div class="banner-actions">
                        <button type="submit"
                                class="btn-banner btn-banner-primary">
                            <i class="fas fa-save"></i>
                            Simpan Banner
                        </button>
                    </div>
                </form>

                @if($profile && $profile->banner_path)
                    <hr style="border-color:#edf0f5; margin:24px 0;">

                    <form action="{{ route('lms.mahasiswa.landing-page.banner.delete') }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus banner profil ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn-banner btn-banner-danger">
                            <i class="fas fa-trash"></i>
                            Hapus Banner
                        </button>
                    </form>
                @endif

            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('banner').addEventListener('change', function(event) {
    const file = event.target.files[0];

    if (!file) return;

    const preview = document.getElementById('bannerPreview');
    const placeholder = document.getElementById('bannerPlaceholder');

    preview.src = URL.createObjectURL(file);
    preview.style.display = 'block';

    if (placeholder) {
        placeholder.style.display = 'none';
    }
});
</script>

@endsection
