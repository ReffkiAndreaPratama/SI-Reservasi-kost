@extends('layouts.app')

@section('title', 'Reservasi Baru')

@section('content')
<div class="container">
  <h2>Reservasi Kamar</h2>

  <form action="{{ route('reservasi.store') }}" method="POST">
    @csrf

    <div class="mb-3">
      <label for="kamar" class="form-label">Pilih Kamar</label>
      <select name="kamar_id" class="form-select" required>
        <option value="">-- Pilih Kamar --</option>
        @foreach($kamars as $kamar)
          <option value="{{ $kamar->id }}">{{ $kamar->nama_kamar }} - Rp{{ number_format($kamar->harga,0,',','.') }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Mulai</label>
      <input type="date" name="tanggal_mulai" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Selesai</label>
      <input type="date" name="tanggal_selesai" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Reservasi Sekarang</button>
  </form>
</div>
@endsection
