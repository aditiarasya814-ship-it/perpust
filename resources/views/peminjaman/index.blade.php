<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sirkulasi - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0f1a] text-white p-6 md:p-10 antialiased">
    <div class="container mx-auto max-w-6xl">
        
        {{-- HEADER --}}
        <div class="flex justify-between items-end mb-12">
            <div>
                <p class="text-green-500 font-black uppercase tracking-[0.5em] text-[10px] mb-2">Inventory Management</p>
                <h1 class="text-5xl font-black italic tracking-tighter uppercase">Sirkulasi Buku.</h1>
            </div>
            <a href="{{ route('peminjaman.create') }}" class="bg-green-600 hover:bg-green-500 px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-green-600/20 transition-all border-b-4 border-green-800 active:border-b-0 active:translate-y-1">
                + Pinjam Baru
            </a>
        </div>

        {{-- TABLE TRANSAKSI --}}
        <div class="bg-[#161b2c] border border-gray-800 rounded-[3rem] overflow-hidden shadow-2xl">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-900/50 text-gray-500 text-[10px] font-black uppercase tracking-[0.2em] border-b border-gray-800">
                        <th class="p-8">Identitas Member</th>
                        <th class="p-8">Detail Koleksi</th>
                        <th class="p-8">Timeline</th>
                        <th class="p-8 text-center">Status & Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($peminjamans as $p)
                    <tr class="hover:bg-green-500/5 transition-all group">
                        <td class="p-8">
                            <p class="font-bold text-gray-200">{{ $p->user->name }}</p>
                            <p class="text-[9px] text-gray-500 font-black uppercase">{{ $p->user->email }}</p>
                        </td>
                        <td class="p-8">
                            <p class="text-sm font-black text-green-400 italic tracking-tight">{{ $p->buku->judul }}</p>
                        </td>
                        <td class="p-8">
                            <div class="flex flex-col gap-1">
                                <span class="text-[10px] text-gray-500 uppercase font-black">Out: {{ $p->tanggal_pinjam }}</span>
                                <span class="text-[10px] {{ $p->tanggal_kembali ? 'text-green-500' : 'text-gray-700' }} uppercase font-black italic">
                                    In: {{ $p->tanggal_kembali ?? 'WAITING...' }}
                                </span>
                            </div>
                        </td>
                        <td class="p-8 text-center">
                            @if($p->status == 'dipinjam')
                                <form action="{{ route('peminjaman.kembali', $p->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <button type="submit" class="bg-yellow-500/10 hover:bg-yellow-500 text-yellow-500 hover:text-black px-6 py-3 rounded-xl text-[9px] font-black uppercase tracking-widest border border-yellow-500/20 transition-all">
                                        Kembalikan
                                    </button>
                                </form>
                            @else
                                <span class="bg-green-500/10 text-green-500 px-6 py-3 rounded-xl text-[9px] font-black uppercase border border-green-500/20 opacity-50 cursor-default">
                                    ✓ Completed
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- FOOTER --}}
        <div class="mt-10 flex justify-between items-center text-[9px] font-black uppercase tracking-widest text-gray-700">
            <p>Authorized Access Only</p>
            <p>V2.1-SRKLS</p>
        </div>
    </div>
</body>
</html>