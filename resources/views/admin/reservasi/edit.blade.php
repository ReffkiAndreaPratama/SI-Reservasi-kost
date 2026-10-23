@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-3">Ubah Status Reservasi</h3>

    <form action="{{ route('admin.reservasi.update', $reservasi->id) }}" method="POST" class="card p-4 shadow-sm border-0">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="menunggu" {{ $reservasi->status=='menunggu'?'selected':'' }}>Menunggu</option>
                <option value="diterima" {{ $reservasi->status=='diterima'?'selected':'' }}>Diterima</option>
                <option value="ditolak" {{ $reservasi->status=='ditolak'?'selected':'' }}>Ditolak</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
