@extends('lms.frontend.master')

@section('mcontent')

<div class="container student-dashboard">
    <div class="row">

        @include('lms.frontend.partials.sidebar')

        <div class="col-lg-9">

            <div class="student-content-card">

                {{-- HEADER --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                    <div>
                        <h4 class="student-page-title">Pengalaman Kerja</h4>
                        <p class="student-page-subtitle mb-0">
                            Tambahkan pengalaman profesional, pekerjaan, magang, maupun freelance Anda.
                        </p>
                    </div>

                    <div class="d-flex align-items-center flex-wrap" style="gap:8px;">
                        <a href="{{ route('lms.mahasiswa.landing-page.index') }}"
                            class="btn btn-light btn-back-experience">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>

                        <button type="button"
                            class="btn btn-primary btn-add-experience"
                            data-toggle="modal"
                            data-target="#experienceModal">
                            <i class="fas fa-plus mr-1"></i> Tambah Pengalaman
                        </button>
                    </div>
                </div>

                {{-- ALERT --}}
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

                {{-- LIST PENGALAMAN --}}
                @forelse($experiences as $experience)

                <div class="experience-item">

                    <div class="experience-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>

                    <div class="experience-info">

                        <div class="d-flex justify-content-between flex-wrap">

                            <div>
                                <h5>{{ $experience->position }}</h5>

                                <div class="experience-company">
                                    {{ $experience->company }}
                                </div>

                                <div class="experience-meta">

                                    @if($experience->employment_type)
                                    <span>
                                        {{ $experience->employment_type }}
                                    </span>
                                    <span class="mx-2">·</span>
                                    @endif

                                    <span>
                                        {{ \Carbon\Carbon::parse($experience->start_date)->format('M Y') }}
                                        -
                                        @if($experience->is_current)
                                        Sekarang
                                        @elseif($experience->end_date)
                                        {{ \Carbon\Carbon::parse($experience->end_date)->format('M Y') }}
                                        @else
                                        -
                                        @endif
                                    </span>

                                    @if($experience->location)
                                    <span class="mx-2">·</span>
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $experience->location }}
                                    @endif

                                </div>
                            </div>

                            <div class="experience-actions">

                                <span class="visibility-label {{ $experience->is_visible ? 'visible' : 'hidden' }}">
                                    {{ $experience->is_visible ? 'Publik' : 'Privat' }}
                                </span>

                                <button type="button"
                                    class="btn btn-sm btn-light"
                                    onclick="editExperience({{ $experience->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form method="POST"
                                    action="{{ route('lms.mahasiswa.landing-page.experience.delete', $experience->id) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus pengalaman kerja ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-sm btn-light text-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </div>

                        @if($experience->description)
                        <p class="experience-description">
                            {{ $experience->description }}
                        </p>
                        @endif

                    </div>
                </div>

                @empty

                <div class="experience-empty">
                    <div class="empty-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>

                    <h5>Belum Ada Pengalaman Kerja</h5>

                    <p>
                        Tambahkan pengalaman kerja, magang, atau freelance
                        untuk melengkapi profil profesional Anda.
                    </p>
                </div>

                @endforelse

            </div>
        </div>
    </div>
</div>


{{-- MODAL TAMBAH / EDIT --}}
<div class="modal fade" id="experienceModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">

            <form method="POST" id="experienceForm"
                action="{{ route('lms.mahasiswa.landing-page.experience.store') }}">

                @csrf

                <div id="experienceMethod"></div>

                <div class="modal-header">
                    <h5 class="modal-title" id="experienceModalTitle">
                        Tambah Pengalaman Kerja
                    </h5>

                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Posisi / Jabatan <span class="text-danger">*</span></label>

                        <input type="text"
                            name="position"
                            id="position"
                            class="form-control"
                            required
                            placeholder="Contoh: Software Developer">
                    </div>

                    <div class="form-group">
                        <label>Nama Perusahaan <span class="text-danger">*</span></label>

                        <input type="text"
                            name="company"
                            id="company"
                            class="form-control"
                            required
                            placeholder="Contoh: PT Teknologi Indonesia">
                    </div>

                    <div class="form-group">
                        <label>Jenis Pekerjaan</label>
                        <br>

                        <select name="employment_type"
                            id="employment_type"
                            class="form-control">

                            <option value="">Pilih Jenis Pekerjaan</option>
                            <option value="Full-time">Full-time</option>
                            <option value="Part-time">Part-time</option>
                            <option value="Freelance">Freelance</option>
                            <option value="Internship">Internship / Magang</option>
                            <option value="Contract">Contract</option>
                            <option value="Self-employed">Wirausaha</option>

                        </select>
                    </div>
                    <br>
                    <br>

                    <div class="form-group">
                        <label>Lokasi Pekerjaan</label>

                        <input type="text"
                            name="location"
                            id="location"
                            class="form-control"
                            placeholder="Contoh: Medan, Sumatera Utara">
                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Mulai <span class="text-danger">*</span></label>

                                <input type="date"
                                    name="start_date"
                                    id="start_date"
                                    class="form-control"
                                    required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Selesai</label>

                                <input type="date"
                                    name="end_date"
                                    id="end_date"
                                    class="form-control">
                            </div>
                        </div>

                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">

                            <input type="checkbox"
                                name="is_current"
                                value="1"
                                class="custom-control-input"
                                id="is_current">

                            <label class="custom-control-label" for="is_current">
                                Saya masih bekerja di perusahaan ini
                            </label>

                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Pekerjaan</label>

                        <textarea name="description"
                            id="description"
                            class="form-control"
                            rows="4"
                            placeholder="Jelaskan tanggung jawab, pekerjaan, dan pencapaian Anda..."></textarea>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">

                            <input type="checkbox"
                                name="is_visible"
                                value="1"
                                class="custom-control-input"
                                id="is_visible"
                                checked>

                            <label class="custom-control-label" for="is_visible">
                                Tampilkan pada halaman profil publik
                            </label>

                        </div>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-light"
                        data-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Simpan Pengalaman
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
    .experience-item {
        display: flex;
        gap: 16px;
        padding: 20px 0;
        border-bottom: 1px solid #edf0f5;
    }

    .experience-icon {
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

    .experience-info {
        flex: 1;
        min-width: 0;
    }

    .experience-info h5 {
        font-size: 15px;
        font-weight: 700;
        color: #263248;
        margin-bottom: 5px;
    }

    .experience-company {
        font-size: 13px;
        font-weight: 600;
        color: #4055b5;
        margin-bottom: 8px;
    }

    .experience-meta {
        font-size: 12px;
        color: #8490a3;
    }

    .experience-description {
        font-size: 13px;
        color: #667085;
        margin-top: 12px;
        margin-bottom: 0;
        line-height: 1.7;
        white-space: pre-line;
    }

    .experience-actions {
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

    .experience-empty {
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

    .experience-empty h5 {
        font-size: 15px;
        font-weight: 700;
        color: #263248;
    }

    .experience-empty p {
        font-size: 12px;
        color: #8490a3;
    }

    .btn-add-experience,
    .btn-back-experience {
        font-size: 12px;
        border-radius: 7px;
        padding: 9px 14px;
    }

    .btn-back-experience {
        border: 1px solid #e4e8ef;
        color: #526078;
        background: #fff;
    }

    .btn-back-experience:hover {
        background: #f5f6fa;
        color: #4055b5;
    }

    #experienceModal .modal-title {
        font-size: 16px;
        font-weight: 700;
        color: #263248;
    }

    #experienceModal label {
        font-size: 12px;
        font-weight: 600;
        color: #455168;
    }

    #experienceModal .form-control {
        font-size: 13px;
        border-radius: 7px;
        border-color: #e4e8ef;
    }

    #experienceModal .form-control::placeholder {
        font-size: 12px;
        color: #a0a8b5;
    }

    @media (max-width: 575px) {
        .experience-item {
            gap: 10px;
        }

        .experience-actions {
            margin-top: 12px;
        }

        .btn-add-experience {
            margin-top: 15px;
        }
    }
</style>


<script>
    const experienceData = @json($experiences->keyBy('id'));

    function editExperience(id) {
        const data = experienceData[id];

        if (!data) return;

        const form = document.getElementById('experienceForm');

        document.getElementById('experienceModalTitle').innerText =
            'Edit Pengalaman Kerja';

        form.action =
            "{{ url('lms/mahasiswa/landing-page/pengalaman-kerja') }}/" + id;

        document.getElementById('experienceMethod').innerHTML =
            '@method("PUT")';

        document.getElementById('position').value =
            data.position || '';

        document.getElementById('company').value =
            data.company || '';

        document.getElementById('employment_type').value =
            data.employment_type || '';

        document.getElementById('location').value =
            data.location || '';

        document.getElementById('start_date').value =
            data.start_date ? data.start_date.substring(0, 10) : '';

        document.getElementById('end_date').value =
            data.end_date ? data.end_date.substring(0, 10) : '';

        document.getElementById('is_current').checked =
            Boolean(data.is_current);

        document.getElementById('description').value =
            data.description || '';

        document.getElementById('is_visible').checked =
            Boolean(data.is_visible);

        $('#experienceModal').modal('show');

        toggleEndDate();
    }

    document.querySelector('.btn-add-experience').addEventListener('click', function() {
        const form = document.getElementById('experienceForm');

        form.reset();

        form.action =
            "{{ route('lms.mahasiswa.landing-page.experience.store') }}";

        document.getElementById('experienceMethod').innerHTML = '';

        document.getElementById('experienceModalTitle').innerText =
            'Tambah Pengalaman Kerja';

        document.getElementById('is_visible').checked = true;

        toggleEndDate();
    });

    function toggleEndDate() {
        const isCurrent = document.getElementById('is_current').checked;
        const endDate = document.getElementById('end_date');

        endDate.disabled = isCurrent;

        if (isCurrent) {
            endDate.value = '';
        }
    }

    document.getElementById('is_current').addEventListener('change', toggleEndDate);
</script>

@endsection