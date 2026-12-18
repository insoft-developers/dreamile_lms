@extends('crm.master')

@section('content')
<style>
.lms-content {
    margin-left:235px;
    width:calc(100% - 235px);
    padding:90px 35px 40px;
    min-height:calc(100vh - 180px);
    box-sizing:border-box;
    position:relative;
}

@media(max-width:991px) {
    .lms-content {
        margin-left:0;
        width:100%;
        padding:90px 20px 30px;
    }
}

@media(max-width:576px) {
    .lms-content {
        padding:85px 12px 25px;
    }
}

.course-info-card,
.section-card {
    background:#fff;
    border:1px solid #e9edf3;
    border-radius:14px;
    padding:22px;
}

.course-info-image {
    width:150px;
    height:110px;
    object-fit:cover;
    border-radius:10px;
    background:#f1f5f9;
}

.section-card {
    margin-bottom:16px;
}

.section-heading {
    font-size:16px;
    font-weight:700;
    color:#1e293b;
}

.lesson-item {
    padding:14px 15px;
    border:1px solid #edf0f4;
    border-radius:10px;
    margin-top:10px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
}

.lesson-icon {
    width:38px;
    height:38px;
    border-radius:9px;
    background:#eef2ff;
    color:#4f46e5;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
    flex-shrink:0;
}

.lesson-title {
    font-weight:600;
    font-size:14px;
    color:#334155;
}

.lesson-meta {
    color:#64748b;
    font-size:12px;
}

.section-number {
    width:35px;
    height:35px;
    border-radius:9px;
    background:#eef2ff;
    color:#4f46e5;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    flex-shrink:0;
}

.form-label {
    font-weight:600;
    font-size:13px;
}

.empty-content {
    text-align:center;
    padding:30px;
    border:1px dashed #cbd5e1;
    border-radius:10px;
    color:#64748b;
}

.modal-content {
    border:0;
    border-radius:14px;
}

.modal-header {
    border-bottom:1px solid #edf0f4;
}

.modal-footer {
    border-top:1px solid #edf0f4;
}
</style>

<div class="lms-content">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <a href="{{ route('teacher.courses.index') }}"
               class="text-decoration-none small text-muted mb-2 d-inline-block">
                <i class="ri-arrow-left-line"></i> Kembali ke Kursus Saya
            </a>

            <h3 class="fw-bold mb-1">Kelola Kursus</h3>
            <p class="text-muted mb-0">
                Kelola bab dan materi pembelajaran Anda.
            </p>
        </div>

        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            {{ $course->sections->count() }} Bab
        </span>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="ri-checkbox-circle-line me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI KURSUS --}}
    <div class="course-info-card mb-4">

        <div class="d-flex gap-3 flex-wrap align-items-center">

            @php
                $courseImage = $course->list_image
                    ?: ($course->thumbnail ?: $course->detail_image);
            @endphp

            @if($courseImage)
                <img src="{{ asset('storage/' . $courseImage) }}"
                     class="course-info-image"
                     alt="{{ $course->title }}">
            @else
                <div class="course-info-image d-flex align-items-center justify-content-center">
                    <i class="ri-book-open-line fs-1 text-muted"></i>
                </div>
            @endif

            <div class="flex-grow-1">

                <div class="d-flex flex-wrap gap-2 mb-2">

                    <span class="badge bg-primary-subtle text-primary">
                        {{ $course->category->name ?? 'Tanpa Kategori' }}
                    </span>

                    @if($course->status === 'published')
                        <span class="badge bg-success-subtle text-success">Published</span>
                    @elseif($course->status === 'draft')
                        <span class="badge bg-warning-subtle text-warning">Draft</span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary">Archived</span>
                    @endif

                </div>

                <h4 class="fw-bold mb-2">{{ $course->title }}</h4>

                <p class="text-muted small mb-2">
                    {{ $course->description ?: 'Tidak ada deskripsi kursus.' }}
                </p>

                <div class="d-flex flex-wrap gap-3 small text-muted">

                    <span>
                        <i class="ri-bar-chart-line"></i>
                        {{ ucfirst($course->level) }}
                    </span>

                    <span>
                        <i class="ri-global-line"></i>
                        {{ $course->language }}
                    </span>

                    <span>
                        <i class="ri-time-line"></i>
                        Akses {{ $course->access_duration_months }} bulan
                    </span>

                </div>

            </div>

        </div>

    </div>

    {{-- HEADER MATERI --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

        <div>
            <h4 class="fw-bold mb-1">Kurikulum Kursus</h4>
            <p class="text-muted small mb-0">
                Atur urutan bab dan materi pembelajaran.
            </p>
        </div>

        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahSection">
            <i class="ri-add-line me-1"></i>
            Tambah Bab
        </button>

    </div>

    {{-- DAFTAR SECTION --}}
    @forelse($course->sections as $sectionIndex => $section)

        <div class="section-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div class="d-flex align-items-center gap-3">

                    <div class="section-number">
                        {{ $sectionIndex + 1 }}
                    </div>

                    <div>
                        <div class="section-heading">
                            {{ $section->title }}
                        </div>

                        <div class="lesson-meta">
                            {{ $section->lessons->count() }} Materi

                            @if($section->description)
                                · {{ $section->description }}
                            @endif
                        </div>
                    </div>

                </div>

                <div class="d-flex gap-2 flex-wrap">

                    <button type="button"
                            class="btn btn-sm btn-outline-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalTambahLesson{{ $section->id }}">
                        <i class="ri-add-line"></i>
                        Materi
                    </button>

                    <button type="button"
                            class="btn btn-sm btn-outline-secondary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditSection{{ $section->id }}">
                        <i class="ri-edit-line"></i>
                    </button>

                    <form action="{{ route('teacher.courses.sections.destroy', [$course->id, $section->id]) }}"
                          method="POST"
                          onsubmit="return confirm('Hapus bab beserta seluruh materinya?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="ri-delete-bin-line"></i>
                        </button>

                    </form>

                </div>

            </div>

            {{-- DAFTAR LESSON --}}
            @forelse($section->lessons as $lessonIndex => $lesson)

                @php
                    $lessonIcon = [
                        'video' => 'ri-video-line',
                        'article' => 'ri-file-text-line',
                        'file' => 'ri-file-download-line',
                    ][$lesson->type] ?? 'ri-file-line';
                @endphp

                <div class="lesson-item">

                    <div class="d-flex align-items-center gap-3">

                        <div class="lesson-icon">
                            <i class="{{ $lessonIcon }}"></i>
                        </div>

                        <div>

                            <div class="lesson-title">
                                {{ $lessonIndex + 1 }}. {{ $lesson->title }}
                            </div>

                            <div class="lesson-meta">

                                {{ ucfirst($lesson->type) }}

                                @if($lesson->duration_minutes)
                                    · {{ $lesson->duration_minutes }} menit
                                @endif

                                @if($lesson->is_preview)
                                    · <span class="text-success fw-semibold">Preview</span>
                                @endif

                                @if($lesson->file_path)
                                    · File tersedia
                                @endif

                            </div>

                        </div>

                    </div>

                    <div class="d-flex gap-2">

                        <button type="button"
                                class="btn btn-sm btn-outline-secondary"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditLesson{{ $lesson->id }}">
                            <i class="ri-edit-line"></i>
                        </button>

                        <form action="{{ route('teacher.courses.lessons.destroy', [$course->id, $section->id, $lesson->id]) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus materi ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="ri-delete-bin-line"></i>
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="empty-content mt-3">
                    <i class="ri-file-list-3-line fs-3"></i>
                    <p class="mb-0 mt-2">Belum ada materi pada bab ini.</p>
                </div>

            @endforelse

        </div>

        {{-- MODAL EDIT SECTION --}}
        <div class="modal fade" id="modalEditSection{{ $section->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">

                    <form action="{{ route('teacher.courses.sections.update', [$course->id, $section->id]) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Edit Bab</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label">Nama Bab</label>
                                <input type="text"
                                       name="title"
                                       class="form-control"
                                       value="{{ $section->title }}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description"
                                          class="form-control"
                                          rows="3">{{ $section->description }}</textarea>
                            </div>

                            <div>
                                <label class="form-label">Urutan</label>
                                <input type="number"
                                       name="sort_order"
                                       class="form-control"
                                       min="0"
                                       value="{{ $section->sort_order }}">
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        {{-- MODAL TAMBAH LESSON --}}
        <div class="modal fade" id="modalTambahLesson{{ $section->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <form action="{{ route('teacher.courses.lessons.store', [$course->id, $section->id]) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Tambah Materi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label">Judul Materi</label>
                                <input type="text"
                                       name="title"
                                       class="form-control"
                                       required
                                       placeholder="Masukkan judul materi">
                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jenis Materi</label>
                                    <select name="type"
                                            class="form-select lesson-type"
                                            data-target="add{{ $section->id }}"
                                            required>
                                        <option value="video">Video</option>
                                        <option value="article">Artikel</option>
                                        <option value="file">File</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Durasi (Menit)</label>
                                    <input type="number"
                                           name="duration_minutes"
                                           class="form-control"
                                           min="0"
                                           value="0">
                                </div>

                            </div>

                            <div class="mb-3 lesson-video"
                                 id="video-add{{ $section->id }}">

                                <label class="form-label">URL Video</label>
                                <input type="text"
                                       name="video_url"
                                       class="form-control"
                                       placeholder="Masukkan URL video">

                            </div>

                            <div class="mb-3 lesson-content"
                                 id="content-add{{ $section->id }}"
                                 style="display:none">

                                <label class="form-label">Isi Artikel / Konten</label>
                                <textarea name="content"
                                          class="form-control"
                                          rows="6"
                                          placeholder="Tuliskan materi pembelajaran..."></textarea>

                            </div>

                            <div class="mb-3 lesson-file"
                                 id="file-add{{ $section->id }}"
                                 style="display:none">

                                <label class="form-label">Upload File</label>
                                <input type="file"
                                       name="file"
                                       class="form-control">

                                <small class="text-muted">
                                    Maksimal ukuran file 50 MB.
                                </small>

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Urutan Materi</label>
                                <input type="number"
                                       name="sort_order"
                                       class="form-control"
                                       min="0"
                                       value="0">
                            </div>

                            <div class="form-check">
                                <input type="checkbox"
                                       name="is_preview"
                                       value="1"
                                       class="form-check-input"
                                       id="previewAdd{{ $section->id }}">

                                <label class="form-check-label"
                                       for="previewAdd{{ $section->id }}">
                                    Materi dapat diakses sebagai Preview
                                </label>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Simpan Materi
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        {{-- MODAL EDIT LESSON --}}
        @foreach($section->lessons as $lesson)

            <div class="modal fade" id="modalEditLesson{{ $lesson->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                        <form action="{{ route('teacher.courses.lessons.update', [$course->id, $section->id, $lesson->id]) }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Edit Materi</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <div class="mb-3">
                                    <label class="form-label">Judul Materi</label>
                                    <input type="text"
                                           name="title"
                                           class="form-control"
                                           value="{{ $lesson->title }}"
                                           required>
                                </div>

                                <div class="row">

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jenis Materi</label>
                                        <select name="type"
                                                class="form-select lesson-type"
                                                data-target="edit{{ $lesson->id }}"
                                                required>

                                            <option value="video" @selected($lesson->type === 'video')>
                                                Video
                                            </option>

                                            <option value="article" @selected($lesson->type === 'article')>
                                                Artikel
                                            </option>

                                            <option value="file" @selected($lesson->type === 'file')>
                                                File
                                            </option>

                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Durasi (Menit)</label>
                                        <input type="number"
                                               name="duration_minutes"
                                               class="form-control"
                                               min="0"
                                               value="{{ $lesson->duration_minutes }}">
                                    </div>

                                </div>

                                <div class="mb-3 lesson-video"
                                     id="video-edit{{ $lesson->id }}"
                                     style="{{ $lesson->type === 'video' ? '' : 'display:none' }}">

                                    <label class="form-label">URL Video</label>
                                    <input type="text"
                                           name="video_url"
                                           class="form-control"
                                           value="{{ $lesson->video_url }}">

                                </div>

                                <div class="mb-3 lesson-content"
                                     id="content-edit{{ $lesson->id }}"
                                     style="{{ $lesson->type === 'article' ? '' : 'display:none' }}">

                                    <label class="form-label">Isi Artikel / Konten</label>
                                    <textarea name="content"
                                              class="form-control"
                                              rows="6">{{ $lesson->content }}</textarea>

                                </div>

                                <div class="mb-3 lesson-file"
                                     id="file-edit{{ $lesson->id }}"
                                     style="{{ $lesson->type === 'file' ? '' : 'display:none' }}">

                                    <label class="form-label">Upload File Baru</label>

                                    @if($lesson->file_path)
                                        <div class="mb-2">
                                            <a href="{{ asset('storage/' . $lesson->file_path) }}"
                                               target="_blank"
                                               class="small">
                                                <i class="ri-file-line"></i>
                                                Lihat file saat ini
                                            </a>
                                        </div>
                                    @endif

                                    <input type="file"
                                           name="file"
                                           class="form-control">

                                    <small class="text-muted">
                                        Kosongkan jika tidak ingin mengganti file.
                                    </small>

                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Urutan Materi</label>
                                    <input type="number"
                                           name="sort_order"
                                           class="form-control"
                                           min="0"
                                           value="{{ $lesson->sort_order }}">
                                </div>

                                <div class="form-check">
                                    <input type="checkbox"
                                           name="is_preview"
                                           value="1"
                                           class="form-check-input"
                                           id="previewEdit{{ $lesson->id }}"
                                           @checked($lesson->is_preview)>

                                    <label class="form-check-label"
                                           for="previewEdit{{ $lesson->id }}">
                                        Materi dapat diakses sebagai Preview
                                    </label>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                    Batal
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    Simpan Perubahan
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

        @endforeach

    @empty

        <div class="bg-white rounded-3 border text-center p-5">
            <i class="ri-book-open-line fs-1 text-muted"></i>
            <h5 class="mt-3">Belum Ada Bab</h5>
            <p class="text-muted">
                Mulai susun kurikulum dengan menambahkan bab pertama.
            </p>

            <button type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambahSection">
                <i class="ri-add-line me-1"></i>
                Tambah Bab Pertama
            </button>
        </div>

    @endforelse

</div>

{{-- MODAL TAMBAH SECTION --}}
<div class="modal fade" id="modalTambahSection" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('teacher.courses.sections.store', $course->id) }}"
                  method="POST">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Bab Kursus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Bab</label>
                        <input type="text"
                               name="title"
                               class="form-control"
                               placeholder="Contoh: Pengenalan"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Bab</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="3"></textarea>
                    </div>

                    <div>
                        <label class="form-label">Urutan</label>
                        <input type="number"
                               name="sort_order"
                               class="form-control"
                               min="0"
                               value="{{ $course->sections->count() + 1 }}">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Simpan Bab
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.lesson-type').forEach(function (select) {

        function updateFields() {
            const target = select.dataset.target;
            const type = select.value;

            const video = document.getElementById('video-' + target);
            const content = document.getElementById('content-' + target);
            const file = document.getElementById('file-' + target);

            if (video) video.style.display = type === 'video' ? 'block' : 'none';
            if (content) content.style.display = type === 'article' ? 'block' : 'none';
            if (file) file.style.display = type === 'file' ? 'block' : 'none';
        }

        select.addEventListener('change', updateFields);
        updateFields();

    });

});
</script>
@endsection
