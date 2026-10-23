<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kamar;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKamar = Kamar::count();
        $tersedia = Kamar::where('status', 'tersedia')->count();
        $terisi = Kamar::where('status', 'terisi')->count();
        $totalUser = User::where('role', 'user')->count();

        return view('admin.dashboard', compact('totalKamar', 'tersedia', 'terisi', 'totalUser'));
    }
}
