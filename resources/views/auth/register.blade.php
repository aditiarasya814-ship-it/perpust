<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Access - Bima.Lib</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0f1a] text-white flex items-center justify-center min-h-screen p-6">
    <div class="w-full max-w-md bg-[#161b2c] border border-gray-800 p-10 rounded-[3rem] shadow-2xl relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-blue-600/10 blur-3xl"></div>
        
        <div class="text-center mb-10">
            <h2 class="text-3xl font-black italic tracking-tighter uppercase mb-2">Join System.</h2>
            <p class="text-[9px] font-bold text-gray-500 uppercase tracking-[0.4em]">Register New Member Account</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="text-[10px] font-black uppercase text-gray-600 tracking-widest ml-4 mb-2 block">Full Name</label>
                <input type="text" name="name" required class="w-full bg-gray-950/50 border border-gray-800 rounded-2xl px-6 py-4 text-sm focus:border-blue-500 outline-none transition-all">
            </div>
            <div>
                <label class="text-[10px] font-black uppercase text-gray-600 tracking-widest ml-4 mb-2 block">Email Identity</label>
                <input type="email" name="email" required class="w-full bg-gray-950/50 border border-gray-800 rounded-2xl px-6 py-4 text-sm focus:border-blue-500 outline-none transition-all">
            </div>
            <div>
                <label class="text-[10px] font-black uppercase text-gray-600 tracking-widest ml-4 mb-2 block">Security Password</label>
                <input type="password" name="password" required class="w-full bg-gray-950/50 border border-gray-800 rounded-2xl px-6 py-4 text-sm focus:border-blue-500 outline-none transition-all">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 py-5 rounded-2xl font-black text-xs uppercase tracking-[0.3em] shadow-xl shadow-blue-600/20 transition-all active:scale-95">Initialize Account</button>
        </form>
        
        <p class="mt-8 text-center text-[10px] font-bold text-gray-600 uppercase">Already have access? <a href="{{ route('login') }}" class="text-blue-500 hover:underline">Sign In</a></p>
    </div>
</body>
</html>