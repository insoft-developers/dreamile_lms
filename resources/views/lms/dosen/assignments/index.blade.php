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

    .assignment-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 22px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .025);
    }

    .assignment-table th {
        background: #f8f9fc;
        font-weight: 600;
        white-space: nowrap;
    }

    .assignment-table td {
        vertical-align: middle;
    }

    @media(max-width:991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 90px 20px 30px;
        }
    }

    @media(max-width:576px) {
        .lms-content {
            padding: 85px 12px 25px;
        }
    }
</style>

<div class="lms-content">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <div>
            <h4 class="fw-bold mb-1">{{ $judul }}</h4>

            <p class="text-muted mb-0">
                Kelas: {{ $kelas->name }} |
                Kode: {{ $kelas->code }}
            </p>
        </div>

        <div class="d-flex gap-2 mt-3 mt-md-0">

            <a href="{{ $type === 'assignment'
                ? route('teacher.tugas')
                : route('teacher.ujian') }}"
                class="btn btn-light">

                <i class="ri-arrow-left-line me-1"></i>
                Kembali

            </a>



            <a href="{{ $type === 'assignment'
    ? route('teacher.tugas.create', $kelas->id)
    : route('teacher.ujian.create', $kelas->id) }}"
                class="btn btn-primary">
                <i class="ri-add-line me-1"></i>
                Tambah {{ $judul }}
            </a>

        </div>

    </div>

    {{-- STATISTIK --}}
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="assignment-card">
                <div class="text-muted mb-1">Total {{ $judul }}</div>
                <h4 class="fw-bold mb-0">{{ $assignments->total() }}</h4>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="assignment-card">
                <div class="text-muted mb-1">Dipublikasikan</div>
                <h4 class="fw-bold text-success mb-0">
                    {{ $assignments->where('is_published', true)->count() }}
                </h4>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="assignment-card">
                <div class="text-muted mb-1">Draft</div>
                <h4 class="fw-bold text-warning mb-0">
                    {{ $assignments->where('is_published', false)->count() }}
                </h4>
            </div>
        </div>

    </div>

    {{-- DAFTAR --}}
    <div class="assignment-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar {{ $judul }}</h5>

            <span class="badge bg-primary">
                {{ $kelas->name }}
            </span>
        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover assignment-table">

                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Judul</th>
                        <th>Jumlah Soal</th>
                        <th>Mulai</th>
                        <th>Batas Waktu</th>
                        <th>Status</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($assignments as $index => $item)

                    <tr>

                        <td>
                            {{ $assignments->firstItem() + $index }}
                        </td>

                        <td>
                            <strong>{{ $item->title }}</strong>

                            @if($item->description)
                            <div class="text-muted small">
                                {{ \Illuminate\Support\Str::limit($item->description, 80) }}
                            </div>
                            @endif
                        </td>

                        <td>
                            {{ $item->questions_count }} soal
                        </td>

                        <td>
                            {{ $item->start_at
                                    ? $item->start_at->format('d-m-Y H:i')
                                    : '-' }}
                        </td>

                        <td>
                            {{ $item->deadline_at
                                    ? $item->deadline_at->format('d-m-Y H:i')
                                    : '-' }}
                        </td>

                        <td>
                            @if($item->is_published)
                            <span class="badge bg-success">
                                Dipublikasikan
                            </span>
                            @else
                            <span class="badge bg-warning text-dark">
                                Draft
                            </span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex flex-wrap align-items-center" style="gap:6px;">

                                {{-- PENGUMPULAN TUGAS --}}
                                @if($type === 'assignment')
                                <a href="{{ route('teacher.tugas.submissions.index', [
    $kelas->id,
    $item->id
]) }}"
                                    class="btn btn-sm"
                                    style="background:#e8f4ff;color:#2563eb;"
                                    title="Lihat Pengumpulan">
                                    <i class="ri-file-list-3-line"></i>
                                </a>
                                @endif

                                {{-- 1. KELOLA SOAL --}}
                                <a href="{{ route('teacher.assignment.questions.index', [
                $kelas->id,
                $item->id
            ]) }}"
                                    class="btn btn-sm"
                                    style="background:#eef2ff;color:#6366f1;"
                                    title="Kelola Soal">
                                    <i class="ri-question-line"></i>
                                </a>

                                {{-- 2. EDIT --}}
                                <a href="{{ $type === 'assignment'
                ? route('teacher.tugas.edit', [$kelas->id, $item->id])
                : route('teacher.ujian.edit', [$kelas->id, $item->id]) }}"
                                    class="btn btn-sm"
                                    style="background:#fff7df;color:#d69e00;"
                                    title="Edit">
                                    <i class="ri-edit-line"></i>
                                </a>

                                {{-- 3. PUBLIKASI --}}
                                <form method="POST"
                                    action="{{ $type === 'assignment'
                    ? route('teacher.tugas.toggle', [$kelas->id, $item->id])
                    : route('teacher.ujian.toggle', [$kelas->id, $item->id]) }}"
                                    onsubmit="return confirm('Ubah status publikasi?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="btn btn-sm"
                                        style="background:#e8f8ef;color:#16a34a;"
                                        title="Ubah Publikasi">
                                        <i class="ri-global-line"></i>
                                    </button>
                                </form>

                                {{-- 4. HAPUS --}}
                                <form method="POST"
                                    action="{{ $type === 'assignment'
                    ? route('teacher.tugas.destroy', [$kelas->id, $item->id])
                    : route('teacher.ujian.destroy', [$kelas->id, $item->id]) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-sm"
                                        style="background:#fff0f0;color:#dc2626;"
                                        title="Hapus">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="ri-file-list-3-line fs-1 text-muted"></i>

                            <h6 class="fw-bold mt-2">
                                Belum Ada {{ $judul }}
                            </h6>

                            <p class="text-muted mb-0">
                                Belum ada {{ strtolower($judul) }} untuk kelas ini.
                            </p>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-end mt-3">
            {{ $assignments->links() }}
        </div>

    </div>

</div>

@endsection