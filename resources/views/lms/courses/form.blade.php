{{-- MODAL FORM COURSE --}}
<div class="modal fade" id="modalCourse" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <form id="formCourse"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalTitle">Tambah Course</h5>
                        <small class="text-muted">Informasi utama course pembelajaran</small>
                    </div>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row g-3">

                        {{-- INFORMASI UTAMA --}}
                        <div class="col-12">
                            <h6 class="fw-bold text-primary">Informasi Course</h6>
                            <hr>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Judul Course *</label>
                            <input type="text"
                                name="title"
                                id="course_title"
                                class="form-control"
                                required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Kategori *</label>
                            <select name="category_id"
                                id="course_category"
                                class="form-select"
                                required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Dosen Pengampu</label>
                            <select name="teacher_id"
                                id="course_teacher"
                                class="form-select">
                                <option value="">Belum ditentukan</option>
                                @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}">
                                    {{ $teacher->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Level *</label>
                            <select name="level" id="course_level" class="form-select" required>
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                            </select>
                        </div>



                        <div class="col-md-3">
                            <label class="form-label">Bahasa *</label>
                            <select name="language"
                                id="course_language"
                                class="form-select"
                                required>
                                <option value="Indonesia">Indonesia</option>
                                <option value="English">English</option>
                            </select>
                        </div>

                        {{-- DESKRIPSI --}}
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary">Deskripsi Pembelajaran</h6>
                            <hr>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi Course</label>
                            <textarea name="description"
                                id="course_description"
                                rows="5"
                                class="form-control"
                                placeholder="Jelaskan tentang course ini..."></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">What You Will Learn</label>
                            <textarea name="what_you_learn"
                                id="course_what_you_learn"
                                rows="5"
                                class="form-control"
                                placeholder="Isi materi yang akan dipelajari. HTML diperbolehkan."></textarea>
                            <small class="text-muted">
                                Dapat diisi HTML. Nantinya bisa kita lengkapi dengan editor teks.
                            </small>
                        </div>

                        {{-- GAMBAR --}}
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary">Gambar Course</h6>
                            <hr>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Thumbnail Course *</label>
                            <input type="file"
                                name="thumbnail"
                                id="course_thumbnail"
                                class="form-control"
                                accept="image/*"
                                onchange="previewImage(this, 'previewThumbnail')">

                            <small class="text-muted">
                                Gambar kartu course, 480 × 320 px. Maksimal 5 MB.
                            </small>

                            <img id="previewThumbnail" class="image-preview" alt="Preview thumbnail">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Gambar List Course (370 × 240)</label>

                            <input type="file"
                                name="list_image"
                                id="course_list_image"
                                class="form-control"
                                accept="image/*"
                                onchange="previewImage(this, 'previewList')">

                            <small class="text-muted">
                                Gambar daftar course, 370 × 240 px. Maksimal 5 MB.
                            </small>

                            <img id="previewList"
                                class="image-preview"
                                alt="Preview list course">

                            <small class="text-muted d-block mt-1">
                                Kosongkan saat edit jika tidak ingin mengganti gambar.
                            </small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Gambar Detail Course</label>
                            <input type="file"
                                name="detail_image"
                                id="course_detail_image"
                                class="form-control"
                                accept="image/*"
                                onchange="previewImage(this, 'previewDetail')">

                            <small class="text-muted">
                                Gambar halaman detail, 1200 × 600 px. Maksimal 5 MB.
                            </small>

                            <img id="previewDetail" class="image-preview" alt="Preview detail">
                        </div>

                        {{-- HARGA --}}
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary">Harga dan Akses</h6>
                            <hr>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Harga Normal (Rp) *</label>
                            <input type="number"
                                name="price"
                                id="course_price"
                                class="form-control"
                                min="0"
                                step="1000"
                                value="0"
                                required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Harga Diskon (Rp)</label>
                            <input type="number"
                                name="discount_price"
                                id="course_discount"
                                class="form-control"
                                min="0"
                                step="1000">
                            <small class="text-muted">Kosongkan jika tidak ada diskon.</small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Masa Akses *</label>
                            <select name="access_duration_months"
                                id="course_access"
                                class="form-select"
                                required>
                                <option value="1">1 Bulan</option>
                                <option value="3">3 Bulan</option>
                                <option value="6" selected>6 Bulan</option>
                                <option value="12">12 Bulan</option>
                                <option value="24">24 Bulan</option>
                                <option value="60">5 Tahun</option>
                            </select>
                        </div>

                        {{-- PENGATURAN --}}
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary">Pengaturan Publikasi</h6>
                            <hr>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status *</label>
                            <select name="status"
                                id="course_status"
                                class="form-select"
                                required>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Urutan Tampil</label>
                            <input type="number"
                                name="sort_order"
                                id="course_sort_order"
                                class="form-control"
                                min="0"
                                value="0">
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i>
                        Simpan Course
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const modal = document.getElementById('modalCourse');

        modal.addEventListener('show.bs.modal', function(event) {

            const button = event.relatedTarget;

            if (!button || !button.dataset.course) {
                return;
            }

            const course = JSON.parse(button.dataset.course);

            const form = document.getElementById('formCourse');

            // Action dan method
            form.action = "{{ url('/lms/admin/courses') }}/" + course.id;
            document.getElementById('formMethod').value = 'PUT';

            // Judul modal
            document.getElementById('modalTitle').innerText = 'Edit Course';

            // Informasi utama
            document.getElementById('course_title').value = course.title ?? '';
            document.getElementById('course_category').value = course.category_id ?? '';
            document.getElementById('course_teacher').value = course.teacher_id ?? '';
            document.getElementById('course_level').value = course.level ?? 'beginner';
            document.getElementById('course_language').value = course.language ?? 'Indonesia';

            // Deskripsi
            document.getElementById('course_description').value = course.description ?? '';
            document.getElementById('course_what_you_learn').value = course.what_you_learn ?? '';

            // Harga dan akses
            document.getElementById('course_price').value = course.price ?? 0;
            document.getElementById('course_discount').value = course.discount_price ?? '';
            document.getElementById('course_access').value = course.access_duration_months ?? 6;

            // Pengaturan
            document.getElementById('course_status').value = course.status ?? 'draft';
            document.getElementById('course_sort_order').value = course.sort_order ?? 0;

            // Thumbnail tidak wajib saat edit
            document.getElementById('course_thumbnail').required = false;

            // Preview thumbnail lama
            const thumbnail = document.getElementById('previewThumbnail');

            if (course.thumbnail) {
                thumbnail.src = "{{ asset('storage') }}/" + course.thumbnail;
                thumbnail.style.display = 'block';
            } else {
                thumbnail.src = '';
                thumbnail.style.display = 'none';
            }

            // Preview gambar list lama
            const listImage = document.getElementById('previewList');

            if (course.list_image) {
                listImage.src = "{{ asset('storage') }}/" + course.list_image;
                listImage.style.display = 'block';
            } else {
                listImage.src = '';
                listImage.style.display = 'none';
            }


            // Preview gambar detail lama
            const detail = document.getElementById('previewDetail');

            if (course.detail_image) {
                detail.src = "{{ asset('storage') }}/" + course.detail_image;
                detail.style.display = 'block';
            } else {
                detail.src = '';
                detail.style.display = 'none';
            }


        });

        // Reset modal ketika ditutup
        modal.addEventListener('hidden.bs.modal', function() {
            const form = document.getElementById('formCourse');

            form.reset();

            form.action = "{{ route('lms.admin.courses.store') }}";

            document.getElementById('formMethod').value = 'POST';
            document.getElementById('modalTitle').innerText = 'Tambah Course';
            document.getElementById('course_thumbnail').required = true;

            document.getElementById('previewThumbnail').src = '';
            document.getElementById('previewThumbnail').style.display = 'none';

            document.getElementById('previewList').src = '';
            document.getElementById('previewList').style.display = 'none';

            document.getElementById('previewDetail').src = '';
            document.getElementById('previewDetail').style.display = 'none';
        });

    });
</script>