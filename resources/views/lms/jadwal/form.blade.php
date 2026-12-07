
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Kelas <span class="text-danger">*</span></label>
        <select name="class_id" class="form-select" required>
            <option value="">Pilih Kelas</option>
            @foreach($classes as $kelas)
                <option value="{{ $kelas->id }}">
                    {{ $kelas->code }} - {{ $kelas->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Dosen Pengajar <span class="text-danger">*</span></label>
        <select name="teacher_id" class="form-select" required>
            <option value="">Pilih Dosen</option>
            @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-12">
        <label class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
        <input type="text" name="subject" class="form-control"
            maxlength="150" placeholder="Contoh: Digital Marketing" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Hari <span class="text-danger">*</span></label>
        <select name="day_of_week" class="form-select" required>
            <option value="">Pilih Hari</option>
            @foreach($days as $key => $day)
                <option value="{{ $key }}">{{ $day }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
        <input type="time" name="start_time" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
        <input type="time" name="end_time" class="form-control" required>
    </div>

    <div class="col-md-12">
        <label class="form-label">Ruangan</label>
        <input type="text" name="room" class="form-control"
            maxlength="100" placeholder="Contoh: Ruang 201">
    </div>

    <div class="col-md-12">
        <label class="form-label">Catatan</label>
        <textarea name="notes" class="form-control" rows="3"
            placeholder="Catatan tambahan jadwal..."></textarea>
    </div>
</div>
