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
                        <h4 class="student-page-title">Keahlian</h4>
                        <p class="student-page-subtitle mb-0">
                            Tampilkan kemampuan dan keahlian profesional yang Anda miliki.
                        </p>
                    </div>

                    <div class="d-flex align-items-center flex-wrap" style="gap:8px;">
                        <a href="{{ route('lms.mahasiswa.landing-page.index') }}"
                            class="btn btn-light btn-back-skill">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>

                        <button type="button"
                            class="btn btn-primary btn-add-skill"
                            data-toggle="modal"
                            data-target="#skillModal">
                            <i class="fas fa-plus mr-1"></i> Tambah Keahlian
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

                {{-- DAFTAR KEAHLIAN --}}
                @forelse($skills as $skill)

                <div class="skill-item">

                    <div class="skill-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>

                    <div class="skill-info">

                        <div class="d-flex justify-content-between align-items-center flex-wrap">

                            <div>
                                <h5>{{ $skill->skill_name }}</h5>

                                @if($skill->proficiency)
                                <span class="skill-proficiency">
                                    {{ $skill->proficiency }}
                                </span>
                                @endif
                            </div>

                            <div class="skill-actions">

                                <span class="visibility-label {{ $skill->is_visible ? 'visible' : 'hidden' }}">
                                    {{ $skill->is_visible ? 'Publik' : 'Privat' }}
                                </span>

                                <button type="button"
                                    class="btn btn-sm btn-light"
                                    onclick="editSkill({{ $skill->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form method="POST"
                                    action="{{ route('lms.mahasiswa.landing-page.skill.delete', $skill->id) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus keahlian ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-sm btn-light text-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

                @empty

                <div class="skill-empty">
                    <div class="empty-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>

                    <h5>Belum Ada Keahlian</h5>

                    <p>
                        Tambahkan keahlian yang Anda kuasai untuk melengkapi
                        profil profesional Anda.
                    </p>
                </div>

                @endforelse

            </div>
        </div>
    </div>
</div>


{{-- MODAL TAMBAH / EDIT --}}
<div class="modal fade" id="skillModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <form method="POST" id="skillForm"
                action="{{ route('lms.mahasiswa.landing-page.skill.store') }}">

                @csrf

                <div id="skillMethod"></div>

                <div class="modal-header">
                    <h5 class="modal-title" id="skillModalTitle">
                        Tambah Keahlian
                    </h5>

                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama Keahlian <span class="text-danger">*</span></label>

                        <input type="text"
                            name="skill_name"
                            id="skill_name"
                            class="form-control"
                            required
                            maxlength="255"
                            placeholder="Contoh: Web Development">
                    </div>

                    <div class="form-group">
                        <label>Tingkat Penguasaan</label><br>

                        <select name="proficiency"
                            id="proficiency"
                            class="form-control">

                            <option value="">Pilih Tingkat Penguasaan</option>
                            <option value="Pemula">Pemula</option>
                            <option value="Menengah">Menengah</option>
                            <option value="Mahir">Mahir</option>
                            <option value="Ahli">Ahli</option>

                        </select>
                    </div>
                    <br>
                    <br>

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
                        Simpan Keahlian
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

    .skill-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 17px 0;
        border-bottom: 1px solid #edf0f5;
    }

    .skill-icon {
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

    .skill-info {
        flex: 1;
        min-width: 0;
    }

    .skill-info h5 {
        font-size: 14px;
        font-weight: 700;
        color: #263248;
        margin-bottom: 5px;
    }

    .skill-proficiency {
        display: inline-block;
        font-size: 11px;
        color: #68758b;
        background: #f2f4f8;
        padding: 4px 9px;
        border-radius: 20px;
    }

    .skill-actions {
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

    .skill-empty {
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

    .skill-empty h5 {
        font-size: 15px;
        font-weight: 700;
        color: #263248;
    }

    .skill-empty p {
        font-size: 12px;
        color: #8490a3;
    }

    .btn-add-skill,
    .btn-back-skill {
        font-size: 12px;
        border-radius: 7px;
        padding: 9px 14px;
    }

    .btn-back-skill {
        border: 1px solid #e4e8ef;
        color: #526078;
        background: #fff;
    }

    .btn-back-skill:hover {
        background: #f5f6fa;
        color: #4055b5;
    }

    #skillModal .modal-title {
        font-size: 16px;
        font-weight: 700;
        color: #263248;
    }

    #skillModal label {
        font-size: 12px;
        font-weight: 600;
        color: #455168;
    }

    #skillModal .form-control {
        font-size: 13px;
        border-radius: 7px;
        border-color: #e4e8ef;
    }

    #skillModal .form-control::placeholder {
        font-size: 12px;
        color: #a0a8b5;
    }

    @media (max-width: 575px) {
        .skill-item {
            gap: 10px;
        }

        .skill-actions {
            margin-top: 10px;
        }

        .btn-add-skill {
            margin-top: 15px;
        }
    }
</style>


<script>
    const skillData = @json($skills->keyBy('id'));

    function editSkill(id) {
        const data = skillData[id];

        if (!data) return;

        const form = document.getElementById('skillForm');

        document.getElementById('skillModalTitle').innerText =
            'Edit Keahlian';

        form.action =
            "{{ url('lms/mahasiswa/landing-page/keahlian') }}/" + id;

        document.getElementById('skillMethod').innerHTML =
            '@method("PUT")';

        document.getElementById('skill_name').value =
            data.skill_name || '';

        document.getElementById('proficiency').value =
            data.proficiency || '';

        document.getElementById('is_visible').checked =
            Boolean(data.is_visible);

        $('#skillModal').modal('show');
    }

    document.querySelector('.btn-add-skill').addEventListener('click', function() {
        const form = document.getElementById('skillForm');

        form.reset();

        form.action =
            "{{ route('lms.mahasiswa.landing-page.skill.store') }}";

        document.getElementById('skillMethod').innerHTML = '';

        document.getElementById('skillModalTitle').innerText =
            'Tambah Keahlian';

        document.getElementById('is_visible').checked = true;
    });
</script>

@endsection