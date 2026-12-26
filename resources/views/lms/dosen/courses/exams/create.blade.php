@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
    }

    .exam-form-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 25px;
    }

    .form-label {
        font-weight: 600;
        font-size: 13px;
    }

    @media(max-width:991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width:576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }
    }
</style>

<div class="lms-content">

    <div class="mb-4">
        <a href="{{ route('teacher.courses.exams.index', $course->id) }}"
            class="text-decoration-none text-muted small">
            <i class="ri-arrow-left-line"></i> Kembali ke Daftar Ujian
        </a>

        <h3 class="fw-bold mt-3 mb-1">Tambah Ujian Kursus</h3>
        <p class="text-muted mb-0">{{ $course->title }}</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teacher.courses.exams.store', $course->id) }}"
        method="POST">

        @csrf

        <div class="exam-form-card">

            <h5 class="fw-bold mb-4">Informasi Ujian</h5>

            <div class="mb-3">
                <label class="form-label">Judul Ujian</label>
                <input type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Ujian Akhir Kursus"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description"
                    class="form-control"
                    rows="3"
                    placeholder="Petunjuk atau keterangan ujian">{{ old('description') }}</textarea>
            </div>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label">Durasi (Menit)</label>
                    <input type="number"
                        name="duration_minutes"
                        class="form-control"
                        min="1"
                        value="{{ old('duration_minutes', 30) }}"
                        required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Nilai Kelulusan</label>
                    <input type="number"
                        name="passing_score"
                        class="form-control"
                        min="0"
                        max="100"
                        step="0.01"
                        value="{{ old('passing_score', 70) }}"
                        required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Maksimal Percobaan</label>
                    <input type="number"
                        name="max_attempts"
                        class="form-control"
                        min="0"
                        value="{{ old('max_attempts', 3) }}"
                        required>
                    <small class="text-muted">Isi 0 untuk tanpa batas.</small>
                </div>

            </div>

            <hr>

            <h5 class="fw-bold mb-3">Pengaturan Ujian</h5>

            @php
                $settings = [
                    'is_required' => [
                        'Wajib untuk Sertifikat',
                        'Mahasiswa harus lulus ujian ini untuk mendapatkan sertifikat.',
                        true
                    ],
                    'shuffle_questions' => [
                        'Acak Urutan Soal',
                        'Urutan soal berbeda untuk setiap peserta.',
                        false
                    ],
                    'shuffle_options' => [
                        'Acak Pilihan Jawaban',
                        'Urutan pilihan jawaban diacak.',
                        false
                    ],
                    'show_result' => [
                        'Tampilkan Hasil Setelah Ujian',
                        'Peserta dapat melihat hasil ujian setelah selesai.',
                        true
                    ],
                    'is_published' => [
                        'Publikasikan Ujian',
                        'Ujian dapat diakses peserta jika sudah dipublikasikan.',
                        false
                    ],
                ];
            @endphp

            @foreach($settings as $name => $setting)
                <div class="form-check mb-3">
                    <input type="hidden" name="{{ $name }}" value="0">

                    <input type="checkbox"
                        class="form-check-input"
                        name="{{ $name }}"
                        id="{{ $name }}"
                        value="1"
                        @checked(old($name, $setting[2]))>

                    <label class="form-check-label" for="{{ $name }}">
                        <strong>{{ $setting[0] }}</strong>
                        <small class="d-block text-muted">
                            {{ $setting[1] }}
                        </small>
                    </label>
                </div>
            @endforeach

            <hr>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('teacher.courses.exams.index', $course->id) }}"
                    class="btn btn-light">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line me-1"></i>
                    Simpan Ujian
                </button>
            </div>

        </div>

    </form>

</div>

@endsection
