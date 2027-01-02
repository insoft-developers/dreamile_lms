@extends('crm.master')

@section('content')

<style>
    .lms-content {
        margin-left: 235px;
        width: calc(100% - 235px);

        /* Jarak dari header dan sidebar */
        padding: 90px 35px 40px 35px;

        min-height: calc(100vh - 180px);
        box-sizing: border-box;
        position: relative;
    }

    .lms-page-title {
        font-size: 23px;
        font-weight: 700;
        color: #253047;
    }

    .lms-stat-card {
        border: 1px solid #edf0f5;
        border-radius: 12px;
        background: #fff;
        height: 100%;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .035);
    }

    .lms-stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 23px;
    }

    .lms-stat-number {
        font-size: 25px;
        font-weight: 700;
        color: #253047;
    }

    .lms-table-card {
        border: 1px solid #edf0f5;
        border-radius: 12px;
        background: white;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .035);
    }

    .lms-table-card .table th {
        background: #f8f9fc;
        color: #697586;
        font-size: 12px;
        text-transform: uppercase;
        font-weight: 700;
        white-space: nowrap;
        padding: 15px 12px;
    }

    .lms-table-card .table td {
        padding: 14px 12px;
        vertical-align: middle;
        font-size: 13px;
    }

    .lms-student-name {
        font-weight: 600;
        color: #253047;
    }

    .lms-muted {
        color: #8993a4;
        font-size: 12px;
    }

    .lms-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #eef0ff;
        color: #5965e9;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 700;
        flex-shrink: 0;
    }

    .lms-content .card {
        border-radius: 12px;
    }

    @media(max-width: 991px) {
        .lms-content {
            margin-left: 0;
            width: 100%;
            padding: 20px 15px;
        }
    }
</style>

<div class="lms-content">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h4 class="lms-page-title mb-1">Mahasiswa</h4>
            <p class="text-muted mb-0">
                Kelola akun mahasiswa
            </p>
        </div>



    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- STATISTICS --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-4 col-md-6">
            <div class="lms-stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="lms-stat-icon bg-primary-subtle text-primary">
                        <i class="ri-group-line"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Mahasiswa</div>
                        <div class="lms-stat-number">
                            {{ number_format($totalCustomers) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="lms-stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="lms-stat-icon bg-success-subtle text-success">
                        <i class="ri-user-follow-line"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Sudah Memiliki Akun</div>
                        <div class="lms-stat-number">
                            {{ number_format($totalAccounts) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="lms-stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="lms-stat-icon bg-info-subtle text-info">
                        <i class="ri-shield-check-line"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Akun Aktif</div>
                        <div class="lms-stat-number">
                            {{ number_format($activeAccounts) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- STUDENT TABLE --}}
    <div class="lms-table-card">

        <div class="p-3 border-bottom">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div>
                    <h5 class="mb-1 fw-bold">Daftar Mahasiswa</h5>

                </div>

                <form method="GET" action="{{ route('lms.admin.mahasiswa.index') }}"
                    class="d-flex gap-2">

                    <div class="input-group" style="max-width:320px;">
                        <span class="input-group-text bg-white">
                            <i class="ri-search-line"></i>
                        </span>

                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama, email, telepon..."
                            value="{{ request('search') }}">
                    </div>

                    <button class="btn btn-primary">
                        Cari
                    </button>

                    <a href="{{ route('lms.admin.mahasiswa.export.excel', request()->only('search')) }}"
                        class="btn btn-success">
                        <i class="ri-file-excel-2-line"></i> Excel
                    </a>

                    <a href="{{ route('lms.admin.mahasiswa.export.pdf', request()->only('search')) }}"
                        class="btn btn-danger">
                        <i class="ri-file-pdf-line"></i> PDF
                    </a>

                    @if(request('search'))
                    <a href="{{ route('lms.admin.mahasiswa.index') }}"
                        class="btn btn-light">
                        Reset
                    </a>
                    @endif

                </form>

            </div>
        </div>

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Mahasiswa</th>
                        <th>Kontak</th>
                        <th>Asal Sekolah</th>
                        <th>Akun LMS</th>
                        <th>Status</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($students as $student)

                    <tr>

                        <td>
                            {{ $students->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="lms-avatar">
                                    {{ strtoupper(substr($student->fullname ?? 'M', 0, 1)) }}
                                </div>

                                <div>
                                    <div class="lms-student-name">
                                        {{ $student->fullname }}
                                    </div>

                                    <div class="lms-muted">
                                        {{ $student->major ?? '-' }}
                                        @if($student->class)
                                        · {{ $student->class }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <div>{{ $student->email ?? '-' }}</div>
                            <div class="lms-muted">
                                {{ $student->phone_number ?? '-' }}
                            </div>
                        </td>

                        <td>
                            {{ $student->school_from ?? '-' }}
                        </td>

                        <td>
                            @if($student->account_id)
                            <div class="fw-semibold">
                                {{ $student->login_email }}
                            </div>
                            <div class="lms-muted">
                                @if($student->last_login_at)
                                Login:
                                {{ \Carbon\Carbon::parse($student->last_login_at)->format('d/m/Y H:i') }}
                                @else
                                Belum pernah login
                                @endif
                            </div>
                            @else
                            <span class="text-muted">Belum memiliki akun</span>
                            @endif
                        </td>

                        <td>
                            @if(!$student->account_id)
                            <span class="badge bg-secondary-subtle text-secondary">
                                Belum Ada Akun
                            </span>
                            @elseif($student->account_active)
                            <span class="badge bg-success-subtle text-success">
                                Aktif
                            </span>
                            @else
                            <span class="badge bg-danger-subtle text-danger">
                                Nonaktif
                            </span>
                            @endif
                        </td>

                        <td>
                            @if(!$student->account_id)

                            <button type="button"
                                class="btn btn-sm btn-primary"
                                onclick="openCreateModal(
                                            {{ $student->id }},
                                            @js($student->fullname),
                                            @js($student->email)
                                        )">
                                <i class="ri-user-add-line"></i>
                                Buat Akun
                            </button>

                            @else

                            <div class="d-flex flex-wrap gap-1">

                                <button type="button"
                                    class="btn btn-sm btn-light"
                                    title="Ubah email"
                                    onclick="openEmailModal(
                                                {{ $student->account_id }},
                                                @js($student->login_email)
                                            )">
                                    <i class="ri-mail-line"></i>
                                </button>

                                <button type="button"
                                    class="btn btn-sm btn-light"
                                    title="Reset password"
                                    onclick="openPasswordModal({{ $student->account_id }})">
                                    <i class="ri-lock-password-line"></i>
                                </button>

                                <form method="POST"
                                    action="{{ route('lms.admin.mahasiswa.toggle', $student->account_id) }}"
                                    onsubmit="return confirm('Apakah Anda yakin ingin mengubah status akun ini?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="btn btn-sm {{ $student->account_active ? 'btn-danger' : 'btn-success' }}"
                                        title="{{ $student->account_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="{{ $student->account_active ? 'ri-user-unfollow-line' : 'ri-user-follow-line' }}"></i>
                                    </button>
                                </form>

                                {{-- Detail Mahasiswa --}}
                                <a href="{{ route('lms.admin.mahasiswa.show', $student->account_id) }}"
                                    class="btn btn-sm btn-info text-white"
                                    title="Detail Mahasiswa">
                                    <i class="ri-eye-line"></i>
                                </a>

                                {{-- PDF Nilai --}}
                                <a href="{{ route('lms.admin.mahasiswa.nilai.pdf', $student->account_id) }}"
                                    class="btn btn-sm btn-danger"
                                    title="Download PDF Nilai"
                                    target="_blank">
                                    <i class="ri-file-pdf-line"></i>
                                </a>

                                {{-- Public Profile --}}
                                <a href="{{ route('lms.admin.mahasiswa.public-profile', $student->account_id) }}"
                                    class="btn btn-sm btn-success"
                                    title="Lihat Public Profile"
                                    target="_blank">
                                    <i class="ri-global-line"></i>
                                </a>

                            </div>

                            @endif
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="ri-user-search-line fs-1 text-muted"></i>
                            <h6 class="mt-2">Data mahasiswa tidak ditemukan</h6>
                            <p class="text-muted mb-0">
                                Belum ada customer dengan status deal.
                            </p>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">

            <small class="text-muted">
                Menampilkan {{ $students->firstItem() ?? 0 }}
                sampai {{ $students->lastItem() ?? 0 }}
                dari {{ $students->total() }} mahasiswa
            </small>

            {{ $students->links() }}

        </div>

    </div>

</div>

{{-- MODAL BUAT AKUN --}}
<div class="modal fade" id="modalCreateAccount" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" action="{{ route('lms.admin.mahasiswa.store') }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Buat Akun Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="customer_id" id="create_customer_id">

                    <div class="mb-3">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text" id="create_student_name"
                            class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Login</label>
                        <input type="email" name="email" id="create_email"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                            class="form-control" minlength="8" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                            class="form-control" minlength="8" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        Simpan Akun
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- MODAL UBAH EMAIL --}}
<div class="modal fade" id="modalEmail" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" id="formEmail">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Ubah Email Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Email Baru</label>
                    <input type="email" name="email" id="edit_email"
                        class="form-control" required>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- MODAL RESET PASSWORD --}}
<div class="modal fade" id="modalPassword" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" id="formPassword">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Reset Password Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password"
                            class="form-control" minlength="8" required>
                    </div>

                    <div>
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                            class="form-control" minlength="8" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        Reset Password
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openCreateModal(id, name, email) {
        document.getElementById('create_customer_id').value = id;
        document.getElementById('create_student_name').value = name || '';
        document.getElementById('create_email').value = email || '';

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalCreateAccount')
        ).show();
    }

    function openEmailModal(id, email) {
        document.getElementById('edit_email').value = email || '';

        document.getElementById('formEmail').action =
            "{{ url('/lms/admin/mahasiswa/account') }}/" + id + "/email";

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalEmail')
        ).show();
    }

    function openPasswordModal(id) {
        document.getElementById('formPassword').action =
            "{{ url('/lms/admin/mahasiswa/account') }}/" + id + "/password";

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalPassword')
        ).show();
    }
</script>
@endpush