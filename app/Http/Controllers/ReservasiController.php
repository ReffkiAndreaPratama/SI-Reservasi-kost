<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    public function index()
    {
        if (Auth::user()->role == 'admin') {
            $reservasis = Reservasi::with(['user', 'kamar'])->latest()->get();
        } else {
            $reservasis = Reservasi::where('user_id', Auth::id())->with('kamar')->latest()->get();
        }

        return view('reservasi.index', compact('reservasis'));
    }

    public function create()
    {
        $kamars = Kamar::where('status', 'tersedia')->get();
        return view('reservasi.create', compact('kamars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        Reservasi::create([
            'user_id' => Auth::id(),
            'kamar_id' => $request->kamar_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status' => 'pending',
        ]);

        return redirect()->route('reservasi.index')->with('success', 'Reservasi berhasil dibuat. Tunggu konfirmasi admin.');
    }

    public function update(Request $request, Reservasi $reservasi)
    {
        $request->validate(['status' => 'required|in:pending,disetujui,ditolak']);

        $reservasi->update(['status' => $request->status]);

        // Jika disetujui, ubah status kamar menjadi "terisi"
        if ($request->status === 'disetujui') {
            $reservasi->kamar->update(['status' => 'terisi']);
        }

        return back()->with('success', 'Status reservasi berhasil diperbarui.');
    }

    public function destroy(Reservasi $reservasi)
    {
        $reservasi->delete();
        return back()->with('success', 'Reservasi berhasil dihapus.');
    }
}
