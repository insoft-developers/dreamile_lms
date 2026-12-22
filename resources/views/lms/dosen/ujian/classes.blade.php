@extends('crm.master')

@section('content')
<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);
        padding: 90px 35px 40px;
        min-height: calc(100vh - 180px);
        box-sizing: border-box;
        position: relative;
    }

    .exam-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 28px;
    }

    .exam-page-header h3 {
        font-size: 25px;
        font-weight: 700;
        color: #253047;
        margin: 0 0 6px;
    }

    .exam-page-header p {
        color: #8992a5;
        margin: 0;
        font-size: 14px;
    }

    .teacher-class-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .teacher-class-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 14px;
        padding: 0;
        box-shadow: 0 5px 20px rgba(30, 45, 70, .04);
        transition: .2s ease;
        overflow: hidden;
        min-width: 0;
    }

    .teacher-class-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(30, 45, 70, .08);
    }

    .class-cover {
        width: 100%;
        aspect-ratio: 370 / 200;
        object-fit: cover;
        display: block;
    }

    .exam-card-body {
        padding: 20px 22px 24px;
    }

    .exam-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .exam-card-code {
        display: inline-block;
        background: #f1f3f8;
        color: #68738a;
        font-size: 12px;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 20px;
    }

    .exam-card-status {
        font-size: 12px;
    }

    .teacher-class-card h5 {
        font-size: 18px;
        font-weight: 700;
        color: #27334b;
        margin: 0 0 8px;
    }

    .exam-card-description {
        color: #8992a5;
        font-size: 13px;
        min-height: 40px;
        margin-bottom: 18px;
        line-height: 1.6;
    }

    .exam-card-info {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        border-top: 1px solid #f0f1f5;
        padding-top: 16px;
        margin-bottom: 20px;
    }

    .exam-card-info div {
        color: #68738a;
        font-size: 13px;
    }

    .exam-card-info strong {
        display: block;
        color: #27334b;
        font-size: 16px;
        margin-bottom: 3px;
    }

    .btn-exam-class {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #5265d8;
        color: #fff !important;
        padding: 10px 17px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: .2s;
        width: 100%;
    }

    .btn-exam-class:hover {
        background: #4052c4;
    }

    .exam-empty {
        background: #fff;
        border: 1px dashed #dce1eb;
        border-radius: 14px;
        padding: 55px 20px;
        text-align: center;
        color: #8992a5;
    }

    .exam-empty i {
        font-size: 42px;
        margin-bottom: 12px;
        color: #aab2c2;
    }

    @media(max-width: 1200px) {
        .teacher-class-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width: 767px) {
        .teacher-class-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }

        .exam-page-header h3 {
            font-size: 21px;
        }

        .exam-card-body {
            padding: 19px;
        }
    }
</style>

<div class="lms-content">

    <div class="exam-page-header">
        <div>
            <h3>Ujian</h3>
            <p>Kelola ujian berdasarkan kelas yang Anda ajar.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($classes->count() > 0)

        <div class="teacher-class-grid">

            @foreach($classes as $kelas)
                <div class="teacher-class-card">

                    {{-- Cover Kelas --}}
                    @if($kelas->image)
                        <img src="{{ asset('storage/' . $kelas->image) }}"
                             alt="{{ $kelas->name }}"
                             class="class-cover">
                    @else
                        <div class="class-cover d-flex align-items-center justify-content-center bg-light">
                            <i class="ri-image-line fs-1 text-muted"></i>
                        </div>
                    @endif

                    <div class="exam-card-body">

                        <div class="exam-card-top">
                            <span class="exam-card-code">
                                {{ $kelas->code }}
                            </span>

                            @if($kelas->is_active)
                                <span class="badge bg-success exam-card-status">Aktif</span>
                            @else
                                <span class="badge bg-secondary exam-card-status">Tidak Aktif</span>
                            @endif
                        </div>

                        <h5>{{ $kelas->name }}</h5>

                        <div class="exam-card-description">
                            {{ $kelas->description ?: 'Tidak ada deskripsi kelas.' }}
                        </div>

                        <div class="exam-card-info">
                            <div>
                                <strong>{{ $kelas->exams_count }}</strong>
                                Ujian
                            </div>

                            <div>
                                <strong>{{ $kelas->students_count }}</strong>
                                Mahasiswa
                            </div>

                            <div>
                                <strong>{{ $kelas->quota ?: '-' }}</strong>
                                Kuota
                            </div>
                        </div>

                        <a href="{{ route('teacher.ujian.index', $kelas->id) }}"
                           class="btn-exam-class">
                            <i class="fas fa-folder-open"></i>
                            Kelola Ujian
                        </a>

                    </div>
                </div>
            @endforeach

        </div>

    @else

        <div class="exam-empty">
            <i class="fas fa-chalkboard"></i>
            <h5>Belum Ada Kelas</h5>
            <p>Anda belum memiliki kelas aktif untuk dikelola.</p>
        </div>

    @endif

</div>
@endsection
