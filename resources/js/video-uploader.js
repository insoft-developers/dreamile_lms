import * as tus from 'tus-js-client';

let currentUpload = null;
let checkingStatus = false;

function getMaterialUrl(template, materialId) {
    return template.replace('__MATERI_ID__', encodeURIComponent(materialId));
}

function getCsrfToken() {
    return document.querySelector('#formEdit input[name="_token"]')?.value
        || document.querySelector('meta[name="csrf-token"]')?.content
        || '';
}

function setUploadProgress(percent, message) {
    const area = document.getElementById('bunnyProgressArea');
    const bar = document.getElementById('bunnyProgressBar');
    const text = document.getElementById('bunnyProgressText');

    area.style.display = 'block';
    bar.style.width = `${percent}%`;
    bar.setAttribute('aria-valuenow', percent);
    text.textContent = message;
}

async function readJsonResponse(response) {
    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        throw new Error(data.message || `HTTP ${response.status}`);
    }

    return data;
}

async function checkBunnyStatus(materialId) {
    if (checkingStatus) return;

    checkingStatus = true;

    const config = window.bunnyUploaderConfig;
    const statusUrl = getMaterialUrl(config.statusUrl, materialId);
    const statusElement = document.getElementById('bunnyCurrentStatus');

    try {
        for (let attempt = 0; attempt < 120; attempt++) {
            const response = await fetch(statusUrl, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            const data = await readJsonResponse(response);

            statusElement.textContent =
                `Status Bunny: ${data.status} — Progress encoding: ${data.progress ?? 0}%`;

            if (data.status === 'ready') {
                statusElement.textContent = 'Video siap diputar.';
                setUploadProgress(100, 'Video berhasil diproses dan siap diputar.');
                return;
            }

            if (data.status === 'failed') {
                statusElement.textContent = 'Encoding video gagal. Silakan periksa video di Bunny Stream.';
                return;
            }

            await new Promise(resolve => setTimeout(resolve, 5000));
        }

        statusElement.textContent =
            'Video masih diproses. Silakan buka kembali materi untuk memeriksa statusnya.';
    } catch (error) {
        console.error('Bunny status error:', error);
        statusElement.textContent =
            'Tidak dapat memeriksa status video. Silakan coba kembali.';
    } finally {
        checkingStatus = false;
    }
}

async function uploadBunnyVideo() {
    const materialId = window.currentBunnyMaterialId;
    const config = window.bunnyUploaderConfig;

    const fileInput = document.getElementById('bunnyVideoFile');
    const button = document.getElementById('btnUploadBunny');
    const statusElement = document.getElementById('bunnyCurrentStatus');

    if (!materialId) {
        alert('ID materi tidak ditemukan. Silakan tutup dan buka kembali modal Edit.');
        return;
    }

    const file = fileInput.files[0];

    if (!file) {
        alert('Silakan pilih file video terlebih dahulu.');
        return;
    }

    if (!file.type.startsWith('video/')) {
        alert('File yang dipilih harus berupa video.');
        return;
    }

    if (currentUpload) {
        alert('Upload sedang berjalan. Tunggu sampai selesai.');
        return;
    }

    const csrfToken = getCsrfToken();

    if (!csrfToken) {
        alert('Token keamanan tidak ditemukan. Muat ulang halaman.');
        return;
    }

    button.disabled = true;
    fileInput.disabled = true;

    try {
        setUploadProgress(0, 'Menyiapkan upload ke Bunny Stream...');

        // Minta Laravel membuat video dan kredensial TUS.
        const createResponse = await fetch(
            getMaterialUrl(config.uploadUrl, materialId),
            {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            }
        );

        const uploadData = await readJsonResponse(createResponse);

        statusElement.textContent = 'Video dibuat. Mengunggah ke Bunny Stream...';

        const upload = new tus.Upload(file, {
            endpoint: 'https://video.bunnycdn.com/tusupload',

            headers: {
                AuthorizationSignature: uploadData.signature,
                AuthorizationExpire: String(uploadData.expiration_time),
                VideoId: uploadData.video_id,
                LibraryId: String(uploadData.library_id)
            },

            metadata: {
                filetype: file.type || 'application/octet-stream',
                title: file.name
            },

            chunkSize: 5 * 1024 * 1024,
            retryDelays: [0, 1000, 3000, 5000, 10000, 20000],

            onError(error) {
                console.error('TUS upload error:', error);

                statusElement.textContent =
                    'Upload gagal: ' + error.message;

                setUploadProgress(0, 'Upload gagal. Periksa koneksi dan coba lagi.');

                currentUpload = null;
                button.disabled = false;
                fileInput.disabled = false;
            },

            onProgress(bytesUploaded, bytesTotal) {
                const percent = Math.floor(
                    (bytesUploaded / bytesTotal) * 100
                );

                setUploadProgress(
                    percent,
                    `Mengunggah video: ${percent}%`
                );
            },

            async onSuccess() {
                currentUpload = null;

                setUploadProgress(100, 'Upload selesai. Menunggu proses encoding Bunny...');

                statusElement.textContent =
                    'Upload selesai. Bunny sedang memproses video.';

                try {
                    const completeResponse = await fetch(
                        getMaterialUrl(config.completeUrl, materialId),
                        {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        }
                    );

                    await readJsonResponse(completeResponse);

                    await checkBunnyStatus(materialId);
                } catch (error) {
                    console.error('Bunny completion error:', error);
                    statusElement.textContent =
                        'Upload selesai, tetapi gagal memperbarui status. Buka kembali materi untuk memeriksa.';
                } finally {
                    button.disabled = false;
                    fileInput.disabled = false;
                }
            }
        });

        currentUpload = upload;
        upload.start();

    } catch (error) {
        console.error('Bunny preparation error:', error);

        alert(error.message || 'Gagal menyiapkan upload Bunny Stream.');

        statusElement.textContent = 'Gagal menyiapkan upload.';
        currentUpload = null;
        button.disabled = false;
        fileInput.disabled = false;
    }
}

// Fungsi dipanggil dari onclick di Blade.
window.uploadBunnyVideo = uploadBunnyVideo;
