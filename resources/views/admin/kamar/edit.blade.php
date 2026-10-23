@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Edit Data Kamar</h3>
        <a href="{{ route('admin.kamar.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.kamar.update', $kamar->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kamar</label>
                    <input type="text" name="nama_kamar" class="form-control" value="{{ $kamar->nama_kamar }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="form-control" required>{{ $kamar->deskripsi }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="{{ $kamar->harga }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="tersedia" {{ $kamar->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="terisi" {{ $kamar->status == 'terisi' ? 'selected' : '' }}>Terisi</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Foto Kamar</label><br>
                    @if($kamar->foto)
                        <img src="{{ asset('storage/' . $kamar->foto) }}" alt="Foto Kamar" class="img-thumbnail mb-2" width="180">
                    @endif
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>

                <button type="submit" class="btn btn-primary mt-3">Perbarui</button>
            </form>
        </div>
    </div>
</div>
@endsection
