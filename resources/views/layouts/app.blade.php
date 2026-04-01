<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Rasya.Lib</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #0b0f1a; color: white; }
        .glass { background: rgba(22, 27, 44, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.05); }
        .dataTables_wrapper .dataTables_filter input { background: #161b2c; border: 1px solid #374151; color: white; border-radius: 8px; padding: 5px; }
    </style>
</head>
<body class="antialiased">
    <div class="flex min-h-screen">
        {{-- SIDEBAR --}}
        <aside class="w-72 glass border-r border-gray-800 p-8 hidden lg:flex flex-col sticky top-0 h-screen">
            <div class="mb-12">
                <h2 class="text-2xl font-black italic tracking-tighter uppercase text-blue-500">Rasya.Lib</h2>
                <p class="text-[8px] font-black uppercase tracking-[0.4em] text-gray-600">Digital Archive v2.0</p>
            </div>
            <nav class="space-y-4 flex-1">
                <a href="/dashboard" class="block text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-blue-500 transition-all">Dashboard</a>
                <a href="/buku" class="block text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-blue-500 transition-all">Katalog Buku</a>
                <a href="/laporan" class="block text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-blue-500 transition-all">Sirkulasi</a>
            </nav>
            <form action="{{ route('logout') }}" method="POST" class="pt-8 border-t border-gray-800">
                @csrf
                <button type="submit" class="text-[9px] font-black uppercase text-red-500 hover:underline">Terminate Session [Logout]</button>
            </form>
        </aside>

        {{-- CONTENT --}}
        <main class="flex-1 p-10 overflow-y-auto">
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() { $('.datatable').DataTable(); });
        @if(session('success')) Swal.fire({ title: 'SUCCESS', text: "{{ session('success') }}", icon: 'success', background: '#161b2c', color: '#fff' }); @endif
    </script>
</body>
</html>