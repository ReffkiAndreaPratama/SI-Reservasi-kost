@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')
<div class="container mt-4">
  <h2>Tambah Kamar Baru</h2>

  <form action="{{ route('kamar.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
      <label>Nama Kamar</label>
      <input type="text" name="nama_kamar" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
      <label>Harga</label>
      <input type="number" name="harga" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Status</label>
      <select name="status" class="form-select">
        <option value="tersedia">Tersedia</option>
        <option value="terisi">Terisi</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Foto Kamar</label>
      <input type="file" name="foto" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
  </form>
</div>
@endsection
