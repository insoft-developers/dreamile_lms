@extends('lms.frontend.master')

@section('mcontent')

<div class="container student-dashboard">
    <div class="row">

        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">

            <div class="student-content-card">


                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                    <div>
                        <h4 class="student-page-title">Riwayat Pendidikan</h4>
                        <p class="student-page-subtitle mb-0">
                            Tambahkan riwayat pendidikan Anda dari sekolah hingga perguruan tinggi.
                        </p>
                    </div>

                    <div class="d-flex align-items-center" style="gap: 8px;">
                        <a href="{{ route('lms.mahasiswa.landing-page.index') }}"
                            class="btn btn-light btn-back-education">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>

                        <button type="button"
                            class="btn btn-primary btn-add-education"
                            data-toggle="modal"
                            data-target="#educationModal">
                            <i class="fas fa-plus mr-1"></i> Tambah Pendidikan
                        </button>
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data Anda.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @forelse($educations as $education)

                <div class="education-item">

                    <div class="education-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>

                    <div class="education-info">

                        <div class="d-flex justify-content-between flex-wrap">
                            <div>
                                <h5>{{ $education->institution }}</h5>

                                <div class="education-level">
                                    {{ $education->education_level }}
                                    @if($education->major)
                                    · {{ $education->major }}
                                    @endif
                                </div>

                                <div class="education-meta">
                                    <i class="fas fa-calendar-alt"></i>
                                    {{ $education->start_year }}
                                    -
                                    {{ $education->end_year ?: 'Sekarang' }}

                                    @if($education->city)
                                    <span class="mx-2">·</span>
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $education->city }}
                                    @endif
                                </div>
                            </div>

                            <div class="education-actions">
                                <span class="visibility-label {{ $education->is_visible ? 'visible' : 'hidden' }}">
                                    {{ $education->is_visible ? 'Publik' : 'Privat' }}
                                </span>

                                <button type="button"
                                    class="btn btn-sm btn-light"
                                    onclick="editEducation({{ $education->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form method="POST"
                                    action="{{ route('lms.mahasiswa.landing-page.education.delete', $education->id) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus riwayat pendidikan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-light text-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        @if($education->description)
                        <p class="education-description">
                            {{ $education->description }}
                        </p>
                        @endif

                    </div>
                </div>

                @empty

                <div class="education-empty">
                    <div class="empty-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h5>Belum Ada Riwayat Pendidikan</h5>
                    <p>Silakan tambahkan riwayat pendidikan Anda.</p>
                </div>

                @endforelse

            </div>
        </div>
    </div>
</div>


{{-- MODAL TAMBAH / EDIT --}}
<div class="modal fade" id="educationModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">

            <form method="POST" id="educationForm"
                action="{{ route('lms.mahasiswa.landing-page.education.store') }}">

                @csrf

                <div id="educationMethod"></div>

                <div class="modal-header">
                    <h5 class="modal-title" id="educationModalTitle">
                        Tambah Riwayat Pendidikan
                    </h5>

                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Jenjang Pendidikan <span class="text-danger">*</span></label><br>

                        <select name="education_level" id="education_level"
                            class="form-control" required>
                            <option value="">Pilih Jenjang</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA / SMK">SMA / SMK</option>
                            <option value="D1">D1</option>
                            <option value="D2">D2</option>
                            <option value="D3">D3</option>
                            <option value="D4">D4</option>
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>

                    </div>

                    <br><br>
                    <div class="form-group">
                        <label>Nama Sekolah / Perguruan Tinggi <span class="text-danger">*</span></label>
                        <input type="text" name="institution" id="institution"
                            class="form-control" required
                            placeholder="Contoh: Universitas Indonesia">
                    </div>

                    <div class="form-group">
                        <label>Jurusan / Program Studi</label>
                        <input type="text" name="major" id="major"
                            class="form-control"
                            placeholder="Contoh: Teknik Informatika">
                    </div>

                    <div class="form-group">
                        <label>Kota</label>
                        <input type="text" name="city" id="city"
                            class="form-control"
                            placeholder="Contoh: Medan">
                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tahun Mulai <span class="text-danger">*</span></label>
                                <input type="number" name="start_year" id="start_year"
                                    class="form-control" min="1950" max="2100"
                                    required placeholder="Contoh: 2018">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tahun Selesai</label>
                                <input type="number" name="end_year" id="end_year"
                                    class="form-control" min="1950" max="2100"
                                    placeholder="Kosongkan jika masih berlangsung">
                            </div>
                        </div>

                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="description" id="description"
                            class="form-control" rows="3"
                            placeholder="Tambahkan informasi pendidikan jika diperlukan"></textarea>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="is_visible" value="1"
                                class="custom-control-input"
                                id="is_visible" checked>

                            <label class="custom-control-label" for="is_visible">
                                Tampilkan pada halaman profil publik
                            </label>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                        data-dismiss="modal">Batal</button>

                    <button type="submit" class="btn btn-primary">
                        Simpan Pendidikan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<style>
    .student-dashboard {
        margin-top: 165px;
        margin-bottom: 20px;
    }


    .education-item {
        display: flex;
        gap: 16px;
        padding: 20px 0;
        border-bottom: 1px solid #edf0f5;
    }

    .education-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        border-radius: 12px;
        background: #eef1ff;
        color: #4055b5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .education-info {
        flex: 1;
        min-width: 0;
    }

    .education-info h5 {
        font-size: 15px;
        font-weight: 700;
        color: #263248;
        margin-bottom: 5px;
    }

    .education-level {
        font-size: 13px;
        color: #4055b5;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .education-meta {
        font-size: 12px;
        color: #8490a3;
    }

    .education-description {
        font-size: 13px;
        color: #667085;
        margin-top: 12px;
        margin-bottom: 0;
        line-height: 1.7;
    }

    .education-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .visibility-label {
        font-size: 11px;
        padding: 5px 9px;
        border-radius: 20px;
        margin-right: 5px;
    }

    .visibility-label.visible {
        background: #e8f7ee;
        color: #218653;
    }

    .visibility-label.hidden {
        background: #f1f2f4;
        color: #7b8492;
    }

    .education-empty {
        text-align: center;
        padding: 55px 15px;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        background: #eef1ff;
        color: #4055b5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        margin: 0 auto 15px;
    }

    .education-empty h5 {
        font-size: 15px;
        font-weight: 700;
        color: #263248;
    }

    .education-empty p {
        font-size: 12px;
        color: #8490a3;
    }

    .btn-add-education {
        font-size: 12px;
        border-radius: 7px;
        padding: 9px 14px;
    }

    #educationModal .modal-title {
        font-size: 16px;
        font-weight: 700;
        color: #263248;
    }

    #educationModal label {
        font-size: 12px;
        font-weight: 600;
        color: #455168;
    }

    #educationModal .form-control {
        font-size: 13px;
        border-radius: 7px;
        border-color: #e4e8ef;
    }

    #educationModal .form-control::placeholder {
        font-size: 12px;
        color: #a0a8b5;
    }

    .btn-back-education {
        font-size: 12px;
        border: 1px solid #e4e8ef;
        border-radius: 7px;
        padding: 9px 14px;
        color: #526078;
        background: #fff;
    }

    .btn-back-education:hover {
        background: #f5f6fa;
        color: #4055b5;
    }

    @media (max-width: 575px) {
        .education-item {
            gap: 10px;
        }

        .education-actions {
            margin-top: 12px;
        }

        .btn-add-education {
            margin-top: 15px;
        }
    }
</style>


<script>
    const educationData = @json($educations->keyBy('id'));

    function editEducation(id) {
        const data = educationData[id];

        if (!data) return;

        document.getElementById('educationModalTitle').innerText =
            'Edit Riwayat Pendidikan';

        const form = document.getElementById('educationForm');

        form.action =
            "{{ url('lms/mahasiswa/landing-page/pendidikan') }}/" + id;

        document.getElementById('educationMethod').innerHTML =
            '@method("PUT")';

        document.getElementById('education_level').value =
            data.education_level || '';

        document.getElementById('institution').value =
            data.institution || '';

        document.getElementById('major').value =
            data.major || '';

        document.getElementById('city').value =
            data.city || '';

        document.getElementById('start_year').value =
            data.start_year || '';

        document.getElementById('end_year').value =
            data.end_year || '';

        document.getElementById('description').value =
            data.description || '';

        document.getElementById('is_visible').checked =
            Boolean(data.is_visible);

        $('#educationModal').modal('show');
    }

    document.querySelector('.btn-add-education').addEventListener('click', function() {
        const form = document.getElementById('educationForm');

        form.reset();

        form.action =
            "{{ route('lms.mahasiswa.landing-page.education.store') }}";

        document.getElementById('educationMethod').innerHTML = '';

        document.getElementById('educationModalTitle').innerText =
            'Tambah Riwayat Pendidikan';

        document.getElementById('is_visible').checked = true;
    });
</script>

@endsection