<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMPEG BLUD RSUD Kota Baubau')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; font-size: 11px; }
            .print-full { width: 100% !important; max-width: none !important; margin: 0 !important; padding: 0 !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <!-- Top Navbar -->
    <header class="bg-emerald-800 text-white shadow-md no-print">
        <div class="max-w-[1440px] mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-600 flex items-center justify-center font-bold text-lg shadow-inner">
                    RS
                </div>
                <div>
                    <h1 class="font-bold text-base md:text-lg leading-tight">SIMPEG BLUD RSUD KOTA BAUBAU</h1>
                    <p class="text-xs text-emerald-200">Database Kepegawaian Terpadu (Master, DUK, Nominatif, Rekonsiliasi & Mutasi)</p>
                </div>
            </div>
            <nav class="flex flex-wrap items-center gap-1 text-xs md:text-sm font-medium">
                <a href="/admin" class="px-3 py-1.5 rounded-md bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold shadow-sm">Panel Admin Filament</a>
                <a href="{{ route('simpeg.dashboard') }}" class="px-3 py-1.5 rounded-md {{ request()->routeIs('simpeg.dashboard') ? 'bg-emerald-950 text-white' : 'hover:bg-emerald-700 text-emerald-100' }}">Dashboard</a>
                <a href="{{ route('pegawai.index') }}" class="px-3 py-1.5 rounded-md {{ request()->routeIs('pegawai.*') ? 'bg-emerald-950 text-white' : 'hover:bg-emerald-700 text-emerald-100' }}">Master Pegawai (DBASE)</a>
                <a href="{{ route('simpeg.duk') }}" class="px-3 py-1.5 rounded-md {{ request()->routeIs('simpeg.duk') ? 'bg-emerald-950 text-white' : 'hover:bg-emerald-700 text-emerald-100' }}">DUK</a>
                <a href="{{ route('simpeg.nominatif') }}" class="px-3 py-1.5 rounded-md {{ request()->routeIs('simpeg.nominatif') ? 'bg-emerald-950 text-white' : 'hover:bg-emerald-700 text-emerald-100' }}">Nominatif</a>
                <a href="{{ route('simpeg.pendidikan') }}" class="px-3 py-1.5 rounded-md {{ request()->routeIs('simpeg.pendidikan') ? 'bg-emerald-950 text-white' : 'hover:bg-emerald-700 text-emerald-100' }}">Pendidikan</a>
                <a href="{{ route('simpeg.rekonsiliasi', 'struktural') }}" class="px-3 py-1.5 rounded-md {{ request()->is('rekonsiliasi/struktural') ? 'bg-emerald-950 text-white' : 'hover:bg-emerald-700 text-emerald-100' }}">Struktural</a>
                <a href="{{ route('simpeg.rekonsiliasi', 'fungsional') }}" class="px-3 py-1.5 rounded-md {{ request()->is('rekonsiliasi/fungsional') ? 'bg-emerald-950 text-white' : 'hover:bg-emerald-700 text-emerald-100' }}">Fungsional</a>
                <a href="{{ route('simpeg.rekonsiliasi', 'non-fungsional') }}" class="px-3 py-1.5 rounded-md {{ request()->is('rekonsiliasi/non-fungsional') ? 'bg-emerald-950 text-white' : 'hover:bg-emerald-700 text-emerald-100' }}">Non-Fungsional</a>
                <a href="{{ route('simpeg.mutasi') }}" class="px-3 py-1.5 rounded-md {{ request()->routeIs('simpeg.mutasi*') ? 'bg-emerald-950 text-white' : 'hover:bg-emerald-700 text-emerald-100' }}">Mutasi</a>
            </nav>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-1 max-w-[1440px] w-full mx-auto px-4 py-5 print-full">
        @if(session('success'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3 text-sm flex items-center justify-between no-print">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-700 font-bold">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-300 text-red-900 px-4 py-3 text-sm no-print">
                <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 text-center py-3 text-xs text-slate-500 no-print">
        SIMPEG BLUD RSUD Kota Baubau &bull; Laravel 12 &bull; Satu Input Master Otomatis Menghasilkan DUK, Nominatif, Pendidikan, Rekonsiliasi & Mutasi
    </footer>
</body>
</html>
