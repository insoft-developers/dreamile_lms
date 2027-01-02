
@extends('crm.master')

@section('content')
<main class="app-wrapper">
    <div class="container-fluid">

        <div class="main-breadcrumb d-flex align-items-center my-3 position-relative">
            <h2 class="breadcrumb-title mb-0 flex-grow-1 fs-14">Teacher Management</h2>

            <div class="flex-shrink-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-end mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Teacher</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Teacher Data</h5>

                        <button type="button" class="btn btn-primary"
                            onclick="addData()">
                            <i class="ri-add-line me-1"></i>
                            Add Teacher
                        </button>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table width="100%" id="list-table"
                                class="table table-nowrap table-striped table-bordered">

                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th class="text-center">No</th>
                                        <th class="text-center">Action</th>
                                        <th>Photo</th>
                                        <th>Name</th>
                                        <th>Jumlah Kelas</th>
                                        <th>NIP</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Specialization</th>
                                        <th>Education</th>
                                        <th>Status</th>
                                        <th>Updated At</th>
                                    </tr>
                                </thead>

                                <tbody></tbody>

                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</main>

@include('lms.teacher.modal')

@endsection

@push('scripts')
    @include('lms.teacher.js')
@endpush
