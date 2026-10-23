@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-3">Daftar Reservasi</h3>

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Kamar</th>
                <th>Tanggal Mulai</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservasis as $r)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $r->user->name }}</td>
                    <td>{{ $r->kamar->nama }}</td>
                    <td>{{ $r->tanggal_mulai }}</td>
                    <td>
                        <span class="badge 
                            @if($r->status=='menunggu') bg-warning 
                            @elseif($r->status=='diterima') bg-success 
                            @else bg-danger @endif">
                            {{ ucfirst($r->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.reservasi.edit', $r->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.reservasi.destroy', $r->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada reservasi</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
