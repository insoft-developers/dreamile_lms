@extends('crm.master')

@section('content')
@php
    $selectedClassIds = old(
        'class_ids',
        $announcement->classes->pluck('id')->toArray()
    );

    $selectionMode = old(
        'selection_mode',
        count($selectedClassIds) === 1 ? 'single' : 'multiple'
    );

    $isSelected = old('target_type', $announcement->target_type) === 'selected';
@endphp

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
    }

    .announcement-card {
        background: #fff;
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 3px 18px rgba(0,0,0,.04);
    }

    .page-title {
        font-size: 23px;
        font-weight: 700;
        color: #26345d;
        margin-bottom: 5px;
    }

    .form-label {
        font-weight: 600;
        color: #344054;
    }

    .form-control,
    .form-select {
        border-radius: 9px;
        padding: 11px 13px;
    }

    .target-option {
        display: block;
        border: 1px solid #e1e5ee;
        border-radius: 10px;
        padding: 15px;
        cursor: pointer;
        height: 100%;
        transition: .2s;
    }

    .target-option:has(input:checked) {
        border-color: #4055b5;
        background: #f3f5ff;
    }

    .target-option input {
        margin-right: 7px;
    }

    .class-selection {
        display: none;
        background: #f8f9fc;
        border: 1px solid #e5e8f0;
        padding: 18px;
        border-radius: 10px;
        margin-top: 15px;
    }

    .class-item {
        background: #fff;
        border: 1px solid #e5e8f0;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 8px;
    }

    .btn-primary-custom {
        background: #4055b5;
        border: none;
        color: #fff;
        padding: 11px 20px;
        border-radius: 9px;
    }

    .btn-primary-custom:hover {
        background: #30449f;
        color: #fff;
    }

    @media(max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 85px 20px 30px;
        }
    }

    @media(max-width: 576px) {
        .announcement-card {
            padding: 18px;
        }
    }
</style>

<div class="lms-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="page-title">Edit Pengumuman</h3>
            <p class="text-muted mb-0">
                Ubah informasi dan tujuan pengumuman.
            </p>
        </div>

        <a href="{{ route('teacher.pengumuman') }}"
           class="btn btn-light border">
            <i class="ri-arrow-left-line"></i> Kembali
        </a>
    </div>

    <div class="announcement-card">

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('teacher.pengumuman.update', $announcement->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">Judul Pengumuman</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $announcement->title) }}"
                       placeholder="Masukkan judul pengumuman"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tujuan Pengumuman</label>
            </div>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="target-option">
                        <input type="radio"
                               name="target_type"
                               value="all"
                               {{ !$isSelected ? 'checked' : '' }}>
                        <strong>Semua Kelas</strong>
                        <div class="small text-muted mt-1">
                            Kirim ke seluruh kelas yang Anda ajar.
                        </div>
                    </label>
                </div>

                <div class="col-md-4">
                    <label class="target-option">
                        <input type="radio"
                               name="target_type"
                               value="selected"
                               class="target-multiple"
                               {{ $isSelected && $selectionMode === 'multiple' ? 'checked' : '' }}>
                        <strong>Beberapa Kelas</strong>
                        <div class="small text-muted mt-1">
                            Pilih lebih dari satu kelas.
                        </div>
                    </label>
                </div>

                <div class="col-md-4">
                    <label class="target-option">
                        <input type="radio"
                               name="target_type"
                               value="selected"
                               class="target-single"
                               {{ $isSelected && $selectionMode === 'single' ? 'checked' : '' }}>
                        <strong>Satu Kelas</strong>
                        <div class="small text-muted mt-1">
                            Kirim hanya ke satu kelas tertentu.
                        </div>
                    </label>
                </div>

            </div>

            <input type="hidden"
                   name="selection_mode"
                   id="selectionMode"
                   value="{{ $selectionMode }}">

            <div class="class-selection" id="classSelection">

                <label class="form-label mb-3">
                    Pilih Kelas Tujuan
                </label>

                @forelse($kelas as $item)
                    <label class="class-item d-flex align-items-center">
                        <input type="checkbox"
                               name="class_ids[]"
                               value="{{ $item->id }}"
                               class="class-checkbox me-3"
                               {{ in_array($item->id, $selectedClassIds) ? 'checked' : '' }}>

                        <div>
                            <strong>{{ $item->name }}</strong>
                            <div class="small text-muted">
                                {{ $item->code ?? '' }}
                            </div>
                        </div>
                    </label>
                @empty
                    <div class="alert alert-warning mb-0">
                        Belum ada kelas aktif yang dapat dipilih.
                    </div>
                @endforelse

                @error('class_ids')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror

            </div>

            <div class="mt-4 mb-4">
                <label class="form-label">Isi Pengumuman</label>
                <textarea name="content"
                          class="form-control"
                          rows="7"
                          placeholder="Tuliskan isi pengumuman..."
                          required>{{ old('content', $announcement->content) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Status Pengumuman</label>
                <select name="status" class="form-select" required>
                    <option value="draft"
                        {{ old('status', $announcement->status) === 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>
                    <option value="published"
                        {{ old('status', $announcement->status) === 'published' ? 'selected' : '' }}>
                        Published
                    </option>
                </select>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('teacher.pengumuman') }}"
                   class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary-custom">
                    <i class="ri-save-line"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const radios = document.querySelectorAll('input[name="target_type"]');
    const multipleRadio = document.querySelector('.target-multiple');
    const singleRadio = document.querySelector('.target-single');
    const selectionMode = document.getElementById('selectionMode');
    const classSelection = document.getElementById('classSelection');
    const checkboxes = document.querySelectorAll('.class-checkbox');

    function updateTarget() {
        const selected = document.querySelector('input[name="target_type"]:checked');

        if (!selected || selected.value === 'all') {
            classSelection.style.display = 'none';
            return;
        }

        classSelection.style.display = 'block';

        selectionMode.value = singleRadio.checked ? 'single' : 'multiple';

        if (singleRadio.checked) {
            const checked = Array.from(checkboxes).filter(item => item.checked);

            if (checked.length > 1) {
                checked.slice(1).forEach(item => item.checked = false);
            }
        }
    }

    radios.forEach(radio => {
        radio.addEventListener('change', updateTarget);
    });

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            if (singleRadio.checked && this.checked) {
                checkboxes.forEach(item => {
                    if (item !== this) item.checked = false;
                });
            }
        });
    });

    updateTarget();
});
</script>
@endsection
