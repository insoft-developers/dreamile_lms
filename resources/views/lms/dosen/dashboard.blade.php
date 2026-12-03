@extends('crm.master')

@section('content')
    <main class="app-wrapper">
        <div class="container-fluid">
            <h3>Dashboard Dosen</h3>

            <p>
                Selamat datang,
                {{ Auth::guard('teacher')->user()->name }}
            </p>
        </div>
    </main>
@endsection