@extends('layouts.app')

@section('title', 'Laporan Sirkulasi - Rasya.Lib')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <div class="flex justify-between items-end mb-12">
        <div>
            <p class="text-green-500 font-black uppercase tracking-[0.5em] text-[10px] mb-2">Final Report</p>
            <h1 class="text-5xl font-black italic tracking-tighter uppercase text-white">Sirkulasi.</h1>
        </div>
        <button onclick="window.print()" class="bg-white text-black hover:bg-gray-200 px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl transition-all">
            Print PDF
        </button>
    </div>

    <div class="bg-[#161b2c] border border-gray-800 rounded-[2.5rem] overflow-hidden shadow-2xl">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-950/50 text-[10px] font-black uppercase tracking-widest text-gray-500 border-b border-gray-800">
                    <th class="p-8">Peminjam</th>
                    <th class="p-8">Koleksi Buku</th>
                    <th class="p-8 text-center">Status</th>
                    <th class="p-8 text-right">Tanggal Transaksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @forelse($laporans as $l)
                <tr class="hover:bg-green-500/5 transition-all">
                    <td class="p-8">
                        <p class="font-bold text-gray-200 uppercase tracking-tighter">{{ $l->user->name }}</p>
                        <p class="text-[9px] text-gray-600 font-black italic">UID: #USR-{{ $l->user->id }}</p>
                    </td>
                    <td class="p-8">
                        <p class="text-sm font-black italic text-blue-400 uppercase tracking-tighter">{{ $l->buku->judul }}</p>
                        <p class="text-[9px] text-gray-600 font-black uppercase">{{ $l->buku->kategori }}</p>
                    </td>
                    <td class="p-8 text-center">
                        @if($l->status == 'dipinjam')
                            <span class="bg-yellow-500/10 text-yellow-500 px-4 py-2 rounded-xl text-[8px] font-black uppercase border border-yellow-500/20">Outstanding</span>
                        @else
                            <span class="bg-green-500/10 text-green-500 px-4 py-2 rounded-xl text-[8px] font-black uppercase border border-green-500/20">Returned</span>
                        @endif
                    </td>
                    <td class="p-8 text-right">
                        <p class="text-[10px] font-black text-gray-400 uppercase">{{ $l->tanggal_pinjam }}</p>
                        <p class="text-[9px] text-gray-700 font-black uppercase">Until: {{ $l->tanggal_kembali ?? '-' }}</p>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-20 text-center text-gray-600 font-black uppercase tracking-widest italic">No transaction records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection