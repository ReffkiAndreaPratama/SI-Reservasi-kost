@extends('layouts.app')

@section('title', 'Edit Kamar')

@section('content')
<div class="container mt-4">
  <h2>Edit Kamar</h2>

  <form action="{{ route('kamar.update', $kamar->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label>Nama Kamar</label>
      <input type="text" name="nama_kamar" class="form-control" value="{{ $kamar->nama_kamar }}" required>
    </div>

    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control" required>{{ $kamar->deskripsi }}</textarea>
    </div>

    <div class="mb-3">
      <label>Harga</label>
      <input type="number" name="harga" class="form-control" value="{{ $kamar->harga }}" required>
    </div>

    <div class="mb-3">
      <label>Status</label>
      <select name="status" class="form-select">
        <option value="tersedia" {{ $kamar->status=='tersedia'?'selected':'' }}>Tersedia</option>
        <option value="terisi" {{ $kamar->status=='terisi'?'selected':'' }}>Terisi</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Foto Baru (opsional)</label>
      <input type="file" name="foto" class="form-control">
      @if($kamar->foto)
        <p class="mt-2"><img src="{{ asset('storage/'.$kamar->foto) }}" width="150" class="rounded"></p>
      @endif
    </div>

    <button type="submit" class="btn btn-primary">Perbarui</button>
  </form>
</div>
@endsection
