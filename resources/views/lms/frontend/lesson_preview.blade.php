@extends('lms.frontend.master')

@section('mcontent')

<style>
    .dc-preview-wrapper {
        padding: 160px 0 80px;
        min-height: 100vh;
        background: #f5f7fb;
    }

    .dc-preview-main,
    .dc-preview-sidebar {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(30, 45, 75, .045);
    }

    .dc-preview-main {
        padding: 32px;
    }

    .dc-preview-header {
        padding-bottom: 25px;
        margin-bottom: 25px;
        border-bottom: 1px solid #edf0f5;
    }

    .dc-preview-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #687386;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 22px;
        transition: .2s;
    }

    .dc-preview-back:hover {
        color: #0d6efd;
    }

    .dc-preview-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 13px;
        border-radius: 30px;
        background: #eaf8f0;
        color: #16834b;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .dc-preview-title {
        color: #202b3c;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.4;
        margin-bottom: 8px;
    }

    .dc-preview-course-name {
        color: #7a8495;
        font-size: 14px;
        margin-bottom: 0;
    }

    .dc-preview-media {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
        background: #111827;
        border: 1px solid #e9edf3;
    }

    .dc-preview-video {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
    }

    .dc-preview-video iframe {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }

    .dc-pdf-viewer {
        width: 100%;
        overflow: hidden;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        background: #fff;
    }

    .dc-pdf-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-height: 58px;
        padding: 10px 15px;
        background: #f8fafc;
        border-bottom: 1px solid #e5eaf1;
    }

    .dc-pdf-toolbar-title {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
    }

    .dc-pdf-toolbar-title i {
        color: #dc3545;
        font-size: 18px;
    }

    .dc-pdf-fullscreen-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-shrink: 0;
        padding: 9px 13px;
        border: 0;
        border-radius: 8px;
        background: #1769d2;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s ease;
    }

    .dc-pdf-fullscreen-btn:hover {
        background: #1257b2;
        color: #fff;
    }

    .dc-pdf-container {
        position: relative;
        width: 100%;
        height: 780px;
        overflow: auto;
        padding: 18px;
        background: #eef1f5;
        user-select: none;
        -webkit-user-select: none;
    }

    .dc-pdf-pages {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 16px;
        min-height: 100%;
    }

    .dc-pdf-pages canvas {
        display: block;
        max-width: 100%;
        height: auto !important;
        background: #fff;
        box-shadow: 0 2px 12px rgba(15, 23, 42, .16);
        pointer-events: none;
    }

    .dc-pdf-loading {
        padding: 25px;
        color: #64748b;
        text-align: center;
        font-size: 13px;
    }

    .dc-pdf-viewer:fullscreen {
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100%;
        min-height: 0;
        overflow: hidden;
        border: 0;
        border-radius: 0;
        background: #fff;
    }

    .dc-pdf-viewer:fullscreen .dc-pdf-toolbar {
        flex: 0 0 59px;
        min-height: 59px;
    }

    .dc-pdf-viewer:fullscreen .dc-pdf-container {
        flex: 1 1 auto;
        width: 100%;
        height: auto !important;
        min-height: 0;
        max-height: none;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        -webkit-overflow-scrolling: touch;
        border-radius: 0;
    }

    .dc-pdf-viewer:fullscreen .dc-protected-area {
        height: auto;
        border-radius: 0;
    }

    .dc-protected-area {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
    }

    .dc-preview-article-area {
        position: relative;
        overflow: hidden;
        padding: 30px;
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
    }

    .dc-preview-article {
        position: relative;
        z-index: 1;
        color: #505b6c;
        font-size: 15px;
        line-height: 1.95;
        overflow-wrap: anywhere;
        /* Mengurangi copy-paste langsung dari materi artikel. */
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        -webkit-touch-callout: none;
    }

    .dc-preview-note {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 15px;
        padding: 13px 16px;
        border-radius: 9px;
        background: #f4f7fc;
        color: #687386;
        font-size: 12px;
    }

    /* SIDEBAR */
    .dc-preview-sidebar {
        padding: 25px;
        position: sticky;
        top: 25px;
    }

    .dc-sidebar-course-title {
        color: #202b3c;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.5;
        margin-bottom: 15px;
    }

    .dc-sidebar-teacher {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #788397;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .dc-sidebar-divider {
        border: 0;
        border-top: 1px solid #edf0f5;
        margin: 20px 0;
    }

    .dc-sidebar-heading {
        color: #263247;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .dc-section-title {
        color: #778195;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin: 22px 0 10px;
    }

    .dc-preview-lesson {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px;
        margin-bottom: 6px;
        border-radius: 9px;
        color: #687386;
        font-size: 13px;
        line-height: 1.5;
        transition: .2s;
    }

    .dc-preview-lesson.active {
        background: #edf4ff;
        color: #1769d2;
        font-weight: 700;
        border-left: 3px solid #1769d2;
    }

    .dc-preview-lesson-link {
        color: #687386;
        text-decoration: none;
        cursor: pointer;
    }

    .dc-preview-lesson-link:hover {
        color: #1769d2;
        background: #f5f8fd;
        text-decoration: none;
    }

    .dc-preview-lesson-link.active,
    .dc-preview-lesson-link.active:hover {
        color: #1769d2;
        background: #edf4ff;
    }

    .dc-preview-lesson.locked {
        cursor: not-allowed;
        opacity: .78;
    }

    .dc-preview-lesson-name {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        min-width: 0;
    }

    .dc-preview-lesson-name span {
        overflow-wrap: anywhere;
    }

    .dc-preview-lesson-status {
        flex-shrink: 0;
    }

    .dc-preview-lesson-status .fa-eye {
        color: #16a36a;
    }

    .dc-preview-lesson-status .fa-lock {
        color: #a5adba;
    }

    @media (max-width: 991px) {
        .dc-preview-sidebar {
            position: static;
            margin-top: 10px;
        }
    }

    @media (max-width: 767px) {
        .dc-preview-wrapper {
            padding: 120px 0 45px;
        }

        .dc-preview-main {
            padding: 20px;
            border-radius: 12px;
        }

        .dc-preview-sidebar {
            padding: 20px;
            border-radius: 12px;
        }

        .dc-preview-title {
            font-size: 21px;
        }

        .dc-pdf-container {
            height: 550px;
        }

        .dc-pdf-toolbar {
            padding: 10px 12px;
        }

        .dc-pdf-fullscreen-btn {
            padding: 8px 10px;
            font-size: 11px;
        }

        .dc-pdf-viewer:fullscreen .dc-pdf-container {
            height: auto !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
        }

        .dc-preview-article-area {
            padding: 20px;
        }

        .dc-preview-article {
            font-size: 14px;
        }
    }
</style>

<div class="dc-preview-wrapper">
    <div class="container">
        <div class="row">

            {{-- MAIN CONTENT --}}
            <div class="col-lg-8 mb-4">
                <div class="dc-preview-main">

                    <div class="dc-preview-header">

                        <a href="{{ route('lms.mahasiswa.courses.show', $course->slug) }}"
                            class="dc-preview-back">
                            <i class="fal fa-arrow-left"></i>
                            Kembali ke Course
                        </a>

                        <div>
                            <span class="dc-preview-badge">
                                <i class="fal fa-eye"></i>
                                Preview Gratis
                            </span>
                        </div>

                        <h2 class="dc-preview-title">
                            {{ $lesson->title }}
                        </h2>

                        <p class="dc-preview-course-name">
                            <i class="fal fa-book-open mr-1"></i>
                            {{ $course->title }}
                        </p>

                    </div>

                    {{-- ARTICLE --}}
                    @if($lesson->type === 'article')

                    <div class="dc-preview-article-area dc-article-protected" id="dcArticleProtectedArea">
                        <div class="dc-preview-article">
                            {!! nl2br(e($lesson->content)) !!}
                        </div>

                        @include('lms.frontend.partials.watermark')
                    </div>

                    {{-- PDF FILE --}}
                    @elseif($lesson->type === 'file')

                    @if($lesson->file_path)

                    <div class="dc-pdf-viewer" id="dcPdfViewer">

                        <div class="dc-pdf-toolbar">
                            <div class="dc-pdf-toolbar-title">
                                <i class="fal fa-file-pdf"></i>
                                <span>Materi PDF</span>
                            </div>

                            <button
                                type="button"
                                class="dc-pdf-fullscreen-btn"
                                id="dcPdfFullscreenBtn"
                                aria-label="Tampilkan PDF fullscreen">
                                <i class="fal fa-expand"></i>
                                <span>Fullscreen</span>
                            </button>
                        </div>

                        <div class="dc-pdf-container dc-protected-area" id="dcPdfProtectedArea">
                            <div class="dc-pdf-pages" id="dcPdfPages">
                                <div class="dc-pdf-loading">Memuat materi PDF...</div>
                            </div>
                            @include('lms.frontend.partials.watermark')
                        </div>

                    </div>

                    <div class="dc-preview-note">
                        <i class="fal fa-shield-alt"></i>
                        Materi PDF ditampilkan dalam mode preview.
                    </div>

                    @else

                    <div class="alert alert-warning">
                        <i class="fal fa-exclamation-circle mr-1"></i>
                        File materi belum tersedia.
                    </div>

                    @endif

                    {{-- VIDEO --}}
                    @elseif($lesson->type === 'video' && $videoEmbedUrl)

                    <div class="dc-protected-area dc-preview-media">
                        <div class="dc-preview-video">
                            <iframe
                                src="{{ $videoEmbedUrl }}"
                                title="{{ $lesson->title }}"
                                loading="lazy"
                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen>
                            </iframe>
                        </div>

                        @include('lms.frontend.partials.watermark')
                    </div>

                    @endif

                </div>
            </div>

            {{-- SIDEBAR --}}
            <div class="col-lg-4">
                <div class="dc-preview-sidebar">

                    <h4 class="dc-sidebar-course-title">
                        {{ $course->title }}
                    </h4>

                    <div class="dc-sidebar-teacher">
                        <i class="fal fa-user-circle fa-lg"></i>
                        <span>
                            {{ $course->teacher->name ?? 'Instruktur' }}
                        </span>
                    </div>

                    <hr class="dc-sidebar-divider">

                    <h5 class="dc-sidebar-heading">
                        <i class="fal fa-list-ul mr-2"></i>
                        Materi Course
                    </h5>

                    @foreach($course->sections as $section)

                    <div class="dc-section-title">
                        {{ $section->title }}
                    </div>

                    @foreach($section->lessons as $item)

                    @if($item->is_preview)
                    <a href="{{ route('lms.mahasiswa.courses.preview', [
                                'slug' => $course->slug,
                                'lesson' => $item->id
                            ]) }}"
                        class="dc-preview-lesson dc-preview-lesson-link
                                {{ $item->id == $lesson->id ? 'active' : '' }}">
                    @else
                    <div class="dc-preview-lesson locked">
                    @endif

                        <div class="dc-preview-lesson-name">

                            @if($item->type === 'video')
                            <i class="fal fa-play-circle mt-1"></i>
                            @elseif($item->type === 'article')
                            <i class="fal fa-file-alt mt-1"></i>
                            @else
                            <i class="fal fa-file-pdf mt-1"></i>
                            @endif

                            <span>{{ $item->title }}</span>
                        </div>

                        <div class="dc-preview-lesson-status">
                            @if($item->is_preview)
                            <i class="fal fa-eye"></i>
                            @else
                            <i class="fal fa-lock"></i>
                            @endif
                        </div>

                    @if($item->is_preview)
                    </a>
                    @else
                    </div>
                    @endif

                    @endforeach

                    @endforeach

                </div>
            </div>

        </div>
    </div>
</div>


{{-- PROTEKSI KONTEN ARTIKEL --}}
<script>
(function () {
    function protectArticleContent() {
        const area = document.getElementById('dcArticleProtectedArea');
        if (!area || area.dataset.protectionReady === '1') return;
        area.dataset.protectionReady = '1';

        // Blokir menu klik kanan, copy, cut, drag, dan seleksi pada area artikel.
        ['contextmenu', 'copy', 'cut', 'dragstart', 'selectstart'].forEach(function (eventName) {
            area.addEventListener(eventName, function (event) {
                event.preventDefault();
                event.stopPropagation();
            });
        });

        // Blokir shortcut copy/save/print hanya saat fokus atau seleksi berada di artikel.
        document.addEventListener('keydown', function (event) {
            const key = (event.key || '').toLowerCase();
            const selection = window.getSelection();
            const selectionInArticle = selection && selection.rangeCount > 0 &&
                area.contains(selection.anchorNode);
            const targetInArticle = area.contains(event.target);

            if ((targetInArticle || selectionInArticle) &&
                (event.ctrlKey || event.metaKey) &&
                ['c', 'x', 's', 'p'].includes(key)) {
                event.preventDefault();
                event.stopPropagation();
            }
        }, true);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', protectArticleContent);
    } else {
        protectArticleContent();
    }
})();
</script>

{{-- PDF.JS VIEWER: tanpa toolbar download/print bawaan browser --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
(function () {
    const pdfUrl = @json(route('lms.mahasiswa.courses.preview.file', [
        'slug' => $course->slug,
        'lesson' => $lesson->id
    ]));

    async function renderProtectedPdf() {
        const container = document.getElementById('dcPdfPages');
        if (!container || !window.pdfjsLib) return;

        pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        try {
            const pdf = await pdfjsLib.getDocument({ url: pdfUrl }).promise;
            container.innerHTML = '';

            for (let pageNumber = 1; pageNumber <= pdf.numPages; pageNumber++) {
                const page = await pdf.getPage(pageNumber);
                const baseViewport = page.getViewport({ scale: 1 });
                const availableWidth = Math.max(container.clientWidth - 36, 280);
                const scale = availableWidth / baseViewport.width;
                const viewport = page.getViewport({ scale: scale });
                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d', { alpha: false });
                const pixelRatio = window.devicePixelRatio || 1;

                canvas.width = Math.floor(viewport.width * pixelRatio);
                canvas.height = Math.floor(viewport.height * pixelRatio);
                canvas.style.width = Math.floor(viewport.width) + 'px';
                canvas.style.height = Math.floor(viewport.height) + 'px';
                context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
                container.appendChild(canvas);

                await page.render({ canvasContext: context, viewport: viewport }).promise;
            }
        } catch (error) {
            console.error('PDF.js error:', error);
            container.innerHTML = '<div class="dc-pdf-loading">PDF tidak dapat dimuat. Silakan refresh halaman atau periksa koneksi internet.</div>';
        }
    }

    // Dipanggil kembali ketika ukuran viewer berubah (misalnya saat fullscreen).
    window.renderProtectedPdf = renderProtectedPdf;

    function protectPdfArea() {
        const area = document.getElementById('dcPdfProtectedArea');
        if (!area) return;
        ['contextmenu', 'dragstart', 'selectstart'].forEach(function (eventName) {
            area.addEventListener(eventName, function (event) {
                event.preventDefault();
            });
        });
        area.addEventListener('keydown', function (event) {
            if ((event.ctrlKey || event.metaKey) && ['s', 'p'].includes(event.key.toLowerCase())) {
                event.preventDefault();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            renderProtectedPdf();
            protectPdfArea();
        });
    } else {
        renderProtectedPdf();
        protectPdfArea();
    }
})();
</script>

{{-- PDF FULLSCREEN HANDLER --}}
<script>
(function () {
    function initPdfFullscreen() {
        const viewer = document.getElementById('dcPdfViewer');
        const button = document.getElementById('dcPdfFullscreenBtn');

        if (!viewer || !button || button.dataset.fullscreenReady === '1') return;
        button.dataset.fullscreenReady = '1';

        const updateButton = function () {
            const isFullscreen = document.fullscreenElement === viewer ||
                document.webkitFullscreenElement === viewer;

            button.innerHTML = isFullscreen
                ? '<i class="fal fa-compress"></i><span>Keluar Fullscreen</span>'
                : '<i class="fal fa-expand"></i><span>Fullscreen</span>';
        };

        button.addEventListener('click', async function () {
            try {
                const isFullscreen = document.fullscreenElement === viewer ||
                    document.webkitFullscreenElement === viewer;

                if (isFullscreen) {
                    if (document.exitFullscreen) {
                        await document.exitFullscreen();
                    } else if (document.webkitExitFullscreen) {
                        document.webkitExitFullscreen();
                    }
                    return;
                }

                if (viewer.requestFullscreen) {
                    await viewer.requestFullscreen();
                } else if (viewer.webkitRequestFullscreen) {
                    viewer.webkitRequestFullscreen();
                } else {
                    alert('Browser Anda tidak mendukung fitur fullscreen. Silakan gunakan browser Chrome atau Firefox versi terbaru.');
                }
            } catch (error) {
                console.error('PDF fullscreen error:', error);
                alert('Fullscreen tidak dapat dibuka. Silakan coba kembali atau periksa izin fullscreen pada browser.');
            }
            updateButton();
        });

        document.addEventListener('fullscreenchange', function () {
            updateButton();
            // Render ulang halaman PDF dengan lebar baru setelah viewer masuk/keluar fullscreen.
            window.setTimeout(function () {
                if (typeof window.renderProtectedPdf === 'function') {
                    window.renderProtectedPdf();
                }
            }, 150);
        });
        document.addEventListener('webkitfullscreenchange', function () {
            updateButton();
            window.setTimeout(function () {
                if (typeof window.renderProtectedPdf === 'function') {
                    window.renderProtectedPdf();
                }
            }, 150);
        });
        updateButton();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPdfFullscreen);
    } else {
        initPdfFullscreen();
    }
})();
</script>

@endsection