
@extends('crm.master')

@section('content')
<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
        box-sizing: border-box;
        position: relative;
    }

    .assignment-form-card {
        background: #fff;
        border: 1px solid #e8eaf0;
        border-radius: 12px;
        padding: 28px;
        max-width: 900px;
        box-shadow: 0 4px 15px rgba(0,0,0,.04);
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control {
        min-height: 43px;
    }

    textarea.form-control {
        min-height: 120px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 25px;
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

        .assignment-form-card {
            padding: 18px;
        }
    }
</style>

<div class="lms-content">

    <div class="mb-4">
        <a href="{{ $type === 'assignment'
            ? route('teacher.tugas.index', $kelas->id)
            : route('teacher.ujian.index', $kelas->id) }}"
           class="btn btn-light mb-3">
            <i class="ri-arrow-left-line"></i> Kembali
        </a>

        <h4 class="fw-bold mb-1">
            {{ $assignment ? 'Edit' : 'Tambah' }} {{ $judul }}
        </h4>

        <div class="text-muted">
            Kelas: {{ $kelas->name }} ({{ $kelas->code }})
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang diisi:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="assignment-form-card">

        <form method="POST"
              action="{{ $assignment
                ? ($type === 'assignment'
                    ? route('teacher.tugas.update', [$kelas->id, $assignment->id])
                    : route('teacher.ujian.update', [$kelas->id, $assignment->id]))
                : ($type === 'assignment'
                    ? route('teacher.tugas.store', $kelas->id)
                    : route('teacher.ujian.store', $kelas->id)) }}">

            @csrf

            @if($assignment)
                @method('PUT')
            @endif

            <div class="mb-4">
                <label class="form-label">Judul {{ $judul }}</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $assignment->title ?? '') }}"
                       placeholder="Masukkan judul {{ strtolower($judul) }}"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Deskripsi / Petunjuk</label>
                <textarea name="description"
                          class="form-control"
                          placeholder="Tuliskan petunjuk pengerjaan...">{{ old('description', $assignment->description ?? '') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="datetime-local"
                           name="start_at"
                           class="form-control"
                           value="{{ old('start_at', $assignment?->start_at?->format('Y-m-d\TH:i')) }}">
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label">
                        {{ $type === 'quiz' ? 'Batas Akhir Ujian' : 'Deadline Tugas' }}
                    </label>
                    <input type="datetime-local"
                           name="deadline_at"
                           class="form-control"
                           value="{{ old('deadline_at', $assignment?->deadline_at?->format('Y-m-d\TH:i')) }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Durasi (Menit)</label>
                    <input type="number"
                           name="duration_minutes"
                           class="form-control"
                           min="1"
                           value="{{ old('duration_minutes', $assignment->duration_minutes ?? '') }}"
                           placeholder="Contoh: 60">

                    <small class="text-muted">
                        Kosongkan jika tidak menggunakan batas durasi.
                    </small>
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label">Nilai Maksimal</label>
                    <input type="number"
                           name="max_score"
                           class="form-control"
                           min="0.01"
                           step="0.01"
                           value="{{ old('max_score', $assignment->max_score ?? 100) }}"
                           required>
                </div>
            </div>

            <div class="mb-3">
                <div class="form-check form-switch">
                    <input type="checkbox"
                           class="form-check-input"
                           id="is_published"
                           name="is_published"
                           value="1"
                           @checked(old('is_published', $assignment->is_published ?? false))>

                    <label class="form-check-label fw-semibold" for="is_published">
                        Publikasikan {{ strtolower($judul) }}
                    </label>
                </div>

                <small class="text-muted">
                    Jika tidak dicentang, {{ strtolower($judul) }} akan disimpan sebagai draft.
                </small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line me-1"></i>
                    {{ $assignment ? 'Simpan Perubahan' : 'Simpan ' . $judul }}
                </button>

                <a href="{{ $type === 'assignment'
                    ? route('teacher.tugas.index', $kelas->id)
                    : route('teacher.ujian.index', $kelas->id) }}"
                   class="btn btn-light">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
