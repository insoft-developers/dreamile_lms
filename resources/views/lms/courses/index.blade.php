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

    .lms-stat {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .lms-stat-label {
        color: #7b8494;
        font-size: 13px;
    }

    .lms-stat-value {
        font-size: 26px;
        font-weight: 700;
        margin-top: 8px;
        color: #202938;
    }

    .lms-content .card {
        border: 1px solid #e9edf3;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .025);
    }

    .lms-table th {
        background: #f8f9fc;
        color: #687386;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .lms-table td {
        vertical-align: middle;
        font-size: 13px;
    }

    .course-thumb {
        width: 75px;
        height: 55px;
        object-fit: cover;
        border-radius: 8px;
        background: #f1f3f5;
    }

    .course-title {
        font-weight: 600;
        color: #263244;
    }

    .lms-content .form-label {
        font-size: 13px;
        font-weight: 600;
    }

    .lms-content .form-control,
    .lms-content .form-select {
        font-size: 13px;
    }

    .modal-content {
        border: none;
        border-radius: 14px;
    }

    .image-preview {
        width: 100%;
        max-height: 150px;
        object-fit: cover;
        border-radius: 9px;
        display: none;
        margin-top: 10px;
    }

    /* Scroll modal Course */
    #modalCourse .modal-dialog {
        height: calc(100% - 1rem);
        max-height: calc(100% - 1rem);
    }

    #modalCourse .modal-content {
        height: 100%;
        overflow: hidden;
    }

    #modalCourse .modal-content>form {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 0;
    }

    #modalCourse .modal-header,
    #modalCourse .modal-footer {
        flex-shrink: 0;
    }

    #modalCourse .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
    }

    @media (max-width: 576px) {
        #modalCourse .modal-dialog {
            height: calc(100% - 0.5rem);
            max-height: calc(100% - 0.5rem);
            margin: 0.25rem;
        }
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

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Course</h4>
            <p class="text-muted mb-0">
                Kelola course, kategori, dosen pengampu, dan harga pembelajaran.
            </p>
        </div>
        <button type="button" class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalCourse">
            <i class="ri-add-line me-1"></i> Tambah Course
        </button>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data yang dimasukkan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="lms-stat">
                <div class="lms-stat-label">Total Course</div>
                <div class="lms-stat-value">{{ $totalCourses }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="lms-stat">
                <div class="lms-stat-label">Published</div>
                <div class="lms-stat-value text-success">{{ $publishedCourses }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="lms-stat">
                <div class="lms-stat-label">Draft</div>
                <div class="lms-stat-value text-warning">{{ $draftCourses }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="lms-stat">
                <div class="lms-stat-label">Archived</div>
                <div class="lms-stat-value text-secondary">{{ $archivedCourses }}</div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('lms.admin.courses.index') }}">
                <div class="row g-2">

                    <div class="col-md-5">
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama course..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="category_id" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-primary flex-fill">
                            <i class="ri-search-line"></i> Cari
                        </button>

                        <a href="{{ route('lms.admin.courses.index') }}"
                            class="btn btn-light">
                            <i class="ri-refresh-line"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABEL COURSE --}}
    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Daftar Course</h6>
                <small class="text-muted">
                    {{ $courses->total() }} course
                </small>
            </div>

            <div class="table-responsive">
                <table class="table table-hover lms-table align-middle">
                    <thead>
                        <tr>
                            <th width="55">No</th>
                            <th>Course</th>
                            <th>Kategori</th>
                            <th>Dosen</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th width="125">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($courses as $index => $course)
                        <tr>
                            <td>
                                {{ $courses->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($course->thumbnail)
                                    <img src="{{ asset('storage/'.$course->thumbnail) }}"
                                        class="course-thumb"
                                        alt="{{ $course->title }}">
                                    @else
                                    <div class="course-thumb d-flex align-items-center justify-content-center">
                                        <i class="ri-image-line fs-4 text-muted"></i>
                                    </div>
                                    @endif

                                    <div>
                                        <div class="course-title">
                                            {{ $course->title }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $course->level }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                {{ $course->category->name ?? '-' }}
                            </td>

                            <td>
                                {{ $course->teacher->name ?? 'Belum ditentukan' }}
                            </td>

                            <td>
                                @if($course->discount_price !== null)
                                <div class="text-muted text-decoration-line-through small">
                                    Rp{{ number_format($course->price, 0, ',', '.') }}
                                </div>
                                <strong class="text-success">
                                    Rp{{ number_format($course->discount_price, 0, ',', '.') }}
                                </strong>
                                @else
                                <strong>
                                    Rp{{ number_format($course->price, 0, ',', '.') }}
                                </strong>
                                @endif
                            </td>

                            <td>
                                @if($course->status === 'published')
                                <span class="badge bg-success">Published</span>
                                @elseif($course->status === 'draft')
                                <span class="badge bg-warning text-dark">Draft</span>
                                @else
                                <span class="badge bg-secondary">Archived</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1">

                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalCourse"
                                        data-course="{{ json_encode([
                                            'id' => $course->id,
                                            'category_id' => $course->category_id,
                                            'teacher_id' => $course->teacher_id,
                                            'title' => $course->title,
                                            'description' => $course->description,
                                            'what_you_learn' => $course->what_you_learn,
                                            'price' => $course->price,
                                            'discount_price' => $course->discount_price,
                                            'level' => $course->level,
                                            'language' => $course->language,
                                            'access_duration_months' => $course->access_duration_months,
                                            'status' => $course->status,
                                            'sort_order' => $course->sort_order,
                                            'thumbnail' => $course->thumbnail,
                                            'list_image' => $course->list_image,
                                            'detail_image' => $course->detail_image,

                                        ]) }}">
                                        <i class="ri-edit-line"></i>
                                    </button>
                                    <form method="POST"
                                        action="{{ route('lms.admin.courses.destroy', $course->id) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus course ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="ri-book-open-line fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Belum ada course.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $courses->links() }}
            </div>

        </div>
    </div>

</div>

@include('lms.courses.form')


<script>
    document.addEventListener('DOMContentLoaded', function() {

        const modalElement = document.getElementById('modalCourse');

        // Reset form ketika modal tambah dibuka
        modalElement.addEventListener('show.bs.modal', function(event) {

            const button = event.relatedTarget;

            // Jika tombol Tambah Course
            if (button && button.dataset.action === 'create') {
                resetCourseForm();
            }

        });

        // Fungsi reset form
        function resetCourseForm() {
            const form = document.getElementById('formCourse');

            form.reset();

            form.action = @json(route('lms.admin.courses.store'));

            document.getElementById('formMethod').value = 'POST';
            document.getElementById('modalTitle').innerText = 'Tambah Course';

            document.getElementById('course_language').value = 'Indonesia';
            document.getElementById('course_access').value = '6';
            document.getElementById('course_level').value = 'beginner';
            document.getElementById('course_status').value = 'draft';
            document.getElementById('course_sort_order').value = '0';

            document.getElementById('course_thumbnail').required = true;

            document.getElementById('previewThumbnail').src = '';
            document.getElementById('previewThumbnail').style.display = 'none';

            document.getElementById('previewDetail').src = '';
            document.getElementById('previewDetail').style.display = 'none';
        }

        // Preview gambar
        document.querySelectorAll('.course-image-input').forEach(function(input) {
            input.addEventListener('change', function() {
                const preview = document.getElementById(this.dataset.preview);

                if (this.files && this.files[0]) {
                    preview.src = URL.createObjectURL(this.files[0]);
                    preview.style.display = 'block';
                }
            });
        });

    });
</script>

@endsection