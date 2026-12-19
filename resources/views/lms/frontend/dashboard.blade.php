
@extends('lms.frontend.master')

@section('mcontent')

<div class="container py-5">
    <h3>Dashboard Mahasiswa</h3>

    <p>
        Selamat datang,
        <strong>{{ $student->display_name }}</strong>
    </p>

    <form method="POST" action="{{ route('lms.mahasiswa.logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">
            Logout
        </button>
    </form>
</div>

@endsection
