@php
$isEdit = isset($meeting);
@endphp

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="bg-white border rounded-3 p-4">
    <div class="mb-3">
        <label class="form-label fw-semibold">Judul Pertemuan *</label>
        <input type="text" name="title"
            class="form-control"
            value="{{ old('title', $meeting->title ?? '') }}"
            placeholder="Contoh: Pertemuan Online - Materi 1"
            required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Deskripsi</label>
        <textarea name="description" class="form-control" rows="3"
            placeholder="Keterangan atau materi yang akan dibahas">{{ old('description', $meeting->description ?? '') }}</textarea>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Platform *</label>
            <select name="platform" class="form-select" required>
                <option value="zoom" @selected(old('platform', $meeting->platform ?? 'zoom') === 'zoom')>Zoom</option>
                <option value="google_meet" @selected(old('platform', $meeting->platform ?? '') === 'google_meet')>Google Meet</option>
                <option value="microsoft_teams" @selected(old('platform', $meeting->platform ?? '') === 'microsoft_teams')>Microsoft Teams</option>
                <option value="other" @selected(old('platform', $meeting->platform ?? '') === 'other')>Lainnya</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Durasi (menit) *</label>
            <input type="number" name="duration_minutes"
                class="form-control"
                min="5" max="600" required
                value="{{ old('duration_minutes', $meeting->duration_minutes ?? 60) }}">
        </div>
    </div>

    <div class="mt-3">
        <label class="form-label fw-semibold">Link Meeting *</label>
        <input type="url" name="meeting_url" class="form-control"
            value="{{ old('meeting_url', $meeting->meeting_url ?? '') }}"
            placeholder="https://..." required>
        <small class="text-muted">Masukkan link Zoom, Google Meet, atau platform lainnya.</small>
    </div>

    <div class="mt-3">
        <label class="form-label fw-semibold">Tanggal dan Waktu *</label>
        <input type="datetime-local" name="scheduled_at"
            class="form-control" required
            value="{{ old('scheduled_at', isset($meeting) && $meeting->scheduled_at
    ? \Carbon\Carbon::parse($meeting->scheduled_at)->format('Y-m-d\TH:i')
    : '') }}">
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="ri-save-line me-1"></i>
            {{ $isEdit ? 'Simpan Perubahan' : 'Jadwalkan Pertemuan' }}
        </button>

        <a href="{{ route('online-meetings.index', $kelas->id) }}"
            class="btn btn-light border">
            Batal
        </a>
    </div>
</div>