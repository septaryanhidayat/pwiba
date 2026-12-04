<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Dibatasi | PWI Kabupaten Banyuasin</title>
    <link rel="icon" type="image/png" href="{{ $settings['logo_url'] ?? asset('assets/images/pwi-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-[#070D1E] text-slate-100 flex items-center justify-center p-4">
    <div class="w-full max-w-lg rounded-3xl bg-slate-900/90 border border-slate-800 shadow-2xl overflow-hidden">
        <div class="h-2 w-full bg-gradient-to-r from-rose-600 via-amber-500 to-blue-600"></div>

        <div class="p-8 sm:p-10 text-center space-y-6">
            <div class="w-16 h-16 rounded-2xl bg-rose-500/15 border border-rose-500/30 text-rose-400 flex items-center justify-center text-2xl mx-auto">
                <i class="fa-solid fa-ban"></i>
            </div>

            <div class="space-y-2">
                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-widest bg-rose-500/15 text-rose-300 border border-rose-500/30">
                    Error 403 • Akses Dibatasi
                </span>
                <h1 class="text-2xl font-extrabold text-white">
                    Anda Tidak Memiliki Hak Akses
                </h1>
                <p class="text-sm text-slate-300 leading-relaxed">
                    {{ (isset($exception) && $exception->getMessage() !== '') ? $exception->getMessage() : 'Akun Anda tidak memiliki izin untuk membuka halaman atau modul ini.' }}
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                @auth
                    <a href="{{ auth()->user()->homeRoute() }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-xs font-extrabold text-slate-950 bg-amber-400 hover:bg-amber-300 transition-all shadow-lg">
                        <i class="fa-solid {{ auth()->user()->isBendahara() ? 'fa-file-invoice-dollar' : 'fa-gauge-high' }}"></i>
                        <span>{{ auth()->user()->isBendahara() ? 'Kembali ke Pembukuan' : 'Kembali ke Dashboard' }}</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="w-full sm:w-auto">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-xs font-bold text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 transition-all cursor-pointer">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Keluar / Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-xs font-extrabold text-slate-950 bg-amber-400 hover:bg-amber-300 transition-all shadow-lg">
                        <i class="fa-solid fa-house"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</body>
</html>
