<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_buku'    => Buku::sum('stok'),
            'total_member'  => User::where('role', 'peminjam')->count(),
            'sedang_dipinjam' => Peminjaman::where('status', 'dipinjam')->count(),
            'total_transaksi' => Peminjaman::count(),
            'recent_peminjaman' => Peminjaman::with(['user', 'buku'])->latest()->take(5)->get()
        ];

        return view('dashboard', $data);
    }
}