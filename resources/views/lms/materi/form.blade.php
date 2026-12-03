
<div class="row g-3">

    <div class="col-12">
        <label class="form-label">Judul Materi <span class="text-danger">*</span></label>
        <input type="text"
               name="title"
               class="form-control"
               maxlength="200"
               placeholder="Contoh: Pengantar Digital Marketing"
               required>
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description"
                  class="form-control"
                  rows="3"
                  placeholder="Deskripsi materi pembelajaran..."></textarea>
    </div>

    <div class="col-12">
        <label class="form-label">
            <i class="ri-youtube-line text-danger"></i>
            Link Video Pembelajaran
        </label>
        <input type="url"
               name="video_url"
               class="form-control"
               placeholder="https://www.youtube.com/watch?v=...">
        <small class="text-muted">Opsional. Bisa dikosongkan jika materi tidak memiliki video.</small>
    </div>

    <div class="col-md-6">
        <label class="form-label">Urutan Materi</label>
        <input type="number"
               name="sort_order"
               class="form-control"
               min="0"
               value="0">
    </div>

    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <label class="form-label fw-semibold mb-0">Dokumen Google Drive</label>
                <div class="small text-muted">Setiap input hanya untuk satu link dokumen.</div>
            </div>

            <button type="button" class="btn btn-sm btn-outline-primary btn-add-file">
                <i class="ri-add-line"></i> Tambah Link
            </button>
        </div>

        <div class="file-container"></div>
    </div>

    <div class="col-12">
        <input type="hidden" name="is_published" value="0">

        <div class="form-check form-switch">
            <input class="form-check-input"
                   type="checkbox"
                   name="is_published"
                   value="1">
            <label class="form-check-label">
                Publikasikan materi
            </label>
        </div>
        <small class="text-muted">
            Jika tidak dicentang, materi disimpan sebagai draft.
        </small>
    </div>

</div>