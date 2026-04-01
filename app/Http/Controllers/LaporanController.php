<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Tampilkan halaman laporan sirkulasi buku.
     */
    public function index()
    {
        // Mengambil semua data peminjaman beserta data user dan buku
        $laporans = Peminjaman::with(['user', 'buku'])->latest()->get();
        
        return view('laporan.index', compact('laporans'));
    }

    /**
     * Fitur Export (Opsional jika kamu butuh nanti)
     */
    public function export()
    {
        // Logika export PDF/Excel bisa ditaruh di sini
        return back()->with('info', 'Fitur cetak sedang dalam pengembangan.');
    }
}