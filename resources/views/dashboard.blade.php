@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- WELCOME HEADER --}}
    <div class="mb-12">
        <p class="text-blue-500 font-black uppercase tracking-[0.5em] text-[10px] mb-2">System Core</p>
        <h1 class="text-5xl font-black italic tracking-tighter uppercase leading-none">Welcome back,<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-600">Rasya Aditya.</span></h1>
    </div>

    {{-- STATS GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
        <div class="glass p-8 rounded-[2.5rem] border-l-4 border-blue-500 shadow-2xl">
            <p class="text-[9px] font-black uppercase tracking-widest text-gray-500 mb-2">Total Collection</p>
            <h3 class="text-4xl font-black italic">{{ $total_buku }}</h3>
            <p class="text-[8px] text-gray-600 mt-2 font-bold uppercase tracking-tight italic">Items in Library</p>
        </div>
        
        <div class="glass p-8 rounded-[2.5rem] border-l-4 border-purple-500">
            <p class="text-[9px] font-black uppercase tracking-widest text-gray-500 mb-2">Active Members</p>
            <h3 class="text-4xl font-black italic">{{ $total_member }}</h3>
            <p class="text-[8px] text-gray-600 mt-2 font-bold uppercase tracking-tight italic">Verified Personnel</p>
        </div>

        <div class="glass p-8 rounded-[2.5rem] border-l-4 border-orange-500">
            <p class="text-[9px] font-black uppercase tracking-widest text-gray-500 mb-2">Borrowed Books</p>
            <h3 class="text-4xl font-black italic">{{ $sedang_dipinjam }}</h3>
            <p class="text-[8px] text-gray-600 mt-2 font-bold uppercase tracking-tight italic">Currently Outstanding</p>
        </div>

        <div class="glass p-8 rounded-[2.5rem] border-l-4 border-emerald-500">
            <p class="text-[9px] font-black uppercase tracking-widest text-gray-500 mb-2">Total Activity</p>
            <h3 class="text-4xl font-black italic">{{ $total_transaksi }}</h3>
            <p class="text-[8px] text-gray-600 mt-2 font-bold uppercase tracking-tight italic">Lifetime Transactions</p>
        </div>
    </div>

    {{-- RECENT ACTIVITY --}}
    <div class="glass rounded-[3rem] p-10 border border-gray-800">
        <div class="flex justify-between items-center mb-8">
            <h4 class="text-sm font-black uppercase tracking-[0.3em] text-gray-400 italic">Latest System Log</h4>
            <a href="{{ route('laporan.index') }}" class="text-[9px] font-black uppercase text-blue-500 hover:underline">View All Sirkulasi</a>
        </div>
        
        <div class="space-y-4">
            @forelse($recent_peminjaman as $rp)
                <div class="flex items-center justify-between p-5 bg-gray-950/40 rounded-2xl border border-gray-800/50 hover:border-blue-500/30 transition-all">
                    <div class="flex items-center gap-4">
                        <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                        <div>
                            <p class="text-[11px] font-black uppercase text-gray-200 tracking-tight">{{ $rp->user->name }}</p>
                            <p class="text-[9px] text-gray-600 font-bold uppercase italic">Meminjam: {{ $rp->buku->judul }}</p>
                        </div>
                    </div>
                    <span class="text-[8px] font-black text-gray-700 uppercase tracking-widest">{{ $rp->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-center text-gray-700 font-black uppercase text-[10px] py-10">No recent activity detected.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection