
@php
    $edit = $edit ?? false;
    $prefix = $edit ? 'edit_' : 'add_';
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Kode Kelas <span class="text-danger">*</span></label>
        <input type="text" name="code" class="form-control" maxlength="30"
               placeholder="Contoh: DC-001" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Nama Kelas <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" maxlength="150"
               placeholder="Contoh: Digital Marketing" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Dosen Pengajar</label>
        <select name="teacher_id" class="form-select">
            <option value="">Belum ditentukan</option>
            @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Semester</label>
        <input type="text" name="semester" class="form-control"
               placeholder="Contoh: Semester 1">
    </div>

    <div class="col-md-6">
        <label class="form-label">Tahun Akademik</label>
        <input type="text" name="academic_year" class="form-control"
               placeholder="Contoh: 2026/2027">
    </div>

    <div class="col-md-6">
        <label class="form-label">Kuota Mahasiswa <span class="text-danger">*</span></label>
        <input type="number" name="quota" class="form-control"
               min="1" value="30" required>
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi Kelas</label>
        <textarea name="description" class="form-control" rows="3"
                  placeholder="Deskripsi singkat kelas..."></textarea>
    </div>
</div>
