<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    // Tampilkan semua kamar (hanya admin)
    public function index()
    {
        $kamars = Kamar::latest()->get();
        return view('kamar.index', compact('kamars'));
    }

    // Halaman landing untuk user (hanya kamar tersedia)
    public function landing()
    {
        $kamars = Kamar::where('status', 'tersedia')->get();
        return view('landing', compact('kamars'));
    }

    // Form tambah kamar (hanya admin)
    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya admin yang bisa menambah kamar.');
        }

        return view('kamar.create');
    }

    // Simpan data kamar baru
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'nama_kamar' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric',
            'status' => 'nullable|in:tersedia,terisi',
            'foto' => 'nullable|image|max:2048',
        ]);

        $fotoPath = $request->file('foto') ? $request->file('foto')->store('foto_kamar', 'public') : null;

        Kamar::create([
            'nama_kamar' => $request->nama_kamar,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'status' => $request->status ?? 'tersedia',
            'foto' => $fotoPath,
        ]);

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    // Tampilkan detail kamar
    public function show(Kamar $kamar)
    {
        return view('kamar.show', compact('kamar'));
    }

    // Form edit kamar (hanya admin)
    public function edit(Kamar $kamar)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('kamar.edit', compact('kamar'));
    }

    // Update data kamar
    public function update(Request $request, Kamar $kamar)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'nama_kamar' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric',
            'status' => 'required|in:tersedia,terisi',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nama_kamar', 'deskripsi', 'harga', 'status']);

        if ($request->hasFile('foto')) {
            if ($kamar->foto) {
                Storage::disk('public')->delete($kamar->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_kamar', 'public');
        }

        $kamar->update($data);

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    // Hapus kamar (hanya admin)
    public function destroy(Kamar $kamar)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($kamar->foto) {
            Storage::disk('public')->delete($kamar->foto);
        }

        $kamar->delete();

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil dihapus.');
    }
}
