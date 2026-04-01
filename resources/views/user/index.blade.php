<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Access - PerpusDigital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0f1a] text-white p-6 md:p-10 antialiased font-sans">

    <div class="container mx-auto max-w-6xl">
        {{-- HEADER --}}
        <div class="flex justify-between items-end mb-12">
            <div>
                <p class="text-purple-500 font-black uppercase tracking-[0.5em] text-[10px] mb-2">Access Control</p>
                <h1 class="text-5xl font-black italic tracking-tighter uppercase leading-none">Registered<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-blue-600">Members.</span></h1>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-black text-gray-700 uppercase tracking-widest mb-1 font-mono italic underline">Database Sync: Active</p>
                <a href="{{ route('dashboard') }}" class="text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-white transition-all">← Back to Home</a>
            </div>
        </div>

        {{-- MEMBER GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($users as $user)
            <div class="bg-[#161b2c] border border-gray-800 p-8 rounded-[2.5rem] relative overflow-hidden group hover:border-purple-500/50 transition-all shadow-2xl">
                {{-- User Avatar Placeholder --}}
                <div class="flex items-center gap-5 mb-8 relative z-10">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-600 to-blue-700 flex items-center justify-center font-black text-xl shadow-lg shadow-purple-600/20">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-black text-lg group-hover:text-purple-400 transition-colors uppercase italic leading-none">{{ $user->name }}</h3>
                        <p class="text-[10px] text-gray-500 font-bold uppercase tracking-tight mt-1">{{ $user->email }}</p>
                    </div>
                </div>

                {{-- Stats Ringkas --}}
                <div class="grid grid-cols-2 gap-3 mb-8 relative z-10">
                    <div class="bg-gray-950/50 border border-gray-800 p-3 rounded-2xl">
                        <p class="text-[7px] text-gray-600 uppercase font-black mb-1">Status</p>
                        <p class="text-[10px] font-bold text-green-500 uppercase tracking-widest">Verified</p>
                    </div>
                    <div class="bg-gray-950/50 border border-gray-800 p-3 rounded-2xl">
                        <p class="text-[7px] text-gray-600 uppercase font-black mb-1">Joined</p>
                        <p class="text-[10px] font-bold text-gray-400 font-mono">{{ $user->created_at->format('M Y') }}</p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex gap-3 relative z-10">
                    <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="w-full text-center">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Apakah Anda yakin ingin menghapus member ini?')" 
                                class="w-full bg-red-500/5 hover:bg-red-500 text-red-500 hover:text-white border border-red-500/20 py-3 rounded-xl text-[9px] font-black uppercase tracking-[0.2em] transition-all">
                            Revoke Access
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full py-20 text-center bg-[#161b2c] border border-dashed border-gray-800 rounded-[3rem]">
                <p class="text-gray-600 font-black uppercase tracking-[0.5em] text-[10px]">No Members Registered Yet</p>
            </div>
            @endforelse
        </div>

        {{-- SYSTEM LOG --}}
        <p class="mt-12 text-center text-[9px] font-black uppercase tracking-[1em] text-gray-800">
            Internal Security Protocol &bull; PerpusDigital v2.0
        </p>
    </div>

</body>
</html>