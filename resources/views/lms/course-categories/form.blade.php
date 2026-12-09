
{{-- MODAL TAMBAH --}}
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST"
                action="{{ route('lms.admin.course-categories.store') }}"
                enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">Tambah Course Category</h5>
                        <small class="text-muted">Masukkan informasi kategori baru.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Nama Kategori *</label>
                            <input type="text" name="name" class="form-control"
                                placeholder="Contoh: Programming" required maxlength="255">
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Urutan Tampilan</label>
                            <input type="number" name="sort_order" class="form-control"
                                value="0" min="0">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Model Gambar *</label>
                            <select name="image_model" class="form-select category-image-model" required>
                                <option value="0">Large - 270 × 360 px</option>
                                <option value="1">Small - 270 × 219 px</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Upload Gambar *</label>
                            <input type="file" name="image" class="form-control category-image-input"
                                accept="image/jpeg,image/png,image/webp" required>
                            <small class="text-muted">JPG, PNG, WebP. Maksimal 5 MB.</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3"
                                placeholder="Deskripsi singkat kategori..."></textarea>
                        </div>

                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    <img src="" class="category-preview rounded"
                                        style="width:90px;height:110px;object-fit:cover;display:none"
                                        alt="Preview">
                                </div>
                                <div class="text-muted small category-preview-info">
                                    Preview gambar akan tampil di sini.
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox"
                                    name="is_active" value="1" id="createCategoryActive" checked>
                                <label class="form-check-label" for="createCategoryActive">
                                    Kategori Aktif
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i> Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- MODAL EDIT --}}
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" id="editCategoryForm"
                action="" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">Edit Course Category</h5>
                        <small class="text-muted">Perbarui informasi kategori.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Nama Kategori *</label>
                            <input type="text" name="name" id="editCategoryName"
                                class="form-control" required maxlength="255">
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Urutan Tampilan</label>
                            <input type="number" name="sort_order" id="editCategorySort"
                                class="form-control" min="0">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Model Gambar *</label>
                            <select name="image_model" id="editCategoryImageModel"
                                class="form-select category-image-model" required>
                                <option value="0">Large - 270 × 360 px</option>
                                <option value="1">Small - 270 × 219 px</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ganti Gambar</label>
                            <input type="file" name="image" id="editCategoryImage"
                                class="form-control category-image-input"
                                accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" id="editCategoryDescription"
                                class="form-control" rows="3"></textarea>
                        </div>

                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3">
                                <img src="" id="editCategoryCurrentImage"
                                    class="rounded"
                                    style="width:90px;height:110px;object-fit:cover"
                                    alt="Gambar kategori">

                                <div class="small text-muted">
                                    Gambar saat ini. Upload gambar baru jika ingin menggantinya.
                                    <div class="category-edit-preview-info mt-1"></div>
                                </div>

                                <img src="" class="category-preview rounded"
                                    style="width:90px;height:110px;object-fit:cover;display:none"
                                    alt="Preview gambar baru">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox"
                                    name="is_active" value="1" id="editCategoryActive">
                                <label class="form-check-label" for="editCategoryActive">
                                    Kategori Aktif
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const editModal = document.getElementById('editCategoryModal');

    // Isi form edit
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.dataset.id;
        const name = button.dataset.name;
        const image = button.dataset.image;
        const imageModel = button.dataset.imageModel;
        const description = button.dataset.description || '';
        const sortOrder = button.dataset.sortOrder;
        const isActive = button.dataset.isActive;

        document.getElementById('editCategoryForm').action =
            "{{ url('/lms/admin/course-categories') }}/" + id;

        document.getElementById('editCategoryName').value = name;
        document.getElementById('editCategoryImageModel').value = imageModel;
        document.getElementById('editCategoryDescription').value = description;
        document.getElementById('editCategorySort').value = sortOrder;
        document.getElementById('editCategoryActive').checked = isActive === '1';

        document.getElementById('editCategoryCurrentImage').src =
            "{{ asset('storage') }}/" + image;

        document.querySelector('#editCategoryImage').value = '';

        document.querySelectorAll('#editCategoryModal .category-preview').forEach(function(img) {
            img.style.display = 'none';
        });

        updateEditImageInfo();
    });

    // Preview upload dan update informasi ukuran
    document.querySelectorAll('.category-image-input').forEach(function(input) {
        input.addEventListener('change', function() {
            const file = this.files[0];
            const form = this.closest('form');

            if (!file) return;

            const preview = form.querySelector('.category-preview');

            if (preview) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }

            const info = form.querySelector('.category-preview-info');

            if (info) {
                info.textContent = 'Gambar baru: ' + file.name;
            }
        });
    });

    document.querySelectorAll('.category-image-model').forEach(function(select) {
        select.addEventListener('change', function() {
            const form = this.closest('form');
            const info = form.querySelector('.category-preview-info');

            if (info && !form.querySelector('.category-image-input').files.length) {
                info.textContent = this.value === '0'
                    ? 'Ukuran target: 270 × 360 px (Large)'
                    : 'Ukuran target: 270 × 219 px (Small)';
            }
        });
    });

    function updateEditImageInfo() {
        const model = document.getElementById('editCategoryImageModel').value;
        const info = document.querySelector('.category-edit-preview-info');

        info.textContent = model === '0'
            ? 'Model Large: 270 × 360 px'
            : 'Model Small: 270 × 219 px';
    }

    document.getElementById('editCategoryImageModel')
        .addEventListener('change', updateEditImageInfo);

    // Bersihkan preview ketika modal tambah dibuka ulang
    document.getElementById('createCategoryModal')
        .addEventListener('hidden.bs.modal', function() {
            this.querySelector('form').reset();

            this.querySelectorAll('.category-preview').forEach(function(img) {
                img.src = '';
                img.style.display = 'none';
            });
        });
});
</script>
