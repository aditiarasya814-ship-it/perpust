@extends('layouts.app')

@section('title', 'Katalog Buku - Rasya.Lib')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    {{-- HEADER --}}
    <div class="flex justify-between items-end mb-12 text-white">
        <div>
            <p class="text-blue-500 font-black uppercase tracking-[0.5em] text-[10px] mb-2">System Database</p>
            <h1 class="text-5xl font-black italic tracking-tighter uppercase">Collections.</h1>
        </div>
        @if(auth()->user()->role == 'admin')
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-500 px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-600/20 transition-all border-b-4 border-blue-800 active:border-b-0 active:translate-y-1">
            + Tambah Koleksi
        </button>
        @endif
    </div>

    {{-- GRID BUKU --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($bukus as $b)
        <div class="bg-[#161b2c] border border-gray-800 p-8 rounded-[2.5rem] hover:border-blue-500/50 transition-all group shadow-2xl relative overflow-hidden">
            <div class="relative">
                <div class="flex justify-between items-start">
                    <span class="bg-blue-500/10 text-blue-500 px-3 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest border border-blue-500/20">{{ $b->kategori }}</span>
                    <span class="text-[9px] font-black text-gray-600 uppercase italic">#B-{{ str_pad($b->id, 3, '0', STR_PAD_LEFT) }}</span>
                </div>

                <h3 class="text-2xl font-black italic uppercase mt-4 mb-2 leading-none tracking-tighter text-gray-100 group-hover:text-blue-400 transition-colors uppercase">{{ $b->judul }}</h3>
                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-6 italic">{{ $b->penulis }}</p>

                <div class="bg-gray-950/50 p-4 rounded-2xl border border-gray-800/50 mb-8">
                    <p class="text-sm font-black {{ $b->stok > 0 ? 'text-green-500' : 'text-red-500' }}">
                        {{ $b->stok > 0 ? $b->stok . ' UNITS READY' : 'OUT OF STOCK' }}
                    </p>
                </div>

                <div class="flex flex-col gap-2">
                    <form action="{{ route('peminjaman.store') }}" method="POST" class="w-full">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $b->id }}">
                        
                        @if(auth()->user()->role == 'admin')
                            {{-- ADMIN TETAP BISA PILIH MEMBER --}}
                            <select name="user_id" class="w-full mb-3 bg-gray-950 border border-gray-800 rounded-xl px-4 py-3 text-[10px] font-black focus:border-blue-500 outline-none text-white uppercase" required>
                                <option value="" disabled selected>Select Member</option>
                                @foreach(\App\Models\User::where('role', 'peminjam')->get() as $m)
                                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="w-full bg-blue-600 py-4 rounded-xl text-[9px] font-black uppercase text-white shadow-lg shadow-blue-600/20 {{ $b->stok < 1 ? 'opacity-30' : '' }}" {{ $b->stok < 1 ? 'disabled' : '' }}>Assign to Member</button>
                        @else
                            {{-- PEMINJAM: PINJAM ATAS NAMA SENDIRI --}}
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                            <button type="submit" class="w-full bg-green-600 py-4 rounded-xl text-[9px] font-black uppercase text-white shadow-lg shadow-green-600/20 {{ $b->stok < 1 ? 'opacity-30' : '' }}" {{ $b->stok < 1 ? 'disabled' : '' }}>Borrow Now</button>
                        @endif
                    </form>

                    @if(auth()->user()->role == 'admin')
                    <form action="{{ route('buku.destroy', $b->id) }}" method="POST" class="mt-4 text-center">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Hapus record ini?')" class="text-[8px] font-black text-gray-700 uppercase hover:text-red-500 transition-colors tracking-[0.2em]">[ Destroy Record ]</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-20 border-2 border-dashed border-gray-800 rounded-[3rem] text-gray-600 font-black uppercase text-xs italic">No Collections Found.</div>
        @endforelse
    </div>
</div>

{{-- MODAL TAMBAH (ADMIN ONLY) --}}
@if(auth()->user()->role == 'admin')
<div id="modalTambah" class="fixed inset-0 bg-black/90 backdrop-blur-md z-50 flex items-center justify-center hidden p-4">
    <div class="bg-[#161b2c] border border-gray-800 w-full max-w-lg rounded-[2.5rem] p-10 shadow-2xl text-white">
        <h2 class="text-3xl font-black italic uppercase mb-8 tracking-tighter">Add New Item.</h2>
        <form action="{{ route('buku.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="text" name="judul" placeholder="TITLE" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-6 py-4 text-[10px] font-black focus:border-blue-500 outline-none text-white uppercase" required>
            <select name="kategori" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-6 py-4 text-[10px] font-black focus:border-blue-500 outline-none text-white uppercase" required>
                <option value="Novel">Novel</option><option value="Pelajaran">Pelajaran</option><option value="Komik">Komik</option>
            </select>
            <div class="grid grid-cols-2 gap-4">
                <input type="text" name="penulis" placeholder="WRITER" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-6 py-4 text-[10px] font-black focus:border-blue-500 outline-none text-white uppercase" required>
                <input type="text" name="penerbit" placeholder="PUBLISHER" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-6 py-4 text-[10px] font-black focus:border-blue-500 outline-none text-white uppercase" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <input type="number" name="tahun_terbit" placeholder="YEAR" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-6 py-4 text-[10px] font-black focus:border-blue-500 outline-none text-white" required>
                <input type="number" name="stok" placeholder="STOCK" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-6 py-4 text-[10px] font-black focus:border-blue-500 outline-none text-white" required>
            </div>
            <div class="flex gap-4 pt-6">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="flex-1 py-4 text-[10px] font-black uppercase text-gray-500 tracking-widest">Abort</button>
                <button type="submit" class="flex-[2] bg-blue-600 py-4 rounded-xl text-[10px] font-black uppercase shadow-lg shadow-blue-600/20 hover:bg-blue-500 text-white">Confirm Data</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection