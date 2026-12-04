<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @production
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    @endproduction
    <title>@yield('title', 'Dashboard') - PWI Banyuasin</title>

    <!-- Favicon Resmi PWI Banyuasin -->
    <link rel="icon" type="image/png" href="{{ $settings['logo_url'] ?? asset('assets/images/pwi-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ $settings['logo_url'] ?? asset('assets/images/pwi-logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Anti-FOUC Theme Initializer (Default: Light Mode) -->
    <script>
        if (localStorage.getItem('pwi_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Tailwind CSS (Play CDN with custom config) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        pwi: {
                            navy: '#0B132B',
                            dark: '#1C2541',
                            card: '#1E293B',
                            accent: '#F59E0B',
                            gold: '#D97706',
                            teal: '#0EA5E9',
                            emerald: '#10B981',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('styles')

    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Sidebar Scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #080E20;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #1C2541;
            border-radius: 9999px;
        }

        /* High-Contrast Table Styling (Deep Navy & Crisp Text) */
        html:not(.dark) body {
            background-color: #f1f5f9;
            color: #0f172a;
        }
        html:not(.dark) table thead {
            background-color: #0B132B !important;
            color: #ffffff !important;
        }
        html:not(.dark) table thead th {
            color: #ffffff !important;
            font-weight: 700;
            font-size: 11px;
            letter-spacing: 0.05em;
        }
        html:not(.dark) table tbody td {
            color: #0f172a !important;
            font-size: 12px;
        }
        html:not(.dark) table tbody td .text-slate-400,
        html:not(.dark) table tbody td .text-slate-500 {
            color: #475569 !important;
        }
        html:not(.dark) table tbody tr {
            border-bottom: 1px solid #e2e8f0;
        }
        html:not(.dark) table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Dark Mode Tables */
        .dark table thead {
            background-color: #070D1E !important;
            color: #ffffff !important;
        }
        .dark table thead th {
            color: #ffffff !important;
            font-weight: 700;
            font-size: 11px;
            letter-spacing: 0.05em;
        }
        .dark table tbody td {
            color: #f1f5f9 !important;
        }
        .dark table tbody tr {
            border-bottom: 1px solid #1e293b;
        }
        .dark table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 dark:bg-slate-950 text-slate-900 dark:text-slate-100 antialiased flex transition-colors duration-200" 
      x-data="{ 
          sidebarOpen: false,
          isDark: document.documentElement.classList.contains('dark'),
          toggleTheme() {
              this.isDark = !this.isDark;
              if (this.isDark) {
                  document.documentElement.classList.add('dark');
                  localStorage.setItem('pwi_theme', 'dark');
              } else {
                  document.documentElement.classList.remove('dark');
                  localStorage.setItem('pwi_theme', 'light');
              }
          }
      }">

    <!-- Sidebar Navigation (Deep Navy Blue Executive Theme) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" 
           class="fixed inset-y-0 left-0 z-50 w-72 bg-[#0B132B] text-slate-100 border-r border-[#1C2541] transition-all duration-300 ease-in-out flex flex-col justify-between custom-scrollbar overflow-y-auto shadow-2xl">
        
        <!-- Top Section -->
        <div>
            <!-- Header Brand -->
            <div class="h-20 px-6 flex items-center justify-between border-b border-white/10 bg-[#070D1E]">
                <a href="{{ auth()->user()?->homeRoute() ?? route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-white/10 p-1.5 ring-1 ring-white/20 flex items-center justify-center shadow-md group-hover:scale-105 transition-transform">
                        <img src="{{ $settings['logo_url'] ?? asset('assets/images/pwi-logo.png') }}" alt="Logo PWI" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-amber-400 tracking-wider uppercase">{{ auth()->user()?->isBendahara() ? 'Panel Pembukuan' : 'Panel Admin' }}</div>
                        <div class="text-sm font-black text-white tracking-wide leading-tight">PWI BANYUASIN</div>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-2">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- User Info Badge (Navy Deep Card) -->
            <div class="p-3.5 mx-4 my-4 rounded-2xl bg-[#142042] border border-blue-900/60 flex items-center gap-3 shadow-inner">
                <div class="w-10 h-10 rounded-xl bg-blue-600/30 text-amber-400 ring-1 ring-amber-400/30 flex items-center justify-center font-bold text-sm">
                    <i class="fa-solid {{ auth()->user()?->isBendahara() ? 'fa-file-invoice-dollar' : 'fa-user-shield' }}"></i>
                </div>
                <div class="min-w-0 flex-grow">
                    <div class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Admin PWI' }}</div>
                    <div class="text-[10px] text-emerald-400 flex items-center gap-1 font-medium mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>{{ auth()->user()?->isBendahara() ? 'Bendahara Aktif' : 'Administrator Aktif' }}</span>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="px-3 space-y-1.5 text-xs font-semibold">
                @if(auth()->user()?->isBendahara())
                    <div class="px-3 pt-3 pb-1 text-[10px] font-extrabold text-blue-300/70 uppercase tracking-wider">
                        Pembukuan Keuangan
                    </div>

                    <a href="{{ route('admin.financial-reports.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.financial-reports.index') || request()->routeIs('admin.financial-reports.edit') || request()->routeIs('admin.financial-reports.show') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-file-invoice-dollar text-sm w-4 text-amber-400"></i>
                            <span>Laporan Keuangan</span>
                        </div>
                    </a>

                    <a href="{{ route('admin.financial-reports.create') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.financial-reports.create') || request()->is('admin/laporan-keuangan/create') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-plus text-sm w-4 text-emerald-400"></i>
                            <span>Buat Laporan Baru</span>
                        </div>
                    </a>

                    <div class="mx-2 mt-4 p-3 rounded-xl bg-amber-500/10 border border-amber-400/20 text-[11px] text-amber-200 leading-relaxed">
                        <div class="font-bold text-amber-400 flex items-center gap-1.5 mb-1">
                            <i class="fa-solid fa-lock text-[10px]"></i>
                            <span>Hak Akses Bendahara</span>
                        </div>
                        <p class="text-slate-300 text-[10px]">Akun ini khusus untuk pengelolaan pembukuan dan laporan keuangan kegiatan PWI.</p>
                    </div>
                @else
                <div class="px-3 pt-3 pb-1 text-[10px] font-extrabold text-blue-300/70 uppercase tracking-wider">
                    Menu Utama
                </div>

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie text-sm w-4 {{ request()->routeIs('admin.dashboard') ? 'text-amber-400' : 'text-amber-500' }}"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Statistik Pengunjung (Real Traffic & Reader Trends) -->
                <a href="{{ route('admin.analytics.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.analytics.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-chart-line text-sm w-4 text-emerald-400"></i>
                        <span>Statistik Pengunjung</span>
                    </div>
                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">REAL</span>
                </a>

                <!-- 1. Modul Anggota & Media (Group) -->
                <div x-data="{ open: {{ request()->is('admin/anggota*') || request()->is('admin/media*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-200 hover:bg-white/10 hover:text-white transition-all">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-users text-sm w-4 text-blue-400"></i>
                            <span>Anggota & Media</span>
                        </div>
                        <i class="fa-solid fa-chevron-right text-[10px] transition-transform text-slate-400" :class="open ? 'rotate-90 text-amber-400' : ''"></i>
                    </button>
                    <div x-show="open" x-cloak class="pl-7 pr-2 py-1 space-y-1">
                        <a href="{{ route('admin.members.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.members.index') ? 'text-white bg-blue-700/60 font-bold border-l-2 border-amber-400 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            • Wartawan Aktif
                        </a>
                        <a href="{{ route('admin.members.inactive') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.members.inactive') ? 'text-white bg-blue-700/60 font-bold border-l-2 border-amber-400 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            • Wartawan Belum/Non-Aktif
                        </a>
                        <a href="{{ route('admin.media.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.media.index') ? 'text-white bg-blue-700/60 font-bold border-l-2 border-amber-400 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            • Data Media Pers Mitra
                        </a>
                    </div>
                </div>

                <!-- 2. Struktur Organisasi -->
                <a href="{{ route('admin.organization.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.organization.index') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <i class="fa-solid fa-sitemap text-sm w-4 text-cyan-400"></i>
                    <span>Struktur Organisasi</span>
                </a>

                <!-- 2.1. Sejarah (Ketua Dari Masa ke Masa) -->
                <a href="{{ route('admin.leaders.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.leaders.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <i class="fa-solid fa-award text-sm w-4 text-amber-400"></i>
                    <span>Sejarah (Ketua)</span>
                </a>

                <div class="px-3 pt-4 pb-1 text-[10px] font-extrabold text-blue-300/70 uppercase tracking-wider">
                    Administrasi & Rapat
                </div>

                <!-- 3. Modul Notulen Rapat & Absensi -->
                <a href="{{ route('admin.meetings.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->is('admin/notulen-rapat*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-clipboard-check text-sm w-4 text-emerald-400"></i>
                        <span>Notulen & Absensi</span>
                    </div>
                </a>

                <!-- 3.1. Modul Laporan Keuangan Kegiatan PWI -->
                <a href="{{ route('admin.financial-reports.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->is('admin/laporan-keuangan*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-file-invoice-dollar text-sm w-4 text-amber-400"></i>
                        <span>Laporan Keuangan</span>
                    </div>
                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold {{ request()->is('admin/laporan-keuangan*') ? 'bg-amber-400 text-slate-950' : 'bg-emerald-500/20 text-emerald-300' }}">BARU</span>
                </a>

                <!-- 4. Modul Persuratan (Group) -->
                <div x-data="{ open: {{ request()->is('admin/surat*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-200 hover:bg-white/10 hover:text-white transition-all">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope-open-text text-sm w-4 text-amber-400"></i>
                            <span>Persuratan Resmi</span>
                        </div>
                        <i class="fa-solid fa-chevron-right text-[10px] transition-transform text-slate-400" :class="open ? 'rotate-90 text-amber-400' : ''"></i>
                    </button>
                    <div x-show="open" x-cloak class="pl-7 pr-2 py-1 space-y-1">
                        <a href="{{ route('admin.letters.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.letters.*') ? 'text-white bg-blue-700/60 font-bold border-l-2 border-amber-400 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            • Surat Keluar (Generator)
                        </a>
                        <a href="{{ route('admin.incoming-letters.index') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.incoming-letters.index') ? 'text-white bg-blue-700/60 font-bold border-l-2 border-amber-400 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            • Surat Masuk (Arsip)
                        </a>
                    </div>
                </div>

                <!-- 5. Buku Tamu / Inbox -->
                <a href="{{ route('admin.inbox.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.inbox.index') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-inbox text-sm w-4 text-purple-400"></i>
                        <span>Buku Tamu Publik</span>
                    </div>
                    @php $newInboxCount = \App\Models\Inbox::where('status', 'baru')->count(); @endphp
                    @if($newInboxCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white animate-pulse">
                            {{ $newInboxCount }}
                        </span>
                    @endif
                </a>

                <div class="px-3 pt-4 pb-1 text-[10px] font-extrabold text-blue-300/70 uppercase tracking-wider">
                    Publikasi & Pengaturan
                </div>

                <!-- 6. CMS Berita (Group) -->
                <div x-data="{ open: {{ request()->is('admin/berita*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-200 hover:bg-white/10 hover:text-white transition-all">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-newspaper text-sm w-4 text-rose-400"></i>
                            <span>CMS Berita</span>
                        </div>
                        <i class="fa-solid fa-chevron-right text-[10px] transition-transform text-slate-400" :class="open ? 'rotate-90 text-amber-400' : ''"></i>
                    </button>
                    <div x-show="open" x-cloak class="pl-7 pr-2 py-1 space-y-1">
                        <a href="{{ route('admin.posts.publish') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.posts.publish') ? 'text-white bg-blue-700/60 font-bold border-l-2 border-amber-400 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            • Berita Publish
                        </a>
                        <a href="{{ route('admin.posts.draft') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.posts.draft') ? 'text-white bg-blue-700/60 font-bold border-l-2 border-amber-400 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            • Draf Berita
                        </a>
                        <a href="{{ route('admin.posts.create') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.posts.create') ? 'text-white bg-blue-700/60 font-bold border-l-2 border-amber-400 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            • + Tulis Berita
                        </a>
                    </div>
                </div>

                <!-- 6.1 Arsip Karya Ketua (Wardoyo) -->
                <a href="{{ route('admin.chairman_posts.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.chairman_posts.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-feather-pointed text-sm w-4 text-amber-400"></i>
                        <span>Arsip Karya Ketua</span>
                    </div>
                    @php $chairmanPostsCount = \Illuminate\Support\Facades\Schema::hasTable('chairman_posts') ? \App\Models\ChairmanPost::count() : 0; @endphp
                    @if($chairmanPostsCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.chairman_posts.*') ? 'bg-amber-400 text-slate-950' : 'bg-blue-900/60 text-blue-200 border border-blue-700/50' }}">
                            {{ $chairmanPostsCount }}
                        </span>
                    @endif
                </a>

                <!-- 6.2 Profil & Portofolio Ketua -->
                <a href="{{ route('admin.chairman_profile.edit') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.chairman_profile.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-id-card-clip text-sm w-4 text-emerald-400"></i>
                        <span>Profil & Portofolio Ketua</span>
                    </div>
                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold {{ request()->routeIs('admin.chairman_profile.*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-400/20 text-amber-300 border border-amber-400/30' }}">EDIT</span>
                </a>

                <!-- 7. Galeri Foto -->
                <a href="{{ route('admin.galleries.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.galleries.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <i class="fa-solid fa-images text-sm w-4 text-sky-400"></i>
                    <span>Galeri Foto</span>
                </a>

                <!-- 7.1 Galeri Video YouTube -->
                <a href="{{ route('admin.video_galleries.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.video_galleries.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/40 border-l-4 border-amber-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-brands fa-youtube text-sm w-4 text-red-500"></i>
                        <span>Galeri Video</span>
                    </div>
                    @php $videoCountBadge = \Illuminate\Support\Facades\Schema::hasTable('video_galleries') ? \App\Models\VideoGallery::count() : 0; @endphp
                    @if($videoCountBadge > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.video_galleries.*') ? 'bg-amber-400 text-slate-950' : 'bg-red-500/20 text-red-400 border border-red-500/30' }}">
                            {{ $videoCountBadge }}
                        </span>
                    @endif
                </a>

                <!-- 8. Pengaturan (Group) -->
                <div x-data="{ open: {{ request()->is('admin/pengaturan*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-200 hover:bg-white/10 hover:text-white transition-all">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-gear text-sm w-4 text-slate-400"></i>
                            <span>Pengaturan Portal</span>
                        </div>
                        <i class="fa-solid fa-chevron-right text-[10px] transition-transform text-slate-400" :class="open ? 'rotate-90 text-amber-400' : ''"></i>
                    </button>
                    <div x-show="open" x-cloak class="pl-7 pr-2 py-1 space-y-1">
                        <a href="{{ route('admin.settings.office') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.settings.office') ? 'text-white bg-blue-700/60 font-bold border-l-2 border-amber-400 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            • Data Kantor & Visi Misi
                        </a>
                        <a href="{{ route('admin.settings.password') }}" class="block px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('admin.settings.password') ? 'text-white bg-blue-700/60 font-bold border-l-2 border-amber-400 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            • Ganti Kata Sandi
                        </a>
                    </div>
                </div>
                @endif

            </nav>
        </div>

        <!-- Bottom Logout & Public Link -->
        <div class="p-4 border-t border-white/10 bg-[#070D1E] space-y-2">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-white/10 hover:bg-white/20 border border-white/15 transition-colors">
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-amber-400"></i>
                <span>Lihat Website Publik</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition-all cursor-pointer">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar / Logout</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- Main Content Area -->
    <div class="lg:pl-72 flex flex-col flex-grow min-w-0 min-h-screen bg-slate-100 dark:bg-slate-950 transition-colors duration-200">
        
        <!-- Top Navbar -->
        <header class="sticky top-0 z-40 h-16 sm:h-20 bg-white/95 dark:bg-[#0B132B]/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 px-3.5 sm:px-8 flex items-center justify-between transition-colors duration-200 shadow-xs">
            <div class="flex items-center gap-2.5 sm:gap-3.5 min-w-0 flex-1 mr-2">
                <button @click="sidebarOpen = true" 
                        class="lg:hidden w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all shadow-xs flex items-center justify-center flex-shrink-0 cursor-pointer"
                        aria-label="Buka Menu Sidebar">
                    <i class="fa-solid fa-bars text-sm sm:text-base"></i>
                </button>
                <div class="min-w-0 flex-1">
                    <h1 class="text-sm sm:text-base md:text-lg font-black text-[#0B132B] dark:text-white truncate leading-tight">
                        @yield('page_title', 'Sistem Informasi PWI')
                    </h1>
                    <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 hidden sm:block truncate mt-0.5">
                        Persatuan Wartawan Indonesia Kabupaten Banyuasin
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                <!-- Dark / Light Mode Toggle Button in Header -->
                <button @click="toggleTheme()" 
                        type="button" 
                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-amber-400 transition-all shadow-xs flex items-center justify-center cursor-pointer flex-shrink-0"
                        :title="isDark ? 'Ganti ke Mode Terang (Light Mode)' : 'Ganti ke Mode Gelap (Dark Mode)'"
                        aria-label="Toggle Theme">
                    <i class="fa-solid fa-sun text-sm sm:text-base text-amber-400" x-show="isDark" x-cloak></i>
                    <i class="fa-solid fa-moon text-sm sm:text-base text-slate-700 dark:text-slate-200" x-show="!isDark"></i>
                </button>

                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-2 h-10 px-3.5 rounded-xl text-xs font-bold text-amber-800 dark:text-amber-400 bg-amber-50 dark:bg-amber-500/10 hover:bg-amber-100 dark:hover:bg-amber-500/20 border border-amber-300 dark:border-amber-400/30 transition-colors shadow-xs">
                    <i class="fa-solid fa-globe text-amber-600 dark:text-amber-400"></i>
                    <span>Portal Publik</span>
                </a>

                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-blue-100 dark:bg-blue-900/50 border border-blue-200 dark:border-blue-700 flex items-center justify-center font-bold text-xs text-blue-700 dark:text-blue-300 shadow-xs flex-shrink-0">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200 hidden md:block">{{ auth()->user()?->isBendahara() ? 'Bendahara PWI' : 'Admin PWI' }}</span>
                </div>
            </div>
        </header>

        <!-- Flash Message Alerts -->
        @if(session('success'))
            <div class="mx-4 sm:mx-8 mt-6 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-emerald-400 text-xs font-semibold flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-base text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-700 dark:text-emerald-400 hover:text-slate-900 dark:hover:text-white">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="mx-4 sm:mx-8 mt-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-700 dark:text-rose-400 text-xs font-semibold shadow-sm">
                <div class="flex items-center gap-2 mb-1">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span class="font-bold">Terjadi Kesalahan:</span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-slate-800 dark:text-slate-300">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Body Content -->
        <main class="p-4 sm:p-8 flex-grow">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="h-14 px-4 sm:px-8 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 bg-white dark:bg-[#0B132B] transition-colors duration-200">
            <span>&copy; {{ date('Y') }} <strong class="text-slate-700 dark:text-slate-200">PWI Kabupaten Banyuasin</strong>.</span>
            <a href="https://berandadigital.net" 
               target="_blank" 
               rel="noopener noreferrer" 
               class="text-[11px] text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300 transition-colors inline-flex items-center gap-1" 
               title="Beranda Teknologi Digital">
                <span>Beranda Teknologi Digital</span>
            </a>
        </footer>

    </div>

    <!-- SweetAlert2 Scripts & Global Handler -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: {!! json_encode(session('success')) !!},
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Selesai',
                timer: 3500,
                timerProgressBar: true,
                customClass: {
                    popup: 'rounded-2xl shadow-2xl dark:bg-slate-900 dark:text-white',
                    title: 'dark:text-white font-bold',
                    confirmButton: 'rounded-xl px-6 py-2.5 font-bold text-xs shadow-md'
                }
            });
        });
    </script>
    @endif
    @if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: {!! json_encode(session('error')) !!},
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl dark:bg-slate-900 dark:text-white',
                    title: 'dark:text-white font-bold',
                    confirmButton: 'rounded-xl px-6 py-2.5 font-bold text-xs shadow-md'
                }
            });
        });
    </script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto upgrade all CRUD forms with confirm() to SweetAlert2
            document.querySelectorAll('form').forEach(function(form) {
                const onsubmit = form.getAttribute('onsubmit');
                if (onsubmit && onsubmit.includes('confirm')) {
                    form.removeAttribute('onsubmit');
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        Swal.fire({
                            title: 'Konfirmasi Tindakan',
                            text: 'Apakah Anda yakin ingin menghapus / memproses data ini? Tindakan ini tidak dapat dibatalkan.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#ef4444',
                            cancelButtonColor: '#64748b',
                            confirmButtonText: 'Ya, Lanjutkan',
                            cancelButtonText: 'Batal',
                            customClass: {
                                popup: 'rounded-2xl shadow-2xl dark:bg-slate-900 dark:text-white',
                                title: 'font-bold dark:text-white',
                                confirmButton: 'rounded-xl px-5 py-2.5 font-bold text-xs shadow-md',
                                cancelButton: 'rounded-xl px-5 py-2.5 font-bold text-xs'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    });
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
