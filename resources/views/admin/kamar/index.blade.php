@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Daftar Kamar Kost</h3>
        <a href="{{ route('admin.kamar.create') }}" class="btn btn-primary">+ Tambah Kamar</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Kamar</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kamars as $index => $kamar)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $kamar->nama_kamar }}</td>
                            <td>{{ Str::limit($kamar->deskripsi, 50) }}</td>
                            <td>Rp {{ number_format($kamar->harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $kamar->status === 'tersedia' ? 'success' : 'danger' }}">
                                    {{ ucfirst($kamar->status) }}
                                </span>
                            </td>
                            <td>
                                @if ($kamar->foto)
                                    <img src="{{ asset('storage/' . $kamar->foto) }}" alt="Foto" width="80" class="rounded">
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.kamar.edit', $kamar->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.kamar.destroy', $kamar->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-muted">Belum ada data kamar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
