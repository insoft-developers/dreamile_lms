@php
    $viewer = auth('student')->user();

    $viewerName = $viewer
        ? ($viewer->display_name ?? $viewer->name ?? 'Mahasiswa')
        : 'Pengunjung';

    $viewerEmail = $viewer
        ? ($viewer->email ?? 'Preview')
        : 'Preview Publik';
@endphp

<style>
    .dc-watermark-layer {
        position: absolute;
        inset: 0;
        z-index: 5;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-template-rows: repeat(5, 1fr);
        align-items: center;
        justify-items: center;
        overflow: hidden;
        pointer-events: none;
        user-select: none;
    }

    .dc-watermark-item {
        color: rgba(40, 55, 75, 0.20);
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        line-height: 1.8;
        transform: rotate(-28deg);
        white-space: nowrap;
    }

    .dc-watermark-item span {
        display: block;
        font-size: 11px;
        font-weight: 400;
    }

    .dc-preview-article-area .dc-watermark-item {
        color: rgba(40, 55, 75, 0.09);
    }

    @media(max-width: 767px) {
        .dc-watermark-item {
            font-size: 10px;
        }

        .dc-watermark-item span {
            font-size: 9px;
        }
    }
</style>

<div class="dc-watermark-layer">
    @for($i = 0; $i < 15; $i++)
        <div class="dc-watermark-item">
            {{ $viewerName }}
            <span>{{ $viewerEmail }}</span>
        </div>
    @endfor
</div>