@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')
<div class="container mt-4">
  <h2 class="mb-3">Daftar Kamar Kost</h2>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if(Auth::user()->role == 'admin')
    <a href="{{ route('kamar.create') }}" class="btn btn-primary mb-3">+ Tambah Kamar</a>
  @endif

  {{-- Tampilan Kartu Kamar --}}
  <div class="row">
    @foreach($kamars as $kamar)
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          @if($kamar->foto)
            <img src="{{ asset('storage/'.$kamar->foto) }}" class="card-img-top" alt="Foto Kamar">
          @endif
          <div class="card-body">
            <h5 class="card-title">{{ $kamar->nama_kamar }}</h5>
            <p class="text-muted mb-1">{{ $kamar->deskripsi }}</p>
            <p><strong>Rp{{ number_format($kamar->harga, 0, ',', '.') }}</strong></p>
            <p>Status:
              <span class="badge {{ $kamar->status == 'tersedia' ? 'bg-success' : 'bg-danger' }}">
                {{ ucfirst($kamar->status) }}
              </span>
            </p>

            @if(Auth::user()->role == 'admin')
              <a href="{{ route('kamar.edit', $kamar->id) }}" class="btn btn-warning btn-sm">Edit</a>
              <form action="{{ route('kamar.destroy', $kamar->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus kamar ini?')">
                  Hapus
                </button>
              </form>
            @endif
          </div>
        </div>
      </div>
    @endforeach
  </div>

  {{-- Tampilan Tabel (opsional untuk admin) --}}
  @if(Auth::user()->role == 'admin')
    <hr class="my-5">
    <h4>Daftar Kamar (Tabel)</h4>
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Kamar</th>
          <th>Harga</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($kamars as $kamar)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $kamar->nama_kamar }}</td>
          <td>Rp{{ number_format($kamar->harga, 0, ',', '.') }}</td>
          <td>
            <span class="badge {{ $kamar->status == 'tersedia' ? 'bg-success' : 'bg-danger' }}">
              {{ ucfirst($kamar->status) }}
            </span>
          </td>
          <td>
            <a href="{{ route('kamar.edit', $kamar) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('kamar.destroy', $kamar) }}" method="POST" class="d-inline">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus kamar ini?')">
                Hapus
              </button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection
