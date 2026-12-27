
@php
    $logoPath = public_path('images/dr_logo.png');

    $logoBase64 = file_exists($logoPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : null;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Dreamile International</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 297mm;
            height: 210mm;
            font-family: "DejaVu Sans", sans-serif;
        }

        body {
            background: #102344;
        }

        /* =====================================
           HALAMAN DAN BINGKAI
        ===================================== */

        .page {
            position: relative;
            width: 297mm;
            height: 210mm;
            background: #102344;
            overflow: hidden;
        }

        .frame {
            position: absolute;
            left: 8mm;
            top: 8mm;
            width: 281mm;
            height: 194mm;
            padding: 5px;
            border: 2px solid #c7a45b;
        }

        .inner {
            position: relative;
            width: 100%;
            height: 100%;
            background: #fcfbf7;
            border: 1px solid #c7a45b;
            overflow: hidden;
            text-align: center;
        }

        /* Garis dekoratif bagian dalam */
        .inner-decoration {
            position: absolute;
            left: 13px;
            right: 13px;
            top: 13px;
            bottom: 13px;
            border: 1px solid #e8dfc9;
            z-index: 0;
        }

        /* =====================================
           ORNAMEN SUDUT
        ===================================== */

        .corner {
            position: absolute;
            width: 48px;
            height: 48px;
            border-color: #c7a45b;
            border-style: solid;
            z-index: 4;
        }

        .tl {
            top: 8px;
            left: 8px;
            border-width: 3px 0 0 3px;
        }

        .tr {
            top: 8px;
            right: 8px;
            border-width: 3px 3px 0 0;
        }

        .bl {
            bottom: 8px;
            left: 8px;
            border-width: 0 0 3px 3px;
        }

        .br {
            bottom: 8px;
            right: 8px;
            border-width: 0 3px 3px 0;
        }

        /* =====================================
           WATERMARK LOGO
        ===================================== */

        .watermark-logo {
            position: absolute;
            width: 480px;
            height: auto;
            top: 49%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-15deg);
            opacity: 0.065;
            z-index: 0;
        }

        /* =====================================
           KONTEN UTAMA
        ===================================== */

        .content {
            position: relative;
            z-index: 2;
            padding: 15px 30px 0;
        }

        .logo {
        	width: 190px;
            max-height: 70px;
            margin: 20 auto 5px;
        }

        .brand {
            font-family: "DejaVu Serif", serif;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 5px;
            color: #18345b;
            margin-top: 3px;
        }

        .brand-subtitle {
            font-size: 8px;
            letter-spacing: 3px;
            color: #a18143;
            text-transform: uppercase;
            margin-top: 5px;
        }

        .ornament {
            width: 125px;
            margin: 12px auto 13px;
            height: 1px;
            background: #c7a45b;
            position: relative;
        }

        .ornament:after {
            content: "";
            position: absolute;
            width: 7px;
            height: 7px;
            background: #c7a45b;
            transform: rotate(45deg);
            top: -3px;
            left: 59px;
        }

        /* =====================================
           JUDUL SERTIFIKAT
        ===================================== */

        .title {
            font-family: "DejaVu Serif", serif;
            font-size: 37px;
            font-weight: bold;
            letter-spacing: 6px;
            color: #18345b;
            margin-top: 4px;
        }

        .subtitle {
            font-size: 10px;
            letter-spacing: 4px;
            color: #a18143;
            text-transform: uppercase;
            margin-top: 7px;
        }

        .presented {
            font-family: "DejaVu Serif", serif;
            font-size: 12px;
            font-style: italic;
            color: #7d8490;
            margin-top: 17px;
        }

        /* =====================================
           NAMA PESERTA
        ===================================== */

        .recipient {
            font-family: "DejaVu Serif", serif;
            font-size: 31px;
            font-weight: bold;
            color: #18345b;
            margin: 10px auto 10px;
        }

        .recipient-line {
            width: 390px;
            height: 2px;
            background: #c7a45b;
            margin: 0 auto;
        }

        /* =====================================
           DESKRIPSI DAN KURSUS
        ===================================== */

        .description {
            font-size: 10px;
            line-height: 1.8;
            color: #667085;
            margin-top: 15px;
        }

        .course-title {
            font-family: "DejaVu Serif", serif;
            font-size: 22px;
            font-weight: bold;
            line-height: 1.35;
            color: #a18143;
            margin: 10px auto;
            max-width: 750px;
        }

        .completion {
            font-size: 9px;
            color: #818895;
            margin-top: 7px;
        }

        /* =====================================
           FOOTER / TANDA TANGAN
        ===================================== */

        .footer {
            position: absolute;
            left: 22px;
            right: 22px;
            bottom: 43px;
            height: 65px;
            z-index: 3;
        }

        .footer-table {
            width: 100%;
            height: 65px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .footer-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: bottom;
        }

        .signature-line {
            width: 145px;
            border-top: 1px solid #b9a77e;
            margin: 0 auto 7px;
        }

        .signature-label {
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1px;
            color: #18345b;
        }

        .signature-caption {
            font-size: 8px;
            color: #8a929e;
            margin-top: 4px;
        }

        /* Segel tengah */
        .seal {
            width: 43px;
            height: 43px;
            line-height: 39px;
            border: 2px solid #c7a45b;
            border-radius: 50%;
            color: #a18143;
            font-family: "DejaVu Serif", serif;
            font-size: 23px;
            font-weight: bold;
            margin: 0 auto 4px;
        }

        .certificate-number {
            font-size: 8px;
            color: #89919c;
            letter-spacing: 1px;
        }

        .footer-caption {
            font-size: 8px;
            color: #a18143;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 3px;
        }

    </style>
</head>

<body>

<div class="page">

    <div class="frame">

        <div class="inner">

            <div class="inner-decoration"></div>

            <div class="corner tl"></div>
            <div class="corner tr"></div>
            <div class="corner bl"></div>
            <div class="corner br"></div>

            {{-- WATERMARK LOGO --}}
            @if($logoBase64)
                <img
                    src="{{ $logoBase64 }}"
                    class="watermark-logo"
                    alt=""
                >
            @endif

            {{-- KONTEN --}}
            <div class="content">

                @if($logoBase64)
                    <img
                        src="{{ $logoBase64 }}"
                        class="logo"
                        alt="Dreamile International"
                    >
                @endif

                <div class="brand">
                    DREAMILE
                </div>

                <div class="brand-subtitle">
                    International
                </div>

                <div class="ornament"></div>

                <div class="title">
                    SERTIFIKAT
                </div>

                <div class="subtitle">
                    Certificate of Completion
                </div>

                <div class="presented">
                    Dengan penuh penghargaan diberikan kepada
                </div>

                <div class="recipient">
                    {{ $certificate->recipient_name }}
                </div>

                <div class="recipient-line"></div>

                <div class="description">
                    Atas keberhasilannya menyelesaikan seluruh materi pembelajaran
                    dan memenuhi persyaratan evaluasi pada program kursus:
                </div>

                <div class="course-title">
                    {{ $certificate->course_title }}
                </div>

                <div class="completion">
                    Sertifikat ini diterbitkan sebagai pengakuan atas pencapaian
                    dan penyelesaian program pembelajaran di Dreamile International.
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="footer">

                <table class="footer-table">
                    <tr>

                        <td>
                            <div class="signature-line"></div>

                            <div class="signature-label">
                                DREAMILE INTERNATIONAL
                            </div>

                            <div class="signature-caption">
                                Penyelenggara Pembelajaran
                            </div>
                        </td>

                        <td>
                            <div class="seal">D</div>

                            <div class="certificate-number">
                                NO. {{ $certificate->certificate_number }}
                            </div>

                            <div class="footer-caption">
                                Official Certificate
                            </div>
                        </td>

                        <td>
                            <div class="signature-line"></div>

                            <div class="signature-label">
                                TANGGAL PENERBITAN
                            </div>

                            <div class="signature-caption">
                                {{ $certificate->issued_at->translatedFormat('d F Y') }}
                            </div>
                        </td>

                    </tr>
                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>
