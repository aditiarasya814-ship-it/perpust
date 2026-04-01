<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gateway - Rasya.Lib</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0f1a] text-white flex items-center justify-center min-h-screen p-6 font-sans">
    <div class="w-full max-w-md bg-[#161b2c] border border-gray-800 p-10 rounded-[3rem] shadow-2xl">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-black italic tracking-tighter uppercase mb-1">Rasya Gateway.</h2>
            <p class="text-[9px] font-bold text-gray-600 uppercase tracking-[0.4em]">Authorized Access Only</p>
        </div>

        {{-- NOTIFIKASI ERROR --}}
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/50 rounded-2xl text-red-500 text-[10px] font-black uppercase text-center italic tracking-widest">
                ALERT: {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <input type="email" name="email" placeholder="EMAIL IDENTITY" required 
                    class="w-full bg-gray-950/50 border border-gray-800 rounded-2xl px-6 py-4 text-[10px] font-black focus:border-blue-500 outline-none transition-all placeholder-gray-700">
            </div>
            <div>
                <input type="password" name="password" placeholder="PASSWORD" required 
                    class="w-full bg-gray-950/50 border border-gray-800 rounded-2xl px-6 py-4 text-[10px] font-black focus:border-blue-500 outline-none transition-all placeholder-gray-700">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.3em] transition-all shadow-lg shadow-blue-500/20">
                Authenticate
            </button>
        </form>
        
        <p class="mt-8 text-center text-[9px] font-black text-gray-600 uppercase tracking-widest">
            No access? <a href="/register" class="text-blue-500 hover:underline">Create Identity</a>
        </p>
    </div>
</body>
</html>