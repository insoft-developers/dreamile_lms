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

    .exam-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .exam-header h3 {
        color: #253047;
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .exam-header p {
        color: #8992a5;
        font-size: 14px;
        margin: 0;
    }

    .btn-exam-primary {
        background: #5265d8;
        color: white !important;
        border: 0;
        padding: 11px 17px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-exam-primary:hover {
        background: #4052c4;
    }

    .exam-class-info {
        background: #fff;
        border: 1px solid #edf0f5;
        padding: 18px 22px;
        border-radius: 12px;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .exam-class-info strong {
        color: #27334b;
        font-size: 16px;
    }

    .exam-class-info span {
        color: #8992a5;
        font-size: 13px;
    }

    .exam-table-wrapper {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(30, 45, 70, .04);
    }

    .exam-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .exam-table th {
        background: #f8f9fc;
        color: #68738a;
        font-size: 12px;
        font-weight: 700;
        padding: 15px 16px;
        white-space: nowrap;
        border-bottom: 1px solid #edf0f5;
    }

    .exam-table td {
        padding: 16px;
        color: #566176;
        font-size: 13px;
        border-bottom: 1px solid #f0f1f5;
        vertical-align: middle;
    }

    .exam-table tr:last-child td {
        border-bottom: 0;
    }

    .exam-title {
        color: #27334b;
        font-weight: 700;
        font-size: 14px;
    }

    .exam-subtitle {
        color: #929bad;
        font-size: 12px;
        margin-top: 4px;
    }

    .exam-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-published {
        background: #e8f8ef;
        color: #20965a;
    }

    .status-draft {
        background: #fff4df;
        color: #b77b13;
    }

    .exam-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .exam-action {
        width: 32px;
        height: 32px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        font-size: 12px;
        text-decoration: none !important;
        cursor: pointer;
    }

    .action-question {
        background: #edf0ff;
        color: #5265d8;
    }

    .action-edit {
        background: #fff4df;
        color: #bd861e;
    }

    .action-delete {
        background: #ffebeb;
        color: #dc5555;
    }

    .action-publish {
        background: #e8f8ef;
        color: #20965a;
    }

    .exam-empty {
        text-align: center;
        padding: 55px 20px;
        color: #8992a5;
    }

    .exam-empty i {
        font-size: 42px;
        color: #aab2c2;
        margin-bottom: 12px;
    }

    .exam-empty h5 {
        color: #27334b;
        font-weight: 700;
    }

    @media(max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width: 767px) {
        .exam-table-wrapper {
            overflow-x: auto;
        }

        .exam-table {
            min-width: 850px;
        }
    }

    @media(max-width: 576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }

        .exam-header h3 {
            font-size: 21px;
        }
    }
</style>

<div class="lms-content">

    <div class="exam-header">
        <div>
            <h3>Daftar Ujian</h3>
            <p>Kelola ujian dan soal untuk kelas ini.</p>
        </div>

        <a href="{{ route('teacher.ujian.create', $kelas->id) }}"
            class="btn-exam-primary">
            <i class="fas fa-plus"></i>
            Tambah Ujian
        </a>
    </div>

    <div class="exam-class-info">
        <div>
            <span>Kelas</span><br>
            <strong>{{ $kelas->name }}</strong>
        </div>

        <div>
            <span>Kode Kelas</span><br>
            <strong>{{ $kelas->code }}</strong>
        </div>

        <div>
            <span>Total Ujian</span><br>
            <strong>{{ $exams->count() }}</strong>
        </div>

        <a href="{{ route('teacher.ujian') }}"
            class="btn btn-sm btn-light">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
    @endif

    <div class="exam-table-wrapper">

        @if($exams->count())

        <table class="exam-table">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Ujian</th>
                    <th>Jadwal</th>
                    <th>Durasi</th>
                    <th>Jumlah Soal</th>
                    <th>Status</th>
                    <th width="170">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($exams as $exam)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <div class="exam-title">
                            {{ $exam->title }}
                        </div>

                        <div class="exam-subtitle">
                            Maks. {{ $exam->max_attempts }} percobaan
                        </div>
                    </td>

                    <td>
                        @if($exam->start_at)
                        {{ $exam->start_at->format('d/m/Y H:i') }}
                        @else
                        <span class="text-muted">Belum ditentukan</span>
                        @endif
                    </td>

                    <td>{{ $exam->duration_minutes }} menit</td>

                    <td>{{ $exam->questions_count }} soal</td>

                    <td>
                        @if($exam->is_published)
                        <span class="exam-status status-published">
                            Dipublikasikan
                        </span>
                        @else
                        <span class="exam-status status-draft">
                            Draft
                        </span>
                        @endif
                    </td>

                    <td>
                        <div class="exam-actions">

                            {{-- Kelola soal --}}
                            <a href="{{ route('teacher.ujian.questions.index', [
                                    $kelas->id,
                                    $exam->id
                                ]) }}"
                                class="btn btn-sm"
                                style="background:#eef2ff;color:#6366f1;"
                                title="Kelola Soal">
                                <i class="ri-question-line"></i>
                            </a>

                            <a href="{{ route('teacher.ujian.results', [
                                    $kelas->id,
                                    $exam->id
                                ]) }}"
                                class="exam-action"
                                style="background:#e8f8ef;color:#20965a;"
                                title="Lihat Hasil Ujian">
                                <i class="ri-bar-chart-line"></i>
                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('teacher.ujian.edit', [$kelas->id, $exam->id]) }}"
                                class="exam-action action-edit"
                                title="Edit ujian">
                                <i class="ri-edit-line"></i>
                            </a>

                            {{-- Publikasi --}}
                            <form action="{{ route('teacher.ujian.toggle', [$kelas->id, $exam->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Ubah status publikasi ujian ini?')">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="exam-action action-publish"
                                    title="Ubah publikasi">
                                    <i class="ri-global-line"></i>
                                </button>
                            </form>

                            {{-- Hapus --}}
                            <form action="{{ route('teacher.ujian.destroy', [$kelas->id, $exam->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus ujian ini? Seluruh soal dan jawaban terkait juga akan terhapus.')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="exam-action action-delete"
                                    title="Hapus ujian">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @else

        <div class="exam-empty">
            <i class="fas fa-file-alt"></i>
            <h5>Belum Ada Ujian</h5>
            <p>Silakan tambahkan ujian pertama untuk kelas ini.</p>
        </div>

        @endif

    </div>

</div>
@endsection