@extends('layouts.app')

@section('title', 'Daftar Reservasi')

@section('content')
<div class="container">
  <h2 class="mb-3">Daftar Reservasi</h2>

  @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Kamar</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($reservasis as $reservasi)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $reservasi->kamar->nama_kamar }}</td>
        <td>{{ $reservasi->tanggal_mulai }} - {{ $reservasi->tanggal_selesai }}</td>
        <td>
          @if($reservasi->status == 'pending')
            <span class="badge bg-warning">Pending</span>
          @elseif($reservasi->status == 'disetujui')
            <span class="badge bg-success">Disetujui</span>
          @else
            <span class="badge bg-danger">Ditolak</span>
          @endif
        </td>
        <td>
          @if(Auth::user()->role == 'admin')
            <form action="{{ route('reservasi.update', $reservasi) }}" method="POST" class="d-inline">
              @csrf
              @method('PUT')
              <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                <option {{ $reservasi->status=='pending'?'selected':'' }}>pending</option>
                <option {{ $reservasi->status=='disetujui'?'selected':'' }}>disetujui</option>
                <option {{ $reservasi->status=='ditolak'?'selected':'' }}>ditolak</option>
              </select>
            </form>
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
