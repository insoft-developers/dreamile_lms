
@extends('crm.master')

@section('content')
@php
    $isEdit = $exam->exists;
@endphp

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
        box-sizing: border-box;
        position: relative;
    }

    .exam-form-header {
        margin-bottom: 25px;
    }

    .exam-form-header h3 {
        font-size: 24px;
        font-weight: 700;
        color: #253047;
        margin-bottom: 5px;
    }

    .exam-form-header p {
        color: #8992a5;
        font-size: 14px;
        margin: 0;
    }

    .exam-form-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 28px;
        box-shadow: 0 5px 20px rgba(30,45,70,.04);
        max-width: 1000px;
    }

    .exam-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #27334b;
        padding-bottom: 13px;
        margin-bottom: 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .exam-form-card label {
        color: #566176;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .exam-form-card .form-control {
        border: 1px solid #e1e5ed;
        border-radius: 8px;
        min-height: 43px;
        font-size: 13px;
        color: #354056;
    }

    .exam-form-card textarea.form-control {
        min-height: 100px;
    }

    .exam-form-card .form-control:focus {
        border-color: #7180e6;
        box-shadow: 0 0 0 3px rgba(82,101,216,.08);
    }

    .exam-setting {
        border: 1px solid #edf0f5;
        border-radius: 9px;
        padding: 15px;
        height: 100%;
    }

    .exam-setting label {
        margin-bottom: 5px;
    }

    .exam-setting small {
        display: block;
        color: #929bad;
        font-size: 11px;
        margin-top: 5px;
    }

    .exam-switch {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
    }

    .exam-switch input {
        width: 17px;
        height: 17px;
        cursor: pointer;
    }

    .exam-switch label {
        margin: 0;
        cursor: pointer;
    }

    .exam-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        border-top: 1px solid #edf0f5;
        padding-top: 20px;
        margin-top: 25px;
    }

    .btn-exam-save {
        background: #5265d8;
        color: #fff;
        border: 0;
        padding: 11px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-exam-save:hover {
        background: #4052c4;
        color: #fff;
    }

    @media(max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width: 576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }

        .exam-form-card {
            padding: 18px;
        }

        .exam-form-header h3 {
            font-size: 21px;
        }
    }
</style>

<div class="lms-content">

    <div class="exam-form-header">
        <h3>{{ $isEdit ? 'Edit Ujian' : 'Tambah Ujian' }}</h3>
        <p>
            Kelas: <strong>{{ $kelas->name }}</strong>
        </p>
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

    <form action="{{ $isEdit
        ? route('teacher.ujian.update', [$kelas->id, $exam->id])
        : route('teacher.ujian.store', $kelas->id) }}"
        method="POST">

        @csrf

        @if($isEdit)
            @method('PUT')
        @endif

        <div class="exam-form-card">

            <h5 class="exam-section-title">
                <i class="fas fa-file-alt mr-2"></i>
                Informasi Ujian
            </h5>

            <div class="form-group">
                <label>Nama Ujian *</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $exam->title) }}"
                       placeholder="Contoh: Ujian Tengah Semester"
                       required>
            </div>

            <div class="form-group">
                <label>Deskripsi / Petunjuk Ujian</label>
                <textarea name="description"
                          class="form-control"
                          placeholder="Tuliskan petunjuk pengerjaan ujian...">{{ old('description', $exam->description) }}</textarea>
            </div>

            <h5 class="exam-section-title mt-4">
                <i class="fas fa-calendar-alt mr-2"></i>
                Jadwal dan Durasi
            </h5>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Mulai Ujian</label>
                    <input type="datetime-local"
                           name="start_at"
                           class="form-control"
                           value="{{ old('start_at', $exam->start_at ? $exam->start_at->format('Y-m-d\TH:i') : '') }}">
                </div>

                <div class="col-md-6 form-group">
                    <label>Akhir Ujian</label>
                    <input type="datetime-local"
                           name="end_at"
                           class="form-control"
                           value="{{ old('end_at', $exam->end_at ? $exam->end_at->format('Y-m-d\TH:i') : '') }}">
                    <small class="text-muted">
                        Jadwal akhir menentukan batas waktu ujian tersedia.
                    </small>
                </div>

                <div class="col-md-6 form-group">
                    <label>Durasi Pengerjaan (Menit) *</label>
                    <input type="number"
                           name="duration_minutes"
                           class="form-control"
                           min="1"
                           value="{{ old('duration_minutes', $exam->duration_minutes ?? 60) }}"
                           required>
                </div>

                <div class="col-md-6 form-group">
                    <label>Maksimal Percobaan *</label>
                    <input type="number"
                           name="max_attempts"
                           class="form-control"
                           min="1"
                           value="{{ old('max_attempts', $exam->max_attempts ?? 1) }}"
                           required>
                </div>
            </div>

            <h5 class="exam-section-title mt-4">
                <i class="fas fa-star mr-2"></i>
                Pengaturan Nilai
            </h5>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Nilai Maksimal *</label>
                    <input type="number"
                           name="max_score"
                           class="form-control"
                           min="0"
                           step="0.01"
                           value="{{ old('max_score', $exam->max_score ?? 100) }}"
                           required>
                </div>

                <div class="col-md-6 form-group">
                    <label>Nilai Minimal Kelulusan *</label>
                    <input type="number"
                           name="passing_score"
                           class="form-control"
                           min="0"
                           step="0.01"
                           value="{{ old('passing_score', $exam->passing_score ?? 70) }}"
                           required>
                </div>
            </div>

            <h5 class="exam-section-title mt-4">
                <i class="fas fa-cog mr-2"></i>
                Pengaturan Tambahan
            </h5>

            <div class="row">
                <div class="col-md-6">
                    <div class="exam-setting">
                        <div class="exam-switch">
                            <input type="hidden" name="shuffle_questions" value="0">
                            <input type="checkbox"
                                   id="shuffle_questions"
                                   name="shuffle_questions"
                                   value="1"
                                   {{ old('shuffle_questions', $exam->shuffle_questions ?? false) ? 'checked' : '' }}>
                            <label for="shuffle_questions">
                                Acak Urutan Soal
                            </label>
                        </div>
                        <small>Urutan soal berbeda untuk setiap mahasiswa.</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="exam-setting">
                        <div class="exam-switch">
                            <input type="hidden" name="shuffle_options" value="0">
                            <input type="checkbox"
                                   id="shuffle_options"
                                   name="shuffle_options"
                                   value="1"
                                   {{ old('shuffle_options', $exam->shuffle_options ?? false) ? 'checked' : '' }}>
                            <label for="shuffle_options">
                                Acak Pilihan Jawaban
                            </label>
                        </div>
                        <small>Urutan pilihan A, B, C, D diacak.</small>
                    </div>
                </div>

                <div class="col-md-6 mt-3">
                    <div class="exam-setting">
                        <div class="exam-switch">
                            <input type="hidden" name="show_result" value="0">
                            <input type="checkbox"
                                   id="show_result"
                                   name="show_result"
                                   value="1"
                                   {{ old('show_result', $exam->show_result ?? false) ? 'checked' : '' }}>
                            <label for="show_result">
                                Tampilkan Hasil Setelah Ujian
                            </label>
                        </div>
                        <small>Mahasiswa dapat melihat hasil setelah selesai.</small>
                    </div>
                </div>

                <div class="col-md-6 mt-3">
                    <div class="exam-setting">
                        <div class="exam-switch">
                            <input type="hidden" name="is_published" value="0">
                            <input type="checkbox"
                                   id="is_published"
                                   name="is_published"
                                   value="1"
                                   {{ old('is_published', $exam->is_published ?? false) ? 'checked' : '' }}>
                            <label for="is_published">
                                Publikasikan Ujian
                            </label>
                        </div>
                        <small>Ujian dapat diakses mahasiswa sesuai jadwalnya.</small>
                    </div>
                </div>
            </div>

            <div class="exam-form-actions">
                <a href="{{ route('teacher.ujian.index', $kelas->id) }}"
                   class="btn btn-light">
                    Batal
                </a>

                <button type="submit" class="btn-exam-save">
                    <i class="fas fa-save mr-1"></i>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Ujian' }}
                </button>
            </div>

        </div>
    </form>

</div>
@endsection
