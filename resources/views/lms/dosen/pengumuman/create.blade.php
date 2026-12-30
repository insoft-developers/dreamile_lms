@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
        box-sizing: border-box;
    }

    .announcement-form-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        padding: 28px;
    }

    .announcement-page-title {
        margin-bottom: 25px;
    }

    .announcement-page-title h4 {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .announcement-page-title p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 13px;
    }

    .form-control,
    .form-select {
        border-radius: 8px;
        border-color: #dfe5ee;
        font-size: 13px;
        padding: 11px 13px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #6478d2;
        box-shadow: 0 0 0 3px rgba(64,85,181,.1);
    }

    .target-option {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        transition: .2s;
        height: 100%;
    }

    .target-option:hover {
        border-color: #6478d2;
        background: #f8faff;
    }

    .target-option:has(input:checked) {
        border-color: #4055b5;
        background: #f5f7ff;
    }

    .target-option input {
        width: 17px;
        height: 17px;
        accent-color: #4055b5;
        flex-shrink: 0;
    }

    .target-option strong {
        display: block;
        color: #334155;
        font-size: 13px;
        margin-bottom: 3px;
    }

    .target-option small {
        color: #94a3b8;
        font-size: 11px;
    }

    .class-selection {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
        margin-top: 15px;
    }

    .class-selection.show {
        display: block;
    }

    .class-checkbox {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 11px 13px;
        margin-bottom: 8px;
    }

    .class-checkbox:last-child {
        margin-bottom: 0;
    }

    .class-checkbox label {
        font-size: 13px;
        color: #334155;
        cursor: pointer;
    }

    .form-actions {
        border-top: 1px solid #edf0f5;
        margin-top: 25px;
        padding-top: 20px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn-save {
        background: #4055b5;
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-save:hover {
        background: #34469c;
        color: white;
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

        .announcement-form-card {
            padding: 18px;
        }
    }
</style>

<div class="lms-content">

    <div class="announcement-page-title">
        <h4>Buat Pengumuman</h4>
        <p>Buat informasi atau pengumuman untuk mahasiswa Anda.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data Anda:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teacher.pengumuman.store') }}"
          method="POST">

        @csrf

        <div class="announcement-form-card">

            <div class="mb-4">
                <label class="form-label">Judul Pengumuman *</label>

                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title') }}"
                       placeholder="Contoh: Perubahan Jadwal Perkuliahan"
                       required>
            </div>

            <div class="mb-4">

                <label class="form-label">
                    Tujuan Pengumuman *
                </label>

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="target-option">
                            <input type="radio"
                                   name="target_type"
                                   value="all"
                                   {{ old('target_type', 'all') == 'all' ? 'checked' : '' }}>

                            <div>
                                <strong>Semua Kelas</strong>
                                <small>Seluruh mahasiswa di kelas yang Anda ampu.</small>
                            </div>
                        </label>
                    </div>

                    <div class="col-md-4">
                        <label class="target-option">
                            <input type="radio"
                                   name="target_type"
                                   value="selected"
                                   {{ old('target_type') == 'selected' ? 'checked' : '' }}>

                            <div>
                                <strong>Beberapa Kelas</strong>
                                <small>Pilih lebih dari satu kelas.</small>
                            </div>
                        </label>
                    </div>

                    <div class="col-md-4">
                        <label class="target-option">
                            <input type="radio"
                                   name="target_type"
                                   value="selected"
                                   {{ old('target_single') ? 'checked' : '' }}>

                            <div>
                                <strong>Satu Kelas</strong>
                                <small>Pilih satu kelas tertentu.</small>
                            </div>
                        </label>
                    </div>

                </div>

                <input type="hidden"
                       id="selection_mode"
                       name="selection_mode"
                       value="{{ old('selection_mode', 'multiple') }}">

                <div class="class-selection" id="classSelection">

                    <label class="form-label">
                        Pilih Kelas Penerima *
                    </label>

                    <p class="text-muted small">
                        Centang kelas yang akan menerima pengumuman.
                    </p>

                    @forelse($kelas as $item)
                        <div class="class-checkbox">
                            <label class="d-flex align-items-center gap-2">

                                <input type="checkbox"
                                       name="class_ids[]"
                                       value="{{ $item->id }}"
                                       class="class-check"
                                       {{ in_array($item->id, old('class_ids', [])) ? 'checked' : '' }}>

                                <span>
                                    <strong>{{ $item->name }}</strong>

                                    @if($item->code)
                                        <small class="text-muted">
                                            ({{ $item->code }})
                                        </small>
                                    @endif
                                </span>

                            </label>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Belum ada kelas aktif yang Anda ampu.
                        </p>
                    @endforelse

                </div>

            </div>

            <div class="mb-4">
                <label class="form-label">Isi Pengumuman *</label>

                <textarea name="content"
                          class="form-control"
                          rows="8"
                          placeholder="Tuliskan isi pengumuman di sini..."
                          required>{{ old('content') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Status Pengumuman *</label>

                <select name="status" class="form-select" required>
                    <option value="draft"
                        {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                        Simpan sebagai Draft
                    </option>

                    <option value="published"
                        {{ old('status') == 'published' ? 'selected' : '' }}>
                        Publikasikan Sekarang
                    </option>
                </select>

                <small class="text-muted">
                    Pengumuman draft belum ditampilkan kepada mahasiswa.
                </small>
            </div>

            <div class="form-actions">

                <a href="{{ route('teacher.pengumuman') }}"
                   class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn-save">
                    <i class="ri-save-line me-1"></i>
                    Simpan Pengumuman
                </button>

            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const radios = document.querySelectorAll('input[name="target_type"]');
    const selectionMode = document.getElementById('selection_mode');
    const classSelection = document.getElementById('classSelection');
    const classChecks = document.querySelectorAll('.class-check');

    const multipleRadio = document.querySelector(
        '.target-option:nth-child(2) input'
    );

    const singleRadio = document.querySelector(
        '.target-option:nth-child(3) input'
    );

    function updateTarget() {

        const selected = document.querySelector(
            'input[name="target_type"]:checked'
        );

        if (!selected || selected.value === 'all') {
            classSelection.classList.remove('show');
            classChecks.forEach(item => {
                item.required = false;
                item.disabled = false;
            });
            return;
        }

        classSelection.classList.add('show');

        const isSingle = selected === singleRadio;

        selectionMode.value = isSingle ? 'single' : 'multiple';

        classChecks.forEach(item => {
            item.disabled = false;
            item.required = false;
        });

        if (isSingle) {
            const checked = document.querySelector('.class-check:checked');

            if (checked) {
                classChecks.forEach(item => {
                    if (item !== checked) item.checked = false;
                });
            }
        }
    }

    radios.forEach(radio => {
        radio.addEventListener('change', updateTarget);
    });

    classChecks.forEach(item => {
        item.addEventListener('change', function () {
            if (selectionMode.value === 'single' && this.checked) {
                classChecks.forEach(other => {
                    if (other !== this) other.checked = false;
                });
            }
        });
    });

    updateTarget();

});
</script>

@endsection
