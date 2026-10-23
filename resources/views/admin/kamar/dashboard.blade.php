@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Dashboard Admin</h2>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-muted">Total Kamar</h5>
                    <h2 class="fw-bold">{{ $totalKamar }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-muted">Kamar Tersedia</h5>
                    <h2 class="fw-bold text-success">{{ $tersedia }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-muted">Kamar Terisi</h5>
                    <h2 class="fw-bold text-danger">{{ $terisi }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-muted">Total Pengguna</h5>
                    <h2 class="fw-bold text-primary">{{ $totalUser }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <a href="{{ route('admin.kamar.index') }}" class="btn btn-primary">Kelola Kamar</a>
    </div>
</div>
@endsection
