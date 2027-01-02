@extends('crm.master')

@section('content')
<style>
    .nowrap {
        white-space: nowrap !important;
    }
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

    .lms-content .card {
        border: 1px solid #e9edf3;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .025);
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
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Kelas</h4>
            <p class="text-muted mb-0">Kelola kelas, dosen pengajar, dan kapasitas mahasiswa</p>
        </div>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="ri-add-line me-1"></i> Tambah Kelas
        </button>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Total Kelas</div>
                <div class="lms-stat-value">{{ $totalClasses }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Kelas Aktif</div>
                <div class="lms-stat-value text-success">{{ $activeClasses }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lms-stat">
                <div class="lms-stat-label">Kelas Nonaktif</div>
                <div class="lms-stat-value text-secondary">{{ $inactiveClasses }}</div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('lms.admin.kelas.index') }}">
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari kode atau nama kelas..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button class="btn btn-primary flex-fill" type="submit">
                            <i class="ri-search-line"></i> Cari
                        </button>
                        <a href="{{ route('lms.admin.kelas.index') }}" class="btn btn-light">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table lms-table table-hover align-middle nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Kode</th>
                            <th>Nama Kelas</th>
                            <th>Dosen</th>
                            <th>Semester</th>
                            <th>Tahun Akademik</th>
                            <th>Kuota</th>
                            <th>Siswa</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classes as $index => $kelas)
                        <tr>
                            <td>{{ $classes->firstItem() + $index }}</td>
                            <td>
                                @if($kelas->image)
                                <img src="{{ asset('storage/' . $kelas->image) }}"
                                    width="75"
                                    height="50"
                                    style="object-fit: cover; border-radius: 6px;">
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td><span class="fw-semibold">{{ $kelas->code }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $kelas->name }}</div>
                                @if($kelas->description)
                                <small class="text-muted">{{ Str::limit($kelas->description, 55) }}</small>
                                @endif
                            </td>
                            <td>{{ $kelas->teacher->name ?? '-' }}</td>
                            <td>{{ $kelas->semester ?? '-' }}</td>
                            <td>{{ $kelas->academic_year ?? '-' }}</td>
                            <td>{{ $kelas->quota }} mahasiswa</td>
                            <td>{{ $kelas->activeStudents->count() ?? 0 }} mahasiswa</td>
                            <td>
                                @if($kelas->is_active)
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        onclick="editKelas(this)"
                                        data-id="{{ $kelas->id }}"
                                        data-code="{{ $kelas->code }}"
                                        data-image="{{ $kelas->image ? asset('storage/' . $kelas->image) : '' }}"
                                        data-name="{{ $kelas->name }}"
                                        data-teacher="{{ $kelas->teacher_id }}"
                                        data-semester="{{ $kelas->semester }}"
                                        data-year="{{ $kelas->academic_year }}"
                                        data-quota="{{ $kelas->quota }}"
                                        data-description="{{ $kelas->description }}">
                                        <i class="ri-edit-line"></i>
                                    </button>

                                    <form method="POST" action="{{ route('lms.admin.kelas.toggle', $kelas->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-warning" type="submit"
                                            title="Aktif/Nonaktif">
                                            <i class="ri-toggle-line"></i>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('lms.admin.kelas.destroy', $kelas->id) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                 <!--    <a href="{{ route('lms.admin.materi.index', $kelas->id) }}"
                                        class="btn btn-sm btn-outline-success"
                                        title="Kelola Materi">
                                        <i class="ri-book-open-line"></i>
                                    </a> -->
                                    <a href="{{ route('lms.admin.peserta.index', $kelas->id) }}"
                                        class="btn btn-sm btn-outline-success"
                                        title="Kelola Peserta">
                                        <i class="ri-group-line"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-5">
                                Belum ada data kelas.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $classes->links() }}
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">

        <form method="POST"
            action="{{ route('lms.admin.kelas.store') }}"
            class="modal-content"
            enctype="multipart/form-data">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title">Tambah Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @include('lms.kelas.form')
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Kelas</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST"
            id="formEdit"
            class="modal-content"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @include('lms.kelas.form', ['edit' => true])
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        ['add_image', 'edit_image'].forEach(function(id) {

            const input = document.getElementById(id);
            const preview = document.getElementById(id + '_preview');

            if (!input || !preview) return;

            input.addEventListener('change', function() {

                if (this.files && this.files[0]) {
                    preview.src = URL.createObjectURL(this.files[0]);
                    preview.style.display = 'block';
                }
            });
        });

    });

    function editKelas(button) {
        const data = button.dataset;
        const form = document.getElementById('formEdit');

        form.action = `/lms/admin/kelas/${data.id}`;

        form.querySelector('[name="code"]').value = data.code || '';
        form.querySelector('[name="name"]').value = data.name || '';
        form.querySelector('[name="teacher_id"]').value = data.teacher || '';
        form.querySelector('[name="semester"]').value = data.semester || '';
        form.querySelector('[name="academic_year"]').value = data.year || '';
        form.querySelector('[name="quota"]').value = data.quota || 30;
        form.querySelector('[name="description"]').value = data.description || '';
        // Preview gambar lama
        const imagePreview = document.getElementById('edit_image_preview');
        const imageInput = document.getElementById('edit_image');

        imageInput.value = '';

        if (data.image) {
            imagePreview.src = data.image;
            imagePreview.style.display = 'block';
        } else {
            imagePreview.src = '';
            imagePreview.style.display = 'none';
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEdit')).show();
    }
</script>
@endpush