@extends('crm.master')

@section('content')
<style>
.lms-content{margin-left:235px;width:calc(100% - 235px);padding:90px 35px 40px;min-height:calc(100vh - 180px);box-sizing:border-box;position:relative}
@media(max-width:991px){.lms-content{margin-left:0;width:100%;padding:90px 20px 30px}}
@media(max-width:576px){.lms-content{padding:85px 12px 25px}}
</style>

<div class="lms-content">
    <div class="mb-4">
        <a href="{{ route('online-meetings.index', $kelas->id) }}"
           class="text-decoration-none small">
            <i class="ri-arrow-left-line"></i> Kembali ke Pertemuan
        </a>
        <h3 class="fw-bold mt-2 mb-1">Edit Pertemuan Online</h3>
        <p class="text-muted mb-0">
            Kelas: {{ $kelas->name }}
        </p>
    </div>

    <form method="POST"
          action="{{ route('online-meetings.update', [$kelas->id, $meeting->id]) }}">
        @csrf
        @method('PUT')
        @include('lms.dosen.online-meetings._form')
    </form>
</div>
@endsection
