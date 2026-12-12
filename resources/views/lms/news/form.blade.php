{{-- MODAL FORM NEWS --}}
<div class="modal fade" id="modalNews" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <form id="formNews" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="newsFormMethod" value="POST">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold" id="newsModalTitle">
                            Tambah Berita
                        </h5>
                        <small class="text-muted">
                            Informasi dan konten berita Dreamile Circle
                        </small>
                    </div>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        {{-- INFORMASI UTAMA --}}
                        <div class="col-12">
                            <h6 class="fw-bold text-primary">Informasi Berita</h6>
                            <hr>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Judul Berita *</label>
                            <input type="text" name="title" id="news_title"
                                class="form-control" required maxlength="255"
                                placeholder="Masukkan judul berita">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Kategori *</label>
                            <select name="category" id="news_category"
                                class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                <option value="News">News</option>
                                <option value="Events">Events</option>
                                <option value="Story">Story</option>
                                <option value="Education">Education</option>
                                <option value="Announcement">Announcement</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Ringkasan Berita</label>
                            <textarea name="excerpt" id="news_excerpt"
                                rows="3"
                                class="form-control"
                                placeholder="Tuliskan ringkasan singkat berita..."></textarea>
                            <small class="text-muted">
                                Disarankan sekitar 150–200 karakter.
                            </small>
                        </div>


                        {{-- GAMBAR BERITA --}}
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary">Gambar Berita</h6>
                            <hr>
                            <small class="text-muted">
                                Upload tiga gambar dengan ukuran berbeda untuk kebutuhan tampilan website.
                            </small>
                        </div>

                        {{-- THUMBNAIL --}}
                        <div class="col-md-4">
                            <label class="form-label">Thumbnail Beranda *</label>
                            <input type="file"
                                name="thumbnail_image"
                                id="news_thumbnail_image"
                                class="form-control"
                                accept="image/jpeg,image/png,image/webp"
                                required>
                            <small class="text-muted">Ukuran hasil: 270 × 418 px</small>
                            <div class="mt-2">
                                <img id="newsThumbnailPreview"
                                    class="image-preview"
                                    alt="Preview thumbnail"
                                    style="width:135px;height:209px;object-fit:cover;display:none;">
                            </div>
                        </div>

                        {{-- LIST --}}
                        <div class="col-md-4">
                            <label class="form-label">Gambar Daftar Berita *</label>
                            <input type="file"
                                name="list_image"
                                id="news_list_image"
                                class="form-control"
                                accept="image/jpeg,image/png,image/webp"
                                required>
                            <small class="text-muted">Ukuran hasil: 300 × 300 px</small>
                            <div class="mt-2">
                                <img id="newsListPreview"
                                    class="image-preview"
                                    alt="Preview gambar list"
                                    style="width:150px;height:150px;object-fit:cover;display:none;">
                            </div>
                        </div>

                        {{-- DETAIL --}}
                        <div class="col-md-4">
                            <label class="form-label">Gambar Detail Berita *</label>
                            <input type="file"
                                name="detail_image"
                                id="news_detail_image"
                                class="form-control"
                                accept="image/jpeg,image/png,image/webp"
                                required>
                            <small class="text-muted">Ukuran hasil: 1170 × 600 px</small>
                            <div class="mt-2">
                                <img id="newsDetailPreview"
                                    class="image-preview"
                                    alt="Preview gambar detail"
                                    style="width:100%;height:120px;object-fit:cover;display:none;">
                            </div>
                        </div>


                        {{-- ISI BERITA --}}
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary">Isi Berita</h6>
                            <hr>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Konten Artikel *</label>

                            <textarea name="content" id="news_content"
                                rows="15" class="form-control"
                                placeholder="Tuliskan isi berita di sini..."></textarea>

                            <small class="text-muted">
                                Untuk sementara dapat menggunakan HTML seperti
                                paragraf, heading, bold, list, dan gambar.
                                Editor visual dapat kita pasang pada tahap berikutnya.
                            </small>
                        </div>

                        {{-- PENULIS --}}
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary">Informasi Penulis</h6>
                            <hr>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Penulis</label>
                            <input type="text" name="author_name"
                                id="news_author_name"
                                class="form-control"
                                placeholder="Contoh: Admin Dreamile Circle">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Publikasi</label>
                            <input type="datetime-local"
                                name="published_at"
                                id="news_published_at"
                                class="form-control">
                            <small class="text-muted">
                                Jika dikosongkan saat publish, otomatis menggunakan waktu sekarang.
                            </small>
                        </div>

                        {{-- PENGATURAN --}}
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary">Pengaturan Publikasi</h6>
                            <hr>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status *</label>
                            <select name="status" id="news_status"
                                class="form-select" required>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Urutan Tampil</label>
                            <input type="number" name="sort_order"
                                id="news_sort_order"
                                class="form-control" min="0" value="0">
                            <small class="text-muted">
                                Angka lebih kecil akan ditampilkan lebih dahulu.
                            </small>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i>
                        Simpan Berita
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.tiny.cloud/1/mt5l3ip2h1mqky4nvb3620ru2u5i18z0pfyk0848cpu09thj/tinymce/7/tinymce.min.js"
    referrerpolicy="origin"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const modal = document.getElementById('modalNews');

        if (!modal) return;

        const form = document.getElementById('formNews');

        const storeUrl = @json(route('lms.admin.news.store'));
        const updateUrl = @json(url('/lms/admin/news'));


        const contentTextarea = document.getElementById('news_content');

        const imageInputs = {
            thumbnail_image: document.getElementById('news_thumbnail_image'),
            list_image: document.getElementById('news_list_image'),
            detail_image: document.getElementById('news_detail_image'),
        };

        const imagePreviews = {
            thumbnail_image: document.getElementById('newsThumbnailPreview'),
            list_image: document.getElementById('newsListPreview'),
            detail_image: document.getElementById('newsDetailPreview'),
        };

        const storageUrl = @json(asset('storage'));

        const uploadImageUrl = @json(route('lms.admin.news.upload-image'));
        const csrfToken = @json(csrf_token());

        function initNewsEditor() {

            if (tinymce.get('news_content')) {
                tinymce.get('news_content').setContent(contentTextarea.value || '');
                return;
            }

            tinymce.init({
                selector: '#news_content',
                height: 500,
                menubar: true,
                plugins: [
                    'advlist', 'autolink', 'lists', 'link', 'image',
                    'charmap', 'preview', 'anchor', 'searchreplace',
                    'visualblocks', 'code', 'fullscreen',
                    'insertdatetime', 'media', 'table', 'help',
                    'wordcount'
                ],
                toolbar: 'undo redo | blocks | bold italic underline | ' +
                    'alignleft aligncenter alignright | ' +
                    'bullist numlist | link image media table | ' +
                    'removeformat | code fullscreen',

                content_style: `
            body {
                font-family: Poppins, Arial, sans-serif;
                font-size: 14px;
                line-height: 1.7;
            }
            img {
                max-width: 100%;
                height: auto;
            }
        `,

                images_upload_handler: (blobInfo, progress) => {
                    return new Promise((resolve, reject) => {

                        const formData = new FormData();
                        formData.append('file', blobInfo.blob(), blobInfo.filename());

                        fetch(uploadImageUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json'
                                },
                                body: formData
                            })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Gagal mengupload gambar.');
                                }

                                return response.json();
                            })
                            .then(result => {
                                if (!result.location) {
                                    throw new Error('URL gambar tidak ditemukan.');
                                }

                                resolve(result.location);
                            })
                            .catch(error => {
                                reject(error.message);
                            });

                    });
                },

                branding: false,
                promotion: false
            });
        }

        // Inisialisasi ketika modal sudah terbuka
        modal.addEventListener('shown.bs.modal', function() {
            initNewsEditor();
        });

        // Pastikan isi editor ikut terkirim saat submit
        form.addEventListener('submit', function(event) {

            const editor = tinymce.get('news_content');

            if (!editor) {
                event.preventDefault();
                alert('Editor berita belum siap.');
                return;
            }

            editor.save();

            const content = editor.getContent({
                format: 'text'
            }).trim();

            if (!content) {
                event.preventDefault();
                alert('Isi berita wajib diisi.');
                editor.focus();
                return;
            }

        });


        // Preview gambar
        // Preview tiga gambar
        Object.keys(imageInputs).forEach(function(field) {
            imageInputs[field].addEventListener('change', function() {
                const preview = imagePreviews[field];

                if (this.files && this.files[0]) {
                    preview.src = URL.createObjectURL(this.files[0]);
                    preview.style.display = 'block';
                } else {
                    preview.src = '';
                    preview.style.display = 'none';
                }
            });
        });

        // Tambah atau edit berita
        modal.addEventListener('show.bs.modal', function(event) {

            const button = event.relatedTarget;

            if (!button) return;

            // Mode tambah
            if (button.dataset.action === 'create') {
                resetNewsForm();
                return;
            }

            // Mode edit
            if (!button.dataset.news) return;

            const news = JSON.parse(button.dataset.news);

            form.action = updateUrl + '/' + news.id;

            document.getElementById('newsFormMethod').value = 'PUT';

            document.getElementById('newsModalTitle').innerText =
                'Edit Berita';

            document.getElementById('news_title').value = news.title ?? '';
            document.getElementById('news_category').value = news.category ?? '';
            document.getElementById('news_excerpt').value = news.excerpt ?? '';
            document.getElementById('news_content').value = news.content ?? '';
            document.getElementById('news_author_name').value = news.author_name ?? '';
            document.getElementById('news_status').value = news.status ?? 'draft';
            document.getElementById('news_sort_order').value = news.sort_order ?? 0;

            document.getElementById('news_published_at').value =
                news.published_at ?? '';

            // Gambar tidak wajib saat edit
            // Gambar tidak wajib saat edit
            Object.keys(imageInputs).forEach(function(field) {
                imageInputs[field].required = false;
            });

            // Tampilkan gambar yang sudah tersimpan
            const imageFields = {
                thumbnail_image: news.thumbnail_image || news.image,
                list_image: news.list_image || news.image,
                detail_image: news.detail_image || news.image,
            };

            Object.keys(imageFields).forEach(function(field) {
                const preview = imagePreviews[field];

                if (imageFields[field]) {
                    preview.src = storageUrl + '/' + imageFields[field];
                    preview.style.display = 'block';
                } else {
                    preview.src = '';
                    preview.style.display = 'none';
                }
            });
        });

        // Reset ketika modal ditutup
        modal.addEventListener('hidden.bs.modal', function() {
            resetNewsForm();
            if (tinymce.get('news_content')) {
                tinymce.get('news_content').setContent('');
            }
        });

        function resetNewsForm() {

            form.reset();

            form.action = storeUrl;

            document.getElementById('newsFormMethod').value = 'POST';

            document.getElementById('newsModalTitle').innerText =
                'Tambah Berita';

            document.getElementById('news_status').value = 'draft';
            document.getElementById('news_sort_order').value = '0';

            Object.keys(imageInputs).forEach(function(field) {
                imageInputs[field].required = true;
                imageInputs[field].value = '';

                imagePreviews[field].src = '';
                imagePreviews[field].style.display = 'none';
            });
        }

    });
</script>