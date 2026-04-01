<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'user_id' => 'required|exists:users,id'
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok < 1) {
            return redirect()->back()->with('error', 'Stok buku ini sudah habis!');
        }

        Peminjaman::create([
            'user_id' => $request->user_id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now(),
            'status' => 'dipinjam'
        ]);

        $buku->decrement('stok');

        return redirect()->route('laporan.index')->with('success', 'Buku berhasil dipinjam!');
    }

    public function kembali($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->status == 'kembali') return redirect()->back();

        $peminjaman->update([
            'tanggal_kembali' => now(),
            'status' => 'kembali'
        ]);

        $peminjaman->buku->increment('stok');
        return redirect()->back()->with('success', 'Buku telah dikembalikan!');
    }
}