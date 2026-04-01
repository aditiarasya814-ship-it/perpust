<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0f1a] text-white p-6 md:p-12 antialiased font-sans min-h-screen flex items-center">

    <div class="container mx-auto max-w-6xl">
        {{-- TOMBOL KEMBALI --}}
        <div class="mb-8">
            <a href="{{ route('buku.index') }}" class="inline-flex items-center gap-3 text-gray-500 hover:text-blue-500 transition-all text-[10px] font-black uppercase tracking-widest group">
                <span class="w-8 h-8 rounded-full bg-gray-900 border border-gray-800 flex items-center justify-center group-hover:border-blue-500 group-hover:bg-blue-500/10 transition-all">
                    &larr;
                </span>
                Back to Catalog
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            {{-- KOLOM KIRI: INFO BUKU LENGKAP --}}
            <div class="lg:col-span-7 bg-[#161b2c] border border-gray-800 rounded-[3rem] p-10 shadow-2xl relative overflow-hidden">
                {{-- Glow Effect --}}
                <div class="absolute -top-20 -right-20 w-64 h-64 bg-blue-600/10 blur-[100px]"></div>

                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-6">
                        <span class="bg-blue-500/10 text-blue-500 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] border border-blue-500/20">
                            {{ $buku->kategori ?? 'Kategori Umum' }}
                        </span>
                        <span class="text-gray-600 text-[10px] font-mono font-bold tracking-widest">
                            ID: #{{ str_pad($buku->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <h1 class="text-4xl md:text-5xl font-black italic tracking-tighter uppercase mb-4 text-transparent bg-clip-text bg-gradient-to-br from-white to-gray-500">
                        {{ $buku->judul }}
                    </h1>
                    
                    <p class="text-blue-400 font-bold uppercase tracking-widest text-sm mb-10">
                        Penulis: <span class="text-white">{{ $buku->penulis }}</span>
                    </p>

                    <div class="grid grid-cols-2 gap-6 mb-10">
                        <div class="bg-gray-950/50 border border-gray-800 p-6 rounded-3xl">
                            <p class="text-gray-500 text-[9px] font-black uppercase tracking-[0.3em] mb-2">Penerbit</p>
                            <p class="font-bold text-gray-200">{{ $buku->penerbit }}</p>
                        </div>
                        <div class="bg-gray-950/50 border border-gray-800 p-6 rounded-3xl">
                            <p class="text-gray-500 text-[9px] font-black uppercase tracking-[0.3em] mb-2">Tahun Terbit</p>
                            <p class="font-bold text-gray-200 font-mono">{{ $buku->tahun_terbit }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between bg-blue-900/10 border border-blue-900/30 p-6 rounded-3xl">
                        <div>
                            <p class="text-blue-500 text-[10px] font-black uppercase tracking-[0.3em] mb-1">Ketersediaan Stok</p>
                            <p class="text-3xl font-black {{ $buku->stok > 0 ? 'text-green-500' : 'text-red-500' }}">
                                {{ $buku->stok }} <span class="text-sm text-gray-500 uppercase tracking-widest font-bold">Unit</span>
                            </p>
                        </div>
                        @if($buku->stok > 0)
                            <a href="{{ route('peminjaman.create', ['buku_id' => $buku->id]) }}" class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] shadow-lg shadow-blue-600/20 transition-all border-b-4 border-blue-800 active:border-b-0 active:translate-y-1">
                                Pinjam Sekarang
                            </a>
                        @else
                            <button disabled class="bg-gray-800 text-gray-500 px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] cursor-not-allowed border border-gray-700">
                                Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: RATING & ULASAN --}}
            <div class="lg:col-span-5 flex flex-col gap-6">
                
                {{-- Form Tambah Ulasan --}}
                <div class="bg-[#161b2c] border border-gray-800 rounded-[2.5rem] p-8 shadow-xl">
                    <h3 class="text-white font-black uppercase tracking-[0.2em] text-xs mb-6 border-b border-gray-800 pb-4">Berikan Ulasan</h3>
                    
                    <form action="#" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-[9px] font-black text-gray-500 uppercase tracking-widest mb-2">Rating (1-5)</label>
                            <select name="rating" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-4 py-3 text-sm text-yellow-500 font-bold focus:border-blue-500 outline-none">
                                <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                                <option value="4">⭐⭐⭐⭐ (4/5)</option>
                                <option value="3">⭐⭐⭐ (3/5)</option>
                                <option value="2">⭐⭐ (2/5)</option>
                                <option value="1">⭐ (1/5)</option>
                            </select>
                        </div>
                        <div class="mb-6">
                            <label class="block text-[9px] font-black text-gray-500 uppercase tracking-widest mb-2">Ulasan Anda</label>
                            <textarea name="ulasan" rows="3" placeholder="Tulis pendapatmu tentang buku ini..." class="w-full bg-gray-950 border border-gray-800 rounded-xl px-4 py-3 text-sm text-white focus:border-blue-500 outline-none resize-none"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-gray-800 hover:bg-gray-700 text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest transition-all">
                            Kirim Ulasan
                        </button>
                    </form>
                </div>

                {{-- Daftar Ulasan (Contoh Statis untuk UI) --}}
                <div class="bg-[#161b2c] border border-gray-800 rounded-[2.5rem] p-8 shadow-xl flex-1">
                    <h3 class="text-white font-black uppercase tracking-[0.2em] text-xs mb-6 flex justify-between items-center">
                        Ulasan Pembaca <span class="bg-blue-500/10 text-blue-500 px-3 py-1 rounded-lg text-[9px]">4.5 / 5.0</span>
                    </h3>
                    
                    <div class="space-y-6">
                        {{-- Looping Ulasan nanti taruh di sini --}}
                        <div class="border-b border-gray-800 pb-6">
                            <div class="flex justify-between items-start mb-2">
                                <p class="text-xs font-bold text-gray-300">Member #102</p>
                                <span class="text-yellow-500 text-xs tracking-widest">⭐⭐⭐⭐⭐</span>
                            </div>
                            <p class="text-[11px] text-gray-500 leading-relaxed italic">"Buku ini sangat bagus, referensi yang pas untuk belajar. Stoknya juga selalu di-update sama admin!"</p>
                        </div>
                        
                        <div class="pb-2">
                            <div class="flex justify-between items-start mb-2">
                                <p class="text-xs font-bold text-gray-300">Member #084</p>
                                <span class="text-yellow-500 text-xs tracking-widest">⭐⭐⭐⭐</span>
                            </div>
                            <p class="text-[11px] text-gray-500 leading-relaxed italic">"Cukup lengkap materinya, sayangnya tahun terbitnya agak lama. Tapi UI perpusnya keren banget!"</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>